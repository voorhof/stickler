<?php

use App\Filament\Actions\Spatie\PauseHealthCheckAction;
use App\Filament\Pages\Spatie\Health;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Artisan;

use function Pest\Livewire\livewire;

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    Filament::bootCurrentPanel();

    $this->healthAdmin = User::factory()->create();
    $healthPagePermission = Permission::create(['name' => 'access health page']);
    $adminRole = Role::factory()->create(['name' => 'Admin']);
    $adminRole->givePermissionTo($healthPagePermission);
    $this->healthAdmin->assignRole($adminRole);

    $this->actingAs($this->healthAdmin);
});

it('is unauthorized for users without the health page permission', function () {
    $restrictedUser = User::factory()->create();

    $this->actingAs($restrictedUser);

    expect(PauseHealthCheckAction::make()->isAuthorized())->toBeFalse();
});

it('has a unique action name', function () {
    expect(PauseHealthCheckAction::make()->getName())->toBe('pauseHealthCheck');
});

it('pauses checks and notifies the user with the final command output line', function () {
    Artisan::shouldReceive('call')
        ->with('health:pause 86400')
        ->once();
    Artisan::shouldReceive('output')
        ->once()
        ->andReturn('First line'.PHP_EOL.'Health checks paused');

    livewire(Health::class)
        ->assertActionExists('healthCheck')
        ->assertActionExists('pauseHealthCheck')
        ->callAction('pauseHealthCheck')
        ->assertNotified(__('Health check paused!'));

    expect($this->healthAdmin->notifications()->first()->data)
        ->toMatchArray([
            'title' => __('Health check paused!'),
            'body' => 'Health checks paused',
            'status' => 'danger',
        ]);
});

it('uses a default notification message when the command output is empty', function () {
    Artisan::shouldReceive('call')
        ->with('health:pause 86400')
        ->once();
    Artisan::shouldReceive('output')
        ->once()
        ->andReturn(" \n\t ");

    livewire(Health::class)
        ->callAction('pauseHealthCheck')
        ->assertNotified(__('Health check paused!'));

    expect($this->healthAdmin->notifications()->first()->data['body'])
        ->toBe(__('All done!'));
});
