<?php

declare(strict_types=1);

use Illuminate\Config\Repository;
use Pharaonic\Laravel\ApiResponse\Http\Middleware\AssignRequestId;
use Pharaonic\Laravel\ApiResponse\Profile;
use Pharaonic\Laravel\ApiResponse\Response;

// Testbench cannot run config:cache here (its skeleton has no bootstrap/app.php),
// so the configuration goes through what the command writes and Laravel loads:
// var_export() of the merged configuration, read back with require.
test('the package works from a cached configuration', function () {
    $file = sys_get_temp_dir().'/api-response-config-'.getmypid().'.php';
    file_put_contents($file, '<?php return '.var_export($this->app['config']->all(), true).';'.PHP_EOL);

    try {
        $cached = require $file;
    } finally {
        unlink($file);
    }

    expect($cached)->toBeArray();
    $this->app->instance('config', new Repository($cached));

    expect($this->app['config']->get('pharaonic.api-response.profiles.default'))->toBe(Profile::class);

    $this->useApiExceptionHandler();
    $this->app['router']->get('api/posts', fn () => Response::success(['id' => 1])->meta('page', 1))->middleware(AssignRequestId::class);
    $this->throwing('api/crash', new RuntimeException('Boom.'));

    $response = $this->getJson('api/posts')->assertStatus(200)->assertJson(['success' => true, 'data' => ['id' => 1], 'meta' => ['page' => 1]]);
    expect($response->headers->get('X-Request-ID'))->toBeString();
    $this->getJson('api/crash')->assertStatus(500)->assertExactJson(['success' => false, 'message' => 'Server Error.', 'code' => null, 'errors' => null, 'meta' => null]);
});
