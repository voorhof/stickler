<?php

namespace App\Policies;

class PagePolicy extends BasePolicy
{
    public function before(): ?bool
    {
        return config('stickler.options.enable_page_management') ? null : false;
    }
}
