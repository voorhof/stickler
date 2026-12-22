<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\Feature\routes\BootsWithContentManagementDisabled;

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
