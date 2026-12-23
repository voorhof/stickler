<?php

/** @noinspection PhpUnhandledExceptionInspection */

use App\Filament\Actions\UnverifyEmailAction;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\Activity;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Filament\Facades\Filament;

use function Pest\Livewire\livewire;

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    Filament::bootCurrentPanel();

    $this->adminUser = User::factory()->create();

    $permissions = collect([
        'access admin',
        'view users',
        'update users',
    ])->map(fn (string $name): Permission => Permission::create(['name' => $name]));

    $adminRole = Role::factory()->create(['name' => 'Admin']);
    $adminRole->givePermissionTo($permissions);

    $this->adminUser->assignRole($adminRole);

    $this->actingAs($this->adminUser);
});

describe('action configuration', function () {
    it('has the correct default name', function () {
        $action = UnverifyEmailAction::make();

        expect($action->getName())->toBe('unverifyEmail');
    });
});

describe('visibility', function () {
    it('is hidden if the email is not verified', function () {
        $action = UnverifyEmailAction::make();
        $user = User::factory()->unverified()->create();

        $action->record($user);

        expect($action->isHidden())->toBeTrue();
    });

    it('is not hidden if the email is verified', function () {
        $action = UnverifyEmailAction::make();
        $user = User::factory()->create();

        $action->record($user);

        expect($action->isHidden())->toBeFalse();
    });
});

describe('action execution', function () {
    it('can unverify a user email and logs activity', function () {
        $user = User::factory()->create();

        livewire(EditUser::class, ['record' => $user->getRouteKey()])
            ->callAction('unverifyEmail')
            ->assertNotified();

        $user->refresh();
        expect($user->email_verified_at)->toBeNull();

        $activity = Activity::query()
            ->where('description', __('Email unverified at'))
            ->latest('id')
            ->first();

        expect($activity)->not->toBeNull()
            ->and($activity->event)->toBe('updated')
            ->and($activity->causer->is($this->adminUser))->toBeTrue();
    });
});
