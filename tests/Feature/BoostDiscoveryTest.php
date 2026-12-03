<?php

declare(strict_types=1);

use Illuminate\Filesystem\Filesystem;
use Laravel\Boost\Install\GuidelineComposer;
use Laravel\Boost\Install\GuidelineConfig;
use Laravel\Boost\Install\SkillComposer;
use Laravel\Roster\ProjectManager;

// Laravel Boost is installed only by the CI integrations run (it is in suggest),
// on the Laravel releases it supports. The fixture is an application that
// requires the package, has it in vendor/ and has an app/ directory, as Boost expects.
beforeEach(function () {
    if (! class_exists(GuidelineComposer::class)) {
        $this->markTestSkipped('Laravel Boost is not installed.');
    }

    $this->fixture = sys_get_temp_dir().'/api-response-boost-'.getmypid();
    $files = new Filesystem;
    $files->deleteDirectory($this->fixture);
    $files->copyDirectory(__DIR__.'/../../resources/boost', $this->fixture.'/vendor/pharaonic/laravel-api-response/resources/boost');
    $files->ensureDirectoryExists($this->fixture.'/app');
    $files->put($this->fixture.'/composer.json', json_encode(['require' => ['pharaonic/laravel-api-response' => '*']]));
    $files->put($this->fixture.'/composer.lock', json_encode(['packages' => [['name' => 'pharaonic/laravel-api-response', 'version' => '1.0.0']], 'packages-dev' => []]));
    $this->app->setBasePath($this->fixture);
});

afterEach(function () {
    if (isset($this->fixture)) {
        (new Filesystem)->deleteDirectory($this->fixture);
    }
});

test('boost discovers the guideline of the selected package', function () {
    $config = new GuidelineConfig;
    $config->aiGuidelines = ['pharaonic/laravel-api-response'];

    $guidelines = $this->app->make(GuidelineComposer::class)->config($config)->guidelines();
    $keys = $guidelines->keys()->filter(fn (string $key): bool => str_starts_with($key, 'pharaonic/laravel-api-response'));

    expect($keys)->not->toBeEmpty();
    expect($guidelines->get($keys->first())['content'])->toContain('Response::success()');
});

test('boost 2 discovers the skill of the selected package', function () {
    if (! class_exists(SkillComposer::class)) {
        $this->markTestSkipped('Boost 1 installs guidelines only.');
    }

    $config = new GuidelineConfig;
    $config->aiGuidelines = ['pharaonic/laravel-api-response'];
    $project = new ProjectManager;
    $project->fresh();

    $skills = (new SkillComposer($project, $config))->skills();

    expect($skills->keys()->all())->toContain('api-response-development');
    expect($skills->get('api-response-development')->package)->toBe('pharaonic/laravel-api-response');
});
