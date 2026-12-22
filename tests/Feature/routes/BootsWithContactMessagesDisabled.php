<?php

/** @noinspection PhpUndefinedClassInspection */

namespace Tests\Feature\routes;

use Illuminate\Foundation\Application;

trait BootsWithContactMessagesDisabled
{
    public function createApplication(): Application
    {
        $previousProcessValue = getenv('ST_ENABLE_CONTACT_MESSAGES');
        $hasPreviousEnvValue = array_key_exists('ST_ENABLE_CONTACT_MESSAGES', $_ENV);
        $previousEnvValue = $_ENV['ST_ENABLE_CONTACT_MESSAGES'] ?? null;
        $hasPreviousServerValue = array_key_exists('ST_ENABLE_CONTACT_MESSAGES', $_SERVER);
        $previousServerValue = $_SERVER['ST_ENABLE_CONTACT_MESSAGES'] ?? null;

        putenv('ST_ENABLE_CONTACT_MESSAGES=false');
        $_ENV['ST_ENABLE_CONTACT_MESSAGES'] = 'false';
        $_SERVER['ST_ENABLE_CONTACT_MESSAGES'] = 'false';

        try {
            return parent::createApplication();
        } finally {
            if ($previousProcessValue === false) {
                putenv('ST_ENABLE_CONTACT_MESSAGES');
            } else {
                putenv('ST_ENABLE_CONTACT_MESSAGES='.$previousProcessValue);
            }

            if ($hasPreviousEnvValue) {
                $_ENV['ST_ENABLE_CONTACT_MESSAGES'] = $previousEnvValue;
            } else {
                unset($_ENV['ST_ENABLE_CONTACT_MESSAGES']);
            }

            if ($hasPreviousServerValue) {
                $_SERVER['ST_ENABLE_CONTACT_MESSAGES'] = $previousServerValue;
            } else {
                unset($_SERVER['ST_ENABLE_CONTACT_MESSAGES']);
            }
        }
    }
}
