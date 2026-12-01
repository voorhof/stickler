<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Route;

it('redirects the legacy path to the home page', function (string $legacyPath) {
    $this->get($legacyPath)
        ->assertRedirect('/');
})->with([
    'home' => ['/home'],
    'welcome' => ['/welcome'],
]);

it('registers public authentication routes and redirects account paths by default', function () {
    expect((bool) config('stickler.options.enable_public_login'))->toBeTrue();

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
        expect(Route::has($routeName))->toBeTrue();
    }

    expect(Route::has('filament.admin.auth.login'))->toBeTrue();

    $this->get('/admin/login')->assertOk();
    $this->get('/account')->assertRedirect('/account/dashboard');
    $this->get('/dashboard')->assertRedirect('/account/dashboard');
});

it('renders account navigation and authenticated customer logout controls when public login is enabled', function (bool $authenticated) {
    $user = User::factory()->create();

    if ($authenticated) {
        $this->actingAs($user);
    }

    $homeResponse = $this->get('/');

    $homeResponse->assertSee(route('account.dashboard'), false);

    if ($authenticated) {
        $homeResponse->assertSee(__('Log out'))
            ->assertSee(route('logout'), false);
    } else {
        $homeResponse->assertDontSee(route('logout'), false);
    }
})->with([
    'guest' => false,
    'authenticated customer' => true,
]);

it('renders cart and checkout authentication links for guests and customers', function (bool $authenticated) {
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

    $homeResponse->assertSee(route('cart.index'), false);
    $cartResponse->assertViewIs('public.cart.index')
        ->assertSee(route('checkout.index'), false);
    $checkoutResponse->assertViewIs('public.checkout.index')
        ->assertSee(route('checkout.store'), false);

    if ($authenticated) {
        $cartResponse->assertDontSee(route('login'), false)
            ->assertDontSee(route('register'), false);
        $checkoutResponse->assertDontSee(route('login'), false)
            ->assertDontSee(route('register'), false);
    } else {
        $cartResponse->assertSee(route('login'), false)
            ->assertSee(route('register'), false);
        $checkoutResponse->assertSee(route('login'), false)
            ->assertSee(route('register'), false);
    }
})->with([
    'guest' => false,
    'authenticated customer' => true,
]);
