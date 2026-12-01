<x-layouts.app>
    <section class="py-5">
        <div class="container-xl">
            <h1 class="mb-4">{{ __('Cart') }}</h1>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('warning'))
                <div class="alert alert-primary alert-dismissible fade show" role="alert">
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($cart->isEmpty())
                <div class="alert alert-info">{{ __('Your cart is empty') }}</div>
                <a href="{{ route('products.index') }}" class="btn btn-primary"> {{ __('Browse products') }} </a>
            @else
                <div class="table-responsive">
                    <table class="table-striped table">
                        <thead>
                            <tr>
                                <th></th>
                                <th>{{ __('Product') }}</th>
                                <th>{{ __('Quantity') }}</th>
                                <th>{{ __('Unit price') }}</th>
                                <th>{{ __('Total price') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cart->cartItems as $item)
                                <tr>
                                    <td>
                                        @if ($item->product && $item->product->getFirstMediaUrl('cover', 'thumb'))
                                            <img
                                                src="{{ $item->product->getFirstMediaUrl('cover', 'thumb') }}"
                                                alt="{{ $item->product_name }}"
                                                class="img-thumbnail"
                                                style="width: 40px; height: 40px; object-fit: cover"
                                                loading="lazy"
                                            />
                                        @endif
                                    </td>
                                    <td>
                                        <strong>
                                            @if ($item->product)
                                                <a href="{{ route('products.show', $item->product) }}">{{ $item->product_name }}</a>
                                            @else
                                                {{ $item->product_name }}
                                            @endif
                                        </strong>
                                        @if ($item->product_variant_label)
                                            <br
                                            /><small class="text-muted">{{ $item->product_variant_label }}</small>
                                        @endif
                                        @if ($item->sku)
                                            <br
                                            /><small class="text-muted">{{ __('SKU') }}: {{ $item->sku }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->isInStock())
                                            <form
                                                action="{{ route('cart.items.update', $item) }}"
                                                method="POST"
                                                class="d-inline"
                                            >
                                                <x-csrf-input />
                                                <div class="input-group input-group-sm" style="width: 140px">
                                                    <input
                                                        type="number"
                                                        name="quantity"
                                                        value="{{ $item->quantity }}"
                                                        min="1"
                                                        class="form-control"
                                                    />
                                                    <button type="submit" class="btn btn-outline-secondary">
                                                        {{ __('Update') }}
                                                    </button>
                                                </div>
                                            </form>
                                        @else
                                            <span class="text-danger">0</span>
                                            <small class="text-muted d-block">{{ __('Out of stock') }}</small>
                                        @endif
                                    </td>
                                    <td>{{ number_format($item->unit_price, 2) }} €</td>
                                    <td>{{ number_format($item->total_price, 2) }} €</td>
                                    <td>
                                        <form
                                            action="{{ route('cart.items.remove', $item) }}"
                                            method="POST"
                                            class="d-inline"
                                        >
                                            <x-csrf-input />
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                {{ __('Remove') }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end"><strong>{{ __('Subtotal') }}:</strong></td>
                                <td colspan="2"><strong>{{ number_format($cart->total, 2) }} €</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if (config('stickler.options.enable_public_login'))
                    <div class="mb-4">
                        @guest
                            <p class="text-muted text-end">
                                {{ __('Already have an account?') }}
                                <a href="{{ route('login') }}">{{ __('Log in') }}</a>
                                {{ __('or') }}
                                <a href="{{ route('register') }}">{{ __('create an account to track your order') }}</a>.
                            </p>
                        @endguest
                        @auth
                            <p class="text-muted">
                                {{ __('Logged in as') }} <strong>{{ auth()->user()->name }}</strong>.
                            </p>
                        @endauth
                    </div>
                @endif

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        {{ __('Continue shopping') }}
                    </a>
                    @guest
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary">{{ __('Proceed as guest') }}</a>
                    @else
                        <a
                            href="{{ route('checkout.index') }}"
                            class="btn btn-primary"
                        >{{ __('Proceed to checkout') }}</a>
                    @endguest
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
