<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\ApiResponse\Tests\Feature;

use Illuminate\Config\Repository;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Pharaonic\Laravel\ApiResponse\Http\Middleware\AssignRequestId;
use Pharaonic\Laravel\ApiResponse\Profile;
use Pharaonic\Laravel\ApiResponse\Response;
use Pharaonic\Laravel\ApiResponse\Tests\Fixtures\ApiExceptionHandler;
use Pharaonic\Laravel\ApiResponse\Tests\TestCase;
use RuntimeException;

/**
 * Testbench 4 cannot run config:cache (its skeleton has no bootstrap/app.php),
 * so the configuration goes through what the command writes and Laravel
 * loads: var_export() of the merged configuration, read back with require.
 */
final class ConfigCacheTest extends TestCase
{
    public function test_the_package_works_from_a_cached_configuration(): void
    {
        $file = sys_get_temp_dir().'/api-response-config-'.getmypid().'.php';
        file_put_contents($file, '<?php return '.var_export($this->app['config']->all(), true).';'.PHP_EOL);

        try {
            $cached = require $file;
        } finally {
            unlink($file);
        }

        $this->assertIsArray($cached);
        $this->app->instance('config', new Repository($cached));

        $this->assertSame(Profile::class, $this->app['config']->get('pharaonic.api-response.profiles.default'));

        $this->app->instance(ExceptionHandler::class, new ApiExceptionHandler($this->app));
        $this->app['router']->get('api/posts', fn () => Response::success(['id' => 1])->meta('page', 1))->middleware(AssignRequestId::class);
        $this->app['router']->get('api/crash', function (): void {
            throw new RuntimeException('Boom.');
        });

        $response = $this->getJson('api/posts')->assertStatus(200)->assertJson(['success' => true, 'data' => ['id' => 1], 'meta' => ['page' => 1]]);
        $this->assertIsString($response->headers->get('X-Request-ID'));
        $this->getJson('api/crash')->assertStatus(500)->assertExactJson(['success' => false, 'message' => 'Server Error.', 'errors' => null, 'meta' => null]);
    }
}
