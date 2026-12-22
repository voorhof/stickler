<?php

/** @noinspection PhpUndefinedMethodInspection */

use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Plugins\BusinessHoursPlugin;
use App\Filament\Resources\Carts\CartResource;
use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\Messages\MessageResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\ProductVariantOptionTypes\ProductVariantOptionTypeResource;
use App\Filament\Resources\Projects\ProjectResource;
use App\Http\Middleware\SetLocaleFromUserPreference;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Providers\Filament\AdminPanelProvider;
use Asmit\ResizedColumn\ResizedColumnPlugin;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Support\Facades\FilamentView;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

test('it extends PanelProvider', function () {
    $provider = new AdminPanelProvider(app());

    expect($provider)->toBeInstanceOf(PanelProvider::class);
});

test('it is registered in the application', function () {
    expect(app()->getLoadedProviders())->toHaveKey(AdminPanelProvider::class);
});

test('it configures the admin panel with correct id and path', function () {
    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);

    expect($panel->getId())->toBe('admin')
        ->and($panel->getPath())->toBe('admin')
        ->and($panel->isDefault())->toBeTrue();
});

test('it configures panel features and authentication options', function () {
    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);

    expect($panel->hasUnsavedChangesAlerts())->toBeTrue()
        ->and($panel->hasDatabaseTransactions())->toBeTrue()
        ->and($panel->hasDatabaseNotifications())->toBeTrue()
        ->and($panel->hasLogin())->toBeTrue()
        ->and($panel->hasPasswordReset())->toBeTrue()
        ->and($panel->hasEmailVerification())->toBeTrue()
        ->and($panel->hasEmailChangeVerification())->toBeTrue()
        ->and($panel->hasProfile())->toBeTrue()
        ->and($panel->getProfilePage())->toBe(EditProfile::class);
});

test('it configures layout dimensions and colors', function () {
    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);

    expect($panel->getMaxContentWidth())->toBe(Width::ScreenExtraLarge)
        ->and($panel->getSidebarWidth())->toBe('17rem')
        ->and($panel->getColors()['primary'])->toBe(Color::Amber);
});

test('it configures panel middleware correctly', function () {
    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);

    $middleware = $panel->getMiddleware();

    expect($middleware)->toContain(
        EncryptCookies::class,
        AddQueuedCookiesToResponse::class,
        StartSession::class,
        AuthenticateSession::class,
        SetLocaleFromUserPreference::class,
        ShareErrorsFromSession::class,
        PreventRequestForgery::class,
        SubstituteBindings::class,
        DisableBladeIconComponents::class,
        DispatchServingFilamentEvent::class,
    );
});

test('it configures auth middleware correctly', function () {
    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);

    expect($panel->getAuthMiddleware())->toContain(Authenticate::class);
});

test('it configures resized column plugin', function () {
    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);

    expect($panel->hasPlugin('asmit-resized-column'))->toBeTrue()
        ->and($panel->getPlugin('asmit-resized-column'))->toBeInstanceOf(ResizedColumnPlugin::class);
});

test('it configures filament business hours plugin', function () {
    config()->set('stickler.options.enable_opening_hours', true);

    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);

    expect($panel->hasPlugin('filament-business-hours'))->toBeTrue()
        ->and($panel->getPlugin('filament-business-hours'))->toBeInstanceOf(BusinessHoursPlugin::class);
});

test('it does not register the business hours plugin when opening hours are disabled', function () {
    config()->set('stickler.options.enable_opening_hours', false);

    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);

    expect($panel->hasPlugin('filament-business-hours'))->toBeFalse();
});

test('it registers render hooks on boot', function () {
    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);
    $panel->boot();

    expect(FilamentView::hasRenderHook(PanelsRenderHook::SCRIPTS_BEFORE))->toBeTrue();
});

test('it registers shop resources and discovers pages and widgets', function () {
    config()->set('stickler.options.enable_shop_management', true);
    config()->set('stickler.options.enable_contact_messages', true);

    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);

    expect($panel->getResources())->toContain(
        CartResource::class,
        CategoryResource::class,
        OrderResource::class,
        ProductResource::class,
        ProductVariantOptionTypeResource::class,
        MessageResource::class,
    )
        ->and($panel->getPageDirectories())->toContain(app_path('Filament/Pages'))
        ->and($panel->getWidgetDirectories())->toContain(app_path('Filament/Widgets'));
});

test('it does not register shop resources when shop management is disabled', function () {
    config()->set('stickler.options.enable_shop_management', false);

    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);

    expect($panel->getResources())->not->toContain(
        CartResource::class,
        OrderResource::class,
        ProductResource::class,
        ProductVariantOptionTypeResource::class,
    )
        ->and($panel->getResources())->toContain(
            CategoryResource::class,
            PageResource::class,
            PostResource::class,
            ProjectResource::class,
        );
});

test('it does not register the message resource when contact messages are disabled', function () {
    config()->set('stickler.options.enable_contact_messages', false);

    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);

    expect($panel->getResources())->not->toContain(MessageResource::class);
});

