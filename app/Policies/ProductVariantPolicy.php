<?php

namespace App\Policies;

class ProductVariantPolicy extends ShopManagementPolicy
{
    /**
     * {@inheritDoc}
     */
    protected function resourceName(): string
    {
        return 'products';
    }
}
