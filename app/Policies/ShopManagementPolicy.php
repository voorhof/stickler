<?php

namespace App\Policies;

abstract class ShopManagementPolicy extends BasePolicy
{
    public function before(): ?bool
    {
        return config('stickler.options.enable_shop_management') ? null : false;
    }
}
