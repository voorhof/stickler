<?php

/** @noinspection PhpUndefinedClassInspection */

namespace Tests\Feature\routes;

use Illuminate\Foundation\Application;

trait BootsWithShoppingCartDisabled
{
    public function createApplication(): Application
    {
        $previousProcessValue = getenv('ST_ENABLE_SHOPPING_CART');
        $hasPreviousEnvValue = array_key_exists('ST_ENABLE_SHOPPING_CART', $_ENV);
        $previousEnvValue = $_ENV['ST_ENABLE_SHOPPING_CART'] ?? null;
        $hasPreviousServerValue = array_key_exists('ST_ENABLE_SHOPPING_CART', $_SERVER);
        $previousServerValue = $_SERVER['ST_ENABLE_SHOPPING_CART'] ?? null;

        putenv('ST_ENABLE_SHOPPING_CART=false');
        $_ENV['ST_ENABLE_SHOPPING_CART'] = 'false';
        $_SERVER['ST_ENABLE_SHOPPING_CART'] = 'false';

        try {
            return parent::createApplication();
        } finally {
            if ($previousProcessValue === false) {
                putenv('ST_ENABLE_SHOPPING_CART');
            } else {
                putenv('ST_ENABLE_SHOPPING_CART='.$previousProcessValue);
            }

            if ($hasPreviousEnvValue) {
                $_ENV['ST_ENABLE_SHOPPING_CART'] = $previousEnvValue;
            } else {
                unset($_ENV['ST_ENABLE_SHOPPING_CART']);
            }

            if ($hasPreviousServerValue) {
                $_SERVER['ST_ENABLE_SHOPPING_CART'] = $previousServerValue;
            } else {
                unset($_SERVER['ST_ENABLE_SHOPPING_CART']);
            }
        }
    }
}
