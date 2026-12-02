<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\ApiResponse\Tests\Feature;

use Illuminate\Support\ServiceProvider;
use Pharaonic\Laravel\ApiResponse\ApiResponseServiceProvider;
use Pharaonic\Laravel\ApiResponse\Tests\TestCase;

final class ServiceProviderTest extends TestCase
{
    public function test_the_config_is_merged_under_pharaonic(): void
    {
        $this->assertSame('default', $this->app['config']->get('pharaonic.api-response.default_profile'));
        $this->assertSame('X-Request-ID', $this->app['config']->get('pharaonic.api-response.request_id.header'));
        $this->assertSame(['api/*'], $this->app['config']->get('pharaonic.api-response.exceptions.paths'));
    }

    public function test_the_config_is_published_under_four_tags(): void
    {
        foreach (['pharaonic-config', 'api-response-config'] as $tag) {
            $this->assertSame(
                [realpath(__DIR__.'/../../config/api-response.php') => $this->app->configPath('pharaonic/api-response.php')],
                $this->published($tag),
                $tag
            );
        }

        foreach (['pharaonic', 'laravel-api-response'] as $tag) {
            $this->assertContains($this->app->configPath('pharaonic/api-response.php'), $this->published($tag), $tag);
        }
    }

    public function test_the_translations_are_published_under_four_tags(): void
    {
        foreach (['pharaonic-translations', 'api-response-translations'] as $tag) {
            $this->assertSame(
                [realpath(__DIR__.'/../../resources/lang') => $this->app->resourcePath('lang/vendor/api-response')],
                $this->published($tag),
                $tag
            );
        }

        foreach (['pharaonic', 'laravel-api-response'] as $tag) {
            $this->assertContains($this->app->resourcePath('lang/vendor/api-response'), $this->published($tag), $tag);
        }
    }

    public function test_nothing_else_is_published(): void
    {
        $this->assertCount(2, ServiceProvider::pathsToPublish(ApiResponseServiceProvider::class));
    }

    public function test_the_translations_are_loaded_under_their_namespace(): void
    {
        $this->assertSame('Server Error.', $this->app['translator']->get('api-response::messages.server_error', [], 'en'));
        $this->assertSame('خطأ في الخادم.', $this->app['translator']->get('api-response::messages.server_error', [], 'ar'));
    }

    /**
     * @return array<string, string>
     */
    private function published(string $tag): array
    {
        $paths = [];

        foreach (ServiceProvider::pathsToPublish(ApiResponseServiceProvider::class, $tag) as $from => $to) {
            $paths[(string) realpath($from)] = $to;
        }

        return $paths;
    }
}
