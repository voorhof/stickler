<?php

namespace App\Policies;

class ProductVariantOptionTypePolicy extends ShopManagementPolicy
{
    /**
     * {@inheritDoc}
     */
    protected function resourceName(): string
    {
        return 'products';
    }
}
