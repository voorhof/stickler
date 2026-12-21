<?php

/** @noinspection PhpUndefinedClassInspection */

namespace Tests\Feature\routes;

use Illuminate\Foundation\Application;

trait BootsWithShopManagementDisabled
{
    public function createApplication(): Application
    {
        $previousProcessValue = getenv('ST_ENABLE_SHOP_MANAGEMENT');
        $hasPreviousEnvValue = array_key_exists('ST_ENABLE_SHOP_MANAGEMENT', $_ENV);
        $previousEnvValue = $_ENV['ST_ENABLE_SHOP_MANAGEMENT'] ?? null;
        $hasPreviousServerValue = array_key_exists('ST_ENABLE_SHOP_MANAGEMENT', $_SERVER);
        $previousServerValue = $_SERVER['ST_ENABLE_SHOP_MANAGEMENT'] ?? null;

        putenv('ST_ENABLE_SHOP_MANAGEMENT=false');
        $_ENV['ST_ENABLE_SHOP_MANAGEMENT'] = 'false';
        $_SERVER['ST_ENABLE_SHOP_MANAGEMENT'] = 'false';

        try {
            return parent::createApplication();
        } finally {
            if ($previousProcessValue === false) {
                putenv('ST_ENABLE_SHOP_MANAGEMENT');
            } else {
                putenv('ST_ENABLE_SHOP_MANAGEMENT='.$previousProcessValue);
            }

            if ($hasPreviousEnvValue) {
                $_ENV['ST_ENABLE_SHOP_MANAGEMENT'] = $previousEnvValue;
            } else {
                unset($_ENV['ST_ENABLE_SHOP_MANAGEMENT']);
            }

            if ($hasPreviousServerValue) {
                $_SERVER['ST_ENABLE_SHOP_MANAGEMENT'] = $previousServerValue;
            } else {
                unset($_SERVER['ST_ENABLE_SHOP_MANAGEMENT']);
            }
        }
    }
}
