<?php

namespace App\Policies;

class PostPolicy extends BasePolicy
{
    public function before(): ?bool
    {
        return config('stickler.options.enable_blog_management') ? null : false;
    }
}
