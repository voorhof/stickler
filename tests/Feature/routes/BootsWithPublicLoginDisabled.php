<?php

/** @noinspection PhpUndefinedClassInspection */

namespace Tests\Feature\routes;

use Illuminate\Foundation\Application;

trait BootsWithPublicLoginDisabled
{
    public function createApplication(): Application
    {
        $previousProcessValue = getenv('ST_ENABLE_PUBLIC_LOGIN');
        $hasPreviousEnvValue = array_key_exists('ST_ENABLE_PUBLIC_LOGIN', $_ENV);
        $previousEnvValue = $_ENV['ST_ENABLE_PUBLIC_LOGIN'] ?? null;
        $hasPreviousServerValue = array_key_exists('ST_ENABLE_PUBLIC_LOGIN', $_SERVER);
        $previousServerValue = $_SERVER['ST_ENABLE_PUBLIC_LOGIN'] ?? null;

        putenv('ST_ENABLE_PUBLIC_LOGIN=false');
        $_ENV['ST_ENABLE_PUBLIC_LOGIN'] = 'false';
        $_SERVER['ST_ENABLE_PUBLIC_LOGIN'] = 'false';

        try {
            return parent::createApplication();
        } finally {
            if ($previousProcessValue === false) {
                putenv('ST_ENABLE_PUBLIC_LOGIN');
            } else {
                putenv('ST_ENABLE_PUBLIC_LOGIN='.$previousProcessValue);
            }

            if ($hasPreviousEnvValue) {
                $_ENV['ST_ENABLE_PUBLIC_LOGIN'] = $previousEnvValue;
            } else {
                unset($_ENV['ST_ENABLE_PUBLIC_LOGIN']);
            }

            if ($hasPreviousServerValue) {
                $_SERVER['ST_ENABLE_PUBLIC_LOGIN'] = $previousServerValue;
            } else {
                unset($_SERVER['ST_ENABLE_PUBLIC_LOGIN']);
            }
        }
    }
}
