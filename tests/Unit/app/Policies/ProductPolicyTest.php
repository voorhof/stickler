<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Permission;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductVariantOption;
use App\Models\ProductVariantOptionType;
use App\Models\Role;
use App\Models\User;
use App\Policies\ProductPolicy;
use Illuminate\Support\Facades\Gate;

beforeEach(function () {
    $this->policy = new ProductPolicy;
});

test('product policy delegates all methods to base policy', function () {
    Permission::create(['name' => 'view products']);
    Permission::create(['name' => 'create products']);
    Permission::create(['name' => 'update products']);
    Permission::create(['name' => 'delete products']);

    $user = User::factory()->create();
    $user->givePermissionTo('view products', 'create products', 'update products', 'delete products');

    expect($this->policy->viewAny($user))->toBeTrue()
        ->and($this->policy->view($user))->toBeTrue()
        ->and($this->policy->create($user))->toBeTrue()
        ->and($this->policy->update($user))->toBeTrue()
        ->and($this->policy->reorder($user))->toBeTrue()
        ->and($this->policy->deleteAny($user))->toBeTrue()
        ->and($this->policy->delete($user))->toBeTrue()
        ->and($this->policy->restoreAny($user))->toBeTrue()
        ->and($this->policy->restore($user))->toBeTrue()
        ->and($this->policy->forceDeleteAny($user))->toBeTrue()
        ->and($this->policy->forceDelete($user))->toBeTrue();
});

test('shop management policies deny access when the feature is disabled', function () {
    Role::firstOrCreate(['name' => 'Super Admin']);

    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('Super Admin');

    expect(Gate::forUser($superAdmin)->allows('viewAny', Product::class))->toBeTrue();

    Permission::firstOrCreate(['name' => 'view products']);
    $authorizedUser = User::factory()->create();
    $authorizedUser->givePermissionTo('view products');

    config()->set('stickler.options.enable_shop_management', false);

    $shopModels = [
        Cart::class,
        CartItem::class,
        Category::class,
        Order::class,
        OrderItem::class,
        Product::class,
        ProductVariant::class,
        ProductVariantOption::class,
        ProductVariantOptionType::class,
    ];

    foreach ($shopModels as $shopModel) {
        expect(Gate::forUser($authorizedUser)->allows('viewAny', $shopModel))->toBeFalse();
    }
});
