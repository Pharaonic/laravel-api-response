<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\ApiResponse\Tests\Feature;

use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Translation\FileLoader;
use Illuminate\Translation\Translator;
use Pharaonic\Laravel\ApiResponse\Tests\Fixtures\ApiExceptionHandler;
use Pharaonic\Laravel\ApiResponse\Tests\TestCase;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\HttpException;

final class TranslationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->app->instance(ExceptionHandler::class, new ApiExceptionHandler($this->app));
        $this->app['router']->get('api/crash', function (): void {
            throw new RuntimeException('Boom.');
        });
        $this->app['router']->get('api/csrf', function (): void {
            throw new TokenMismatchException;
        });
        $this->app['router']->get('api/unavailable', function (): void {
            throw new HttpException(503);
        });
    }

    public function test_english_messages_are_unchanged(): void
    {
        $this->getJson('api/crash')->assertStatus(500)->assertJson(['message' => 'Server Error.']);
        $this->getJson('api/missing')->assertStatus(404)->assertJson(['message' => 'Not Found']);
        $this->getJson('api/unavailable')->assertStatus(503)->assertJson(['message' => 'Service Unavailable']);
    }

    public function test_arabic_messages_come_from_the_package(): void
    {
        $this->app->setLocale('ar');

        $this->getJson('api/crash')->assertStatus(500)->assertJson(['message' => 'خطأ في الخادم.']);
        $this->getJson('api/csrf')->assertStatus(419)->assertJson(['message' => 'رمز CSRF غير متطابق.']);
        $this->getJson('api/missing')->assertStatus(404)->assertJson(['message' => 'غير موجود']);
        $this->getJson('api/unavailable')->assertStatus(503)->assertJson(['message' => 'الخدمة غير متاحة']);
    }

    public function test_a_locale_without_package_lines_falls_back_to_english(): void
    {
        $this->app->setLocale('de');

        $this->getJson('api/crash')->assertJson(['message' => 'Server Error.']);
        $this->getJson('api/unavailable')->assertJson(['message' => 'Service Unavailable']);
    }

    public function test_the_application_json_translation_wins_over_the_package(): void
    {
        $this->app['translator']->getLoader()->addJsonPath(__DIR__.'/../Fixtures/lang');
        $this->app->setLocale('ar');

        $this->getJson('api/crash')->assertJson(['message' => 'حدث خطأ في التطبيق.']);
        $this->getJson('api/csrf')->assertJson(['message' => 'رمز CSRF غير متطابق.']);
    }

    public function test_a_published_override_replaces_the_package_line(): void
    {
        $lang = sys_get_temp_dir().'/api-response-lang-'.getmypid();
        $files = new Filesystem;
        $files->makeDirectory($lang.'/vendor/api-response/ar', 0755, true, true);
        $files->put($lang.'/vendor/api-response/ar/messages.php', "<?php\n\nreturn ['server_error' => 'عطل.'];\n");

        try {
            $translator = new Translator(new FileLoader($files, $lang), 'ar');
            $translator->addNamespace('api-response', realpath(__DIR__.'/../../resources/lang') ?: '');
            $this->app->instance('translator', $translator);

            $this->getJson('api/crash')->assertJson(['message' => 'عطل.']);
            $this->getJson('api/csrf')->assertJson(['message' => 'رمز CSRF غير متطابق.']);
        } finally {
            $files->deleteDirectory($lang);
        }
    }

    public function test_the_locale_is_read_for_each_response(): void
    {
        $this->app->setLocale('ar');
        $this->getJson('api/crash')->assertJson(['message' => 'خطأ في الخادم.']);

        $this->app->setLocale('en');
        $this->getJson('api/crash')->assertJson(['message' => 'Server Error.']);
    }
}
