<nav class="c-navbar navbar">
    <div class="container-xl">
        <a class="navbar-brand js-home-link" href="{{ route('welcome.index') }}">
            <x-logo />
        </a>

        <div class="d-flex align-items-center">
            {{-- Cart --}}
            @if (config('stickler.options.enable_shopping_cart') && config('stickler.options.enable_shop_management'))
                <a
                    href="{{ route('cart.index') }}"
                    @class([
                        'nav-link position-relative me-4',
                        'active' => request()->routeIs('cart.index'),
                    ])
                    aria-label="{{ __('View cart') }}"
                >
                    <span class="fs-4">
                        <x-icons.cart />
                    </span>
                    @if ($cartItemCount > 0)
                        <span
                            class="position-absolute translate-middle badge rounded-pill bg-primary start-100"
                            style="top: 0.5rem; font-weight: 400; font-size: 11px"
                        >
                            {{ $cartItemCount }}
                        </span>
                    @endif
                </a>
            @endif

            {{-- User dashboard --}}
            @if (config('stickler.options.enable_public_login'))
                <a
                    href="{{ route('account.dashboard') }}"
                    @class([
                        'nav-link position-relative me-4',
                        'active' => request()->routeIs('account.*'),
                    ])
                    aria-label="{{ __('Dashboard') }}"
                >
                    <span class="fs-4">
                        <x-icons.person-circle />
                    </span>
                </a>
            @endif

            {{-- Offcanvas toggler --}}
            <button
                class="navbar-toggler"
                type="button"
                data-toggle="offcanvas"
                data-target="#offcanvasNav"
                aria-controls="offcanvasNav"
                aria-label="Toggle offcanvas navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </div>
</nav>
