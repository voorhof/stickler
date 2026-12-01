<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\Feature\routes\BootsWithPublicLoginDisabled;

pest()->use(BootsWithPublicLoginDisabled::class)
    ->use(LazilyRefreshDatabase::class);

it('omits public authentication routes and account redirects when disabled', function () {
    expect(config('stickler.options.enable_public_login'))->toBeFalse();

    foreach ([
        'login',
        'register',
        'logout',
        'password.request',
        'password.email',
        'password.reset',
        'password.store',
        'password.confirm',
        'password.update',
        'verification.notice',
        'verification.verify',
        'verification.send',
        'account.dashboard',
        'account.profile',
        'account.profile.update',
        'account.profile.destroy',
        'account.orders.index',
        'account.orders.show',
    ] as $routeName) {
        expect(Route::has($routeName))->toBeFalse();
    }

    expect(Route::has('filament.admin.auth.login'))->toBeTrue();

    $this->get('/admin/login')->assertOk();
    $this->get('/account')->assertNotFound();
    $this->get('/dashboard')->assertNotFound();
});

it('hides account, logout, login, and registration controls for guests and authenticated customers', function (bool $authenticated) {
    $user = User::factory()->create();

    if ($authenticated) {
        $this->actingAs($user);
    }

    $product = Product::factory()->create(['stock_quantity' => 100]);
    $cart = $authenticated
        ? Cart::factory()->forUser()->create(['user_id' => $user->id])
        : Cart::factory()->guest()->create();

    CartItem::factory()->create([
        'cart_id' => $cart->id,
        'product_id' => $product->id,
        'product_name' => $product->title,
        'quantity' => 1,
        'unit_price' => $product->price,
        'total_price' => $product->price,
    ]);

    $homeResponse = $this->get('/');
    $cartResponse = $this->withCookie('cart_token', $cart->cart_token)->get('/cart');
    $checkoutResponse = $this->withCookie('cart_token', $cart->cart_token)->get('/checkout');

    $homeResponse->assertSee(route('cart.index'), false)
        ->assertDontSee('/account/dashboard', false)
        ->assertDontSee('/account/logout', false)
        ->assertDontSee(__('Log out'));
    $cartResponse->assertViewIs('public.cart.index')
        ->assertSee(route('checkout.index'), false)
        ->assertDontSee('/login', false)
        ->assertDontSee('/registreer', false);
    $checkoutResponse->assertViewIs('public.checkout.index')
        ->assertSee(route('checkout.store'), false)
        ->assertDontSee('/login', false)
        ->assertDontSee('/registreer', false);
})->with([
    'guest' => false,
    'authenticated customer' => true,
]);
