<?php

namespace App\Policies;

class OrderItemPolicy extends ShopManagementPolicy
{
    /**
     * {@inheritDoc}
     */
    protected function resourceName(): string
    {
        return 'orders';
    }
}
