<?php

use App\Models\Page;
use App\Models\Permission;
use App\Models\Post;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use App\Providers\Spatie\AccessServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

test('it extends ServiceProvider', function () {
    $provider = new AccessServiceProvider(app());

    expect($provider)->toBeInstanceOf(ServiceProvider::class);
});

test('it is registered in the application', function () {
    expect(app()->getLoadedProviders())->toHaveKey(AccessServiceProvider::class);
});

test('super admin role is implicitly granted all permissions via gate before', function () {
    $provider = new AccessServiceProvider(app());
    $provider->boot();

    Role::firstOrCreate(['name' => 'Super Admin']);
    Role::firstOrCreate(['name' => 'Regular Role']);

    $superAdminUser = User::factory()->create();
    $superAdminUser->assignRole('Super Admin');

    $regularUser = User::factory()->create();
    $regularUser->assignRole('Regular Role');

    expect(Gate::forUser($superAdminUser)->allows('non-existent-permission'))->toBeTrue()
        ->and(Gate::forUser($regularUser)->allows('non-existent-permission'))->toBeFalse();

});

test('super admin retains policy access when content management options are disabled', function () {
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole(Role::factory()->create(['name' => 'Super Admin']));

    config()->set('stickler.options.enable_blog_management', false);
    config()->set('stickler.options.enable_project_management', false);
    config()->set('stickler.options.enable_page_management', false);

    expect(Gate::forUser($superAdmin)->allows('viewAny', Page::class))->toBeTrue()
        ->and(Gate::forUser($superAdmin)->allows('viewAny', Post::class))->toBeTrue()
        ->and(Gate::forUser($superAdmin)->allows('viewAny', Project::class))->toBeTrue();
});

test('viewLogViewer gate requires access logs permission', function () {
    $provider = new AccessServiceProvider(app());
    $provider->boot();

    Permission::firstOrCreate(['name' => 'access logs']);

    $userWithoutPermission = User::factory()->create();
    $userWithPermission = User::factory()->create();
    $userWithPermission->givePermissionTo('access logs');

    expect(Gate::forUser($userWithoutPermission)->allows('viewLogViewer'))->toBeFalse()
        ->and(Gate::forUser($userWithPermission)->allows('viewLogViewer'))->toBeTrue();
});

test('downloadLogFile gate requires download logs permission', function () {
    $provider = new AccessServiceProvider(app());
    $provider->boot();

    Permission::firstOrCreate(['name' => 'download logs']);

    $userWithoutPermission = User::factory()->create();
    $userWithPermission = User::factory()->create();
    $userWithPermission->givePermissionTo('download logs');

    expect(Gate::forUser($userWithoutPermission)->allows('downloadLogFile'))->toBeFalse()
        ->and(Gate::forUser($userWithPermission)->allows('downloadLogFile'))->toBeTrue();
});

test('deleteLogFile gate requires delete logs permission', function () {
    $provider = new AccessServiceProvider(app());
    $provider->boot();

    Permission::firstOrCreate(['name' => 'delete logs']);

    $userWithoutPermission = User::factory()->create();
    $userWithPermission = User::factory()->create();
    $userWithPermission->givePermissionTo('delete logs');

    expect(Gate::forUser($userWithoutPermission)->allows('deleteLogFile'))->toBeFalse()
        ->and(Gate::forUser($userWithPermission)->allows('deleteLogFile'))->toBeTrue();
});
