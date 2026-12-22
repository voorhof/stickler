<?php

use App\Actions\Sluggable\GenerateSlugAction;
use App\Http\Controllers\Payment\PaymentWebhookController;
use App\Http\Controllers\Public\BrandbookController;
use App\Http\Controllers\Public\CartController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\PostController;
use App\Http\Controllers\Public\ProductController;
use App\Http\Controllers\Public\ProjectController;
use App\Http\Controllers\Public\TermsController;
use App\Http\Controllers\Public\WelcomeController;
use Illuminate\Support\Facades\Route;
use Spatie\Honeypot\ProtectAgainstSpam;
use Spatie\HttpLogger\Middlewares\HttpLogger;

/**
 * GET routes with Cache-Control header and TrackPageView middleware
 *
 * Note: Add extra added routes you want to keep counts for,
 * to $trackedRouteNames inside the TrackPageView class.
 */
Route::middleware('cache.dynamic:public;max_age=60;s_maxage=300;stale_while_revalidate=600;etag')->group(function () {
    /**
     * Index welcome route for the application
     */
    Route::get('/', [WelcomeController::class, 'index'])
        ->name('welcome.index');

    /**
     * ContactController routes
     */
    Route::get('/contact', [ContactController::class, 'index'])
        ->name('contact.index');

    /**
     * TermsController routes
     */
    Route::name('terms.')
        ->group(function () {
            Route::get('/algemene-voorwaarden', [TermsController::class, 'terms'])
                ->name('terms');

            Route::get('/privacy-policy', [TermsController::class, 'privacy'])
                ->name('privacy');

            Route::get('/cookie-policy', [TermsController::class, 'cookie'])
                ->name('cookie');
        });

    /**
     * PostController routes
     */
    if (config('stickler.options.enable_blog_management')) {
        Route::get('/posts', [PostController::class, 'index'])
            ->name('posts.index');
        Route::get('/posts/{post}', [PostController::class, 'show'])
            ->name('posts.show');
    }

    /**
     * ProductController routes
     */
    if (config('stickler.options.enable_shop_management')) {
        Route::get('/products', [ProductController::class, 'index'])
            ->name('products.index');
        Route::get('/products/{product}', [ProductController::class, 'show'])
            ->name('products.show');
    }

    /**
     * ProjectController routes
     */
    if (config('stickler.options.enable_project_management')) {
        Route::get('/projects', [ProjectController::class, 'index'])
            ->name('projects.index');
        Route::get('/projects/{project}', [ProjectController::class, 'show'])
            ->name('projects.show');
    }
});

/**
 * ContactController POST route (rate limited to prevent abuse)
 */
if (config('stickler.options.enable_contact_messages')) {
    Route::post('/contact', [ContactController::class, 'store'])
        ->name('contact.store')
        ->middleware([HttpLogger::class, ProtectAgainstSpam::class, 'throttle:3,1']);
}

/**
 * Shopping cart and checkout routes
 */
if (config('stickler.options.enable_shopping_cart') && config('stickler.options.enable_shop_management')) {
    /**
     * CartController GET route (personal, never cached)
     */
    Route::get('/cart', [CartController::class, 'index'])
        ->middleware('doNotCacheResponse')
        ->name('cart.index');

    /**
     * CartController POST routes (group rate limited to prevent abuse)
     */
    Route::middleware(['throttle:10,1'])->group(function () {
        Route::post('/cart/add/{product}/{productVariant?}', [CartController::class, 'store'])
            ->name('cart.add');

        Route::post('/cart/items/{item}/update', [CartController::class, 'update'])
            ->name('cart.items.update');

        Route::post('/cart/items/{item}/remove', [CartController::class, 'destroy'])
            ->name('cart.items.remove');

        Route::post('/checkout', [CartController::class, 'storeOrder'])
            ->name('checkout.store');

        Route::post('/checkout/pay/{order}', [CartController::class, 'retryPayment'])
            ->name('checkout.pay');
    });

    /**
     * CartController Checkout GET route
     */
    Route::get('/checkout', [CartController::class, 'checkout'])
        ->name('checkout.index');

    Route::get('/order-confirmed/{order}', [CartController::class, 'thankYou'])
        ->name('order.confirmed');
}

/**
 * Payment webhook route remains available to process payments for existing orders.
 */
if (config('stickler.options.enable_shop_management')) {
    Route::post('/payment/webhook/mollie', [PaymentWebhookController::class, 'handleMollie'])
        ->middleware('throttle:30,1')
        ->name('payment.webhook.mollie');
}

/**
 * Test route
 */
if (app()->environment('local')) {
    Route::get('/test', function () {
        return view('test');
    });
}

/**
 * GET routes with Cache-Control header and TrackPageView middleware
 *
 * PageController routes (!put these routes last!)
 */
if (config('stickler.options.enable_page_management')) {
    Route::middleware('cache.dynamic:public;max_age=60;s_maxage=300;stale_while_revalidate=600;etag')->group(function () {
        Route::get('/pages', [PageController::class, 'index'])
            ->name('pages.index');
        Route::get('/{page}', [PageController::class, 'show'])
            ->where('page', GenerateSlugAction::getExcludedSlugsRegexPattern())
            ->name('pages.show');
    });
}

/**
 * BrandbookController routes
 */
Route::middleware(['can:access brandbook'])->group(function () {
    Route::get('/brandbook', [BrandbookController::class, 'index'])
        ->name('brandbook.index');
});
