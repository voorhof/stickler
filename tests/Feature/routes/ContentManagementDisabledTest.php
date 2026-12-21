<?php

/** @noinspection PhpIllegalPsrClassPathInspection, PhpUndefinedClassInspection, PhpMissingClassConstantTypeInspection */

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;

trait BootsWithContentManagementDisabled
{
    private const MANAGEMENT_ENVIRONMENT_VARIABLES = [
        'ST_ENABLE_BLOG_MANAGEMENT',
        'ST_ENABLE_PROJECT_MANAGEMENT',
        'ST_ENABLE_PAGE_MANAGEMENT',
    ];

    public function createApplication(): Application
    {
        /** @var array<string, array{process: string|false, hasEnvironment: bool, environment: mixed, hasServer: bool, server: mixed}> $previousValues */
        $previousValues = [];

        foreach (self::MANAGEMENT_ENVIRONMENT_VARIABLES as $environmentVariable) {
            $previousValues[$environmentVariable] = [
                'process' => getenv($environmentVariable),
                'hasEnvironment' => array_key_exists($environmentVariable, $_ENV),
                'environment' => $_ENV[$environmentVariable] ?? null,
                'hasServer' => array_key_exists($environmentVariable, $_SERVER),
                'server' => $_SERVER[$environmentVariable] ?? null,
            ];

            putenv($environmentVariable.'=false');
            $_ENV[$environmentVariable] = 'false';
            $_SERVER[$environmentVariable] = 'false';
        }

        try {
            return parent::createApplication();
        } finally {
            foreach ($previousValues as $environmentVariable => $previousValue) {
                if ($previousValue['process'] === false) {
                    putenv($environmentVariable);
                } else {
                    putenv($environmentVariable.'='.$previousValue['process']);
                }

                if ($previousValue['hasEnvironment']) {
                    $_ENV[$environmentVariable] = $previousValue['environment'];
                } else {
                    unset($_ENV[$environmentVariable]);
                }

                if ($previousValue['hasServer']) {
                    $_SERVER[$environmentVariable] = $previousValue['server'];
                } else {
                    unset($_SERVER[$environmentVariable]);
                }
            }
        }
    }
}

pest()->use(BootsWithContentManagementDisabled::class);

it('returns 404 for content routes when their management options are disabled', function () {
    expect(config('stickler.options.enable_blog_management'))->toBeFalse()
        ->and(config('stickler.options.enable_project_management'))->toBeFalse()
        ->and(config('stickler.options.enable_page_management'))->toBeFalse();

    $superAdmin = User::factory()->create();
    $superAdmin->assignRole(Role::factory()->create(['name' => 'Super Admin']));
    $this->actingAs($superAdmin);

    foreach ([
        'posts.index' => '/posts',
        'posts.show' => '/posts/example-post',
        'projects.index' => '/projects',
        'projects.show' => '/projects/example-project',
        'pages.index' => '/pages',
        'pages.show' => '/example-page',
        'filament.admin.resources.posts.index' => '/admin/posts',
        'filament.admin.resources.projects.index' => '/admin/projects',
        'filament.admin.resources.pages.index' => '/admin/pages',
    ] as $routeName => $path) {
        expect(Route::has($routeName))->toBeFalse();

        $this->get($path)->assertNotFound();
    }

    expect(Route::has('welcome.index'))->toBeTrue();

    $this->get('/')->assertSuccessful();
});