test('it registers content resources when management options are enabled', function () {
    config()->set('stickler.options.enable_blog_management', true);
    config()->set('stickler.options.enable_project_management', true);
    config()->set('stickler.options.enable_page_management', true);

    $panel = new AdminPanelProvider(app())->panel(new Panel);

    expect($panel->getResources())->toContain(
        PageResource::class,
        PostResource::class,
        ProjectResource::class,
    );
});

test('it excludes only the content resource disabled by its management option', function (
    string $option,
    string $disabledResource,
    string $enabledResourceOne,
    string $enabledResourceTwo,
) {
    config()->set('stickler.options.enable_blog_management', true);
    config()->set('stickler.options.enable_project_management', true);
    config()->set('stickler.options.enable_page_management', true);
    config()->set($option, false);

    $panel = new AdminPanelProvider(app())->panel(new Panel);

    expect($panel->getResources())
        ->not->toContain($disabledResource)
        ->and($panel->getResources())->toContain($enabledResourceOne, $enabledResourceTwo);
})->with([
    'pages' => [
        'stickler.options.enable_page_management',
        PageResource::class,
        PostResource::class,
        ProjectResource::class,
    ],
    'blogposts' => [
        'stickler.options.enable_blog_management',
        PostResource::class,
        PageResource::class,
        ProjectResource::class,
    ],
    'projects' => [
        'stickler.options.enable_project_management',
        ProjectResource::class,
        PageResource::class,
        PostResource::class,
    ],
]);

test('it configures brand logo', function () {
    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);

    expect($panel->getBrandLogo())->not->toBeNull();
});

test('it registers the admin panel in Filament manager', function () {
    $panel = Filament::getPanel('admin');

    expect($panel)->not->toBeNull()
        ->and($panel->getId())->toBe('admin')
        ->and($panel->isDefault())->toBeTrue();
});

test('it configures navigation items correctly', function () {
    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);

    $navigationItems = $panel->getNavigationItems();

    expect($navigationItems)->toHaveCount(2);

    $logViewerItem = $navigationItems[0];
    expect($logViewerItem->getLabel())->toBe('Log Viewer ↗')
        ->and($logViewerItem->getUrl())->toBe(route('log-viewer.index'))
        ->and($logViewerItem->getIcon())->toBe(Heroicon::OutlinedSquare3Stack3d)
        ->and($logViewerItem->getGroup())->toBe(__('Settings'))
        ->and($logViewerItem->getSort())->toBe(9800);

    $telescopeItem = $navigationItems[1];
    expect($telescopeItem->getLabel())->toBe('Telescope ↗')
        ->and($telescopeItem->getUrl())->toBe(url(config('telescope.path')))
        ->and($telescopeItem->getIcon())->toBe(Heroicon::OutlinedSparkles)
        ->and($telescopeItem->getGroup())->toBe(__('Settings'))
        ->and($telescopeItem->getSort())->toBe(9900)
        ->and($telescopeItem->isVisible())->toBeTrue();
});

test('it hides the Telescope navigation item in production', function () {
    $application = app();
    $originalEnvironment = $application->environment();
    $application->detectEnvironment(fn (): string => 'production');

    try {
        $navigationItems = new AdminPanelProvider($application)->panel(new Panel)->getNavigationItems();
        $telescopeItem = collect($navigationItems)->first(
            fn (NavigationItem $navigationItem): bool => $navigationItem->getLabel() === 'Telescope ↗',
        );
        $telescopeItemIsVisible = $telescopeItem?->isVisible();
    } finally {
        $application->detectEnvironment(fn (): string => $originalEnvironment);
    }

    expect($telescopeItem)->not->toBeNull()
        ->and($telescopeItemIsVisible)->toBeFalse();
});

test('it configures user menu items correctly', function () {
    $provider = new AdminPanelProvider(app());
    $panel = $provider->panel(new Panel);

    $userMenuItems = $panel->getUserMenuItems();

    expect($userMenuItems)->toHaveKey('locale-en_US')
        ->and($userMenuItems)->toHaveKey('locale-nl_BE');

    $enItem = $userMenuItems['locale-en_US'];
    $nlItem = $userMenuItems['locale-nl_BE'];

    expect($enItem->getUrl())->toBe(route('filament.admin.locale.update', ['locale' => 'en_US']))
        ->and($nlItem->getUrl())->toBe(route('filament.admin.locale.update', ['locale' => 'nl_BE']))
        ->and($enItem->shouldPostToUrl())->toBeTrue()
        ->and($nlItem->shouldPostToUrl())->toBeTrue();

    $originalLocale = app()->getLocale();

    $adminUser = User::factory()->create([
        'password' => 'password',
        'locale' => 'nl_BE',
    ]);
    $adminRole = Role::factory()->create(['name' => 'Admin']);
    $adminRole->givePermissionTo(Permission::create(['name' => 'access admin']));
    $adminUser->assignRole($adminRole);
    $this->actingAs($adminUser);

    expect($enItem->getLabel())->toBe('English')
        ->and($nlItem->getLabel())->toBe('✓ Nederlands');

    $adminUser->update(['locale' => 'en_US']);
    expect($enItem->getLabel())->toBe('✓ English')
        ->and($nlItem->getLabel())->toBe('Nederlands');

    app()->setLocale($originalLocale);
});
