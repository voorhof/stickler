<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\Feature\routes\BootsWithShopManagementDisabled;

pest()->use(BootsWithShopManagementDisabled::class);

it('omits shop management resource routes when shop management is disabled', function () {
    expect(config('stickler.options.enable_shop_management'))->toBeFalse();

    $superAdmin = User::factory()->create();
    $superAdmin->assignRole(Role::factory()->create(['name' => 'Super Admin']));
    $this->actingAs($superAdmin);

    foreach ([
        'filament.admin.resources.carts.index' => '/admin/carts',
        'filament.admin.resources.orders.index' => '/admin/orders',
        'filament.admin.resources.products.index' => '/admin/products',
        'filament.admin.resources.product-variant-option-types.index' => '/admin/product-variant-option-types',
    ] as $routeName => $path) {
        expect(Route::has($routeName))->toBeFalse();

        $this->get($path)->assertNotFound();
    }

    expect(Route::has('filament.admin.resources.pages.index'))->toBeTrue();

    $this->get('/admin/pages')->assertSuccessful();
});
