<?php

namespace App\Policies;

class CartItemPolicy extends ShopManagementPolicy
{
    /**
     * {@inheritDoc}
     */
    protected function resourceName(): string
    {
        return 'carts';
    }
}
