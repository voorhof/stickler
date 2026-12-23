<?php

/** @noinspection PhpParamsInspection, PhpUndefinedMethodInspection */

use App\Filament\Actions\UnverifyEmailBulkAction;
use App\Filament\Resources\Users\Pages\ListUsers;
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
        $action = UnverifyEmailBulkAction::make();

        expect($action->getName())->toBe('unverifyEmailBulk');
    });
});

describe('action execution', function () {
    it('unverifies selected verified users and leaves unverified users unchanged', function () {
        $verifiedUser = User::factory()->create();
        $unverifiedUser = User::factory()->unverified()->create();

        livewire(ListUsers::class)
            ->callTableBulkAction('unverifyEmailBulk', collect([$verifiedUser, $unverifiedUser]))
            ->assertNotified();

        $verifiedUser->refresh();
        $unverifiedUser->refresh();

        expect($verifiedUser->email_verified_at)->toBeNull()
            ->and($unverifiedUser->email_verified_at)->toBeNull();

        $verifiedActivity = Activity::query()
            ->where('description', __('Email unverified at'))
            ->where('subject_id', $verifiedUser->id)
            ->latest('id')
            ->first();

        expect($verifiedActivity)->not->toBeNull()
            ->and($verifiedActivity->event)->toBe('updated')
            ->and($verifiedActivity->causer->is($this->adminUser))->toBeTrue()
            ->and(Activity::query()
                ->where('description', __('Email unverified at'))
                ->where('subject_id', $unverifiedUser->id)
                ->exists())->toBeFalse();
    });
});
