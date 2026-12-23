<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Database\Eloquent\Model;

class LogAuthenticationEvents
{
    public function handleLogin(Login $event): void
    {
        if (! $event->user instanceof Model) {
            return;
        }

        $this->log($event->user, 'login', __('User account logged in.'));
    }

    public function handleLogout(Logout $event): void
    {
        if (! $event->user instanceof Model) {
            return;
        }

        $this->log($event->user, 'logout', __('User account logged out.'));
    }

    private function log(Model $user, string $event, string $description): void
    {
        activity('authentication')
            ->by($user)
            ->on($user)
            ->event($event)
            ->log($description);
    }
}
