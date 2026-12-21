<?php

namespace App\Policies;

class ProductVariantOptionPolicy extends ShopManagementPolicy
{
    /**
     * {@inheritDoc}
     */
    protected function resourceName(): string
    {
        return 'products';
    }
}
