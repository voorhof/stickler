<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\Feature\routes\BootsWithShoppingCartDisabled;

pest()->use(BootsWithShoppingCartDisabled::class)
    ->use(LazilyRefreshDatabase::class);

it('omits public cart and order routes when shopping is disabled', function () {
    expect(config('stickler.options.enable_shopping_cart'))->toBeFalse();

    foreach ([
        'cart.index',
        'cart.add',
        'cart.items.update',
        'cart.items.remove',
        'checkout.index',
        'checkout.store',
        'checkout.pay',
        'order.confirmed',
        'account.orders.index',
        'account.orders.show',
    ] as $routeName) {
        expect(Route::has($routeName))->toBeFalse();
    }

    expect(Route::has('payment.webhook.mollie'))->toBeTrue();

    $user = User::factory()->create();

    $this->get('/cart')->assertNotFound();
    $this->get('/checkout')->assertNotFound();
    $this->actingAs($user)->get('/account/orders')->assertNotFound();
    $this->post('/payment/webhook/mollie')->assertBadRequest()
        ->assertJson(['error' => 'Invalid payload']);
});

it('hides shopping and order controls from product and account pages', function () {
    $user = User::factory()->create();
    $order = Order::factory()->for($user)->create();
    $product = Product::factory()->create(['stock_quantity' => 100]);

    $homeResponse = $this->get('/');
    $productResponse = $this->get(route('products.show', $product));
    $dashboardResponse = $this->actingAs($user)->get('/account/dashboard');

    $homeResponse->assertDontSee('/cart', false);
    $productResponse->assertDontSee(__('Add to cart'))
        ->assertDontSee(__('View cart'));
    $dashboardResponse->assertDontSee(__('Latest orders'))
        ->assertDontSee(__('My orders'))
        ->assertDontSee(__('Start shopping'))
        ->assertDontSee($order->order_number)
        ->assertDontSee('/account/orders', false);
});
