<?php

/** @noinspection PhpUnhandledExceptionInspection */

use App\Filament\Actions\Spatie\ClearResponseCacheAction;
use App\Models\Activity;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Artisan;

use function Pest\Livewire\livewire;

use Spatie\Health\ResultStores\ResultStore;

beforeEach(function () {
    Filament::bootCurrentPanel();

    $this->adminUser = User::factory()->create();

    $permissions = collect([
        'access admin',
        'access health page',
    ])->map(fn (string $name): Permission => Permission::create(['name' => $name]));

    $adminRole = Role::factory()->create(['name' => 'Admin']);
    $adminRole->givePermissionTo($permissions);

    $this->adminUser->assignRole($adminRole);

    $this->actingAs($this->adminUser);
});

describe('authorization', function () {
    it('is not authorized for users without the health page permission', function () {
        $restrictedUser = User::factory()->create();
        $restrictedRole = Role::factory()->create(['name' => 'Restricted', 'guard_name' => 'web']);
        $restrictedRole->givePermissionTo('access admin');
        $restrictedUser->assignRole($restrictedRole);

        $this->actingAs($restrictedUser);

        expect(ClearResponseCacheAction::make()->isAuthorized())->toBeFalse();
    });
});

describe('action configuration', function () {
    it('has the correct default name', function () {
        $action = ClearResponseCacheAction::make();
        expect($action->getName())->toBe('clearResponseCache');
    });
});

describe('action execution', function () {
    it('can call the clearResponseCache action and logs the activity', function () {
        Artisan::shouldReceive('call')->with('responsecache:clear')->once();
        Artisan::shouldReceive('output')->once()->andReturn('Cache cleared successfully!');

        $page = new class extends Page
        {
            public function render(): Illuminate\Contracts\View\View
            {
                $checkResults = app(ResultStore::class)->latestResults();

                return view('filament.pages.spatie.health', ['checkResults' => $checkResults]);
            }

            public function getHeaderActions(): array
            {
                return [
                    ClearResponseCacheAction::make(),
                ];
            }
        };

        livewire($page::class)
            ->callAction('clearResponseCache')
            ->assertNotified();

        $activity = Activity::query()
            ->where('description', __('Response cache is cleared!'))
            ->latest('id')
            ->first();

        expect($activity)->not->toBeNull()
            ->and($activity->event)->toBe('updated')
            ->and($activity->causer->is($this->adminUser))->toBeTrue();
    });
});
