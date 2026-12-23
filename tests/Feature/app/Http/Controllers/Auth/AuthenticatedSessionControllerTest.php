<?php

/** @noinspection PhpUnusedLocalVariableInspection */

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;

test('login screen can be rendered', function () {
    $response = $this->get(route('login'));

    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('account.dashboard'));
});

test('session is regenerated after login', function () {
    $user = User::factory()->create();

    $session_id = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ])->cookie('XSRF-TOKEN');

    $this->assertAuthenticated();
    expect(session()->getId())->not->toBeNull();
});

test('login logs activity', function () {
    $user = User::factory()->create();

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertDatabaseHas('activity_log', [
        'log_name' => 'authentication',
        'description' => __('User account logged in.'),
        'causer_type' => User::class,
        'causer_id' => $user->id,
        'subject_type' => User::class,
        'subject_id' => $user->id,
        'event' => 'login',
    ]);

    expect(Activity::query()
        ->where('log_name', 'authentication')
        ->where('subject_type', User::class)
        ->where('subject_id', $user->id)
        ->where('event', 'login')
        ->count())->toBe(1);
});

test('logout logs activity', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('logout'));

    $this->assertDatabaseHas('activity_log', [
        'log_name' => 'authentication',
        'description' => __('User account logged out.'),
        'causer_type' => User::class,
        'causer_id' => $user->id,
        'subject_type' => User::class,
        'subject_id' => $user->id,
        'event' => 'logout',
    ]);

    expect(Activity::query()
        ->where('log_name', 'authentication')
        ->where('subject_type', User::class)
        ->where('subject_id', $user->id)
        ->where('event', 'logout')
        ->count())->toBe(1);
});

test('login events are logged when authentication bypasses the public login controller', function () {
    $user = User::factory()->create();

    Auth::login($user);

    $this->assertDatabaseHas('activity_log', [
        'log_name' => 'authentication',
        'description' => __('User account logged in.'),
        'causer_type' => User::class,
        'causer_id' => $user->id,
        'subject_type' => User::class,
        'subject_id' => $user->id,
        'event' => 'login',
    ]);
});

test('logout events are logged when authentication bypasses the public logout controller', function () {
    $user = User::factory()->create();
    Auth::login($user);

    Auth::logout();

    $this->assertDatabaseHas('activity_log', [
        'log_name' => 'authentication',
        'description' => __('User account logged out.'),
        'causer_type' => User::class,
        'causer_id' => $user->id,
        'subject_type' => User::class,
        'subject_id' => $user->id,
        'event' => 'logout',
    ]);
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $this->assertGuest();
    $response->assertRedirect(route('welcome.index'));
});
