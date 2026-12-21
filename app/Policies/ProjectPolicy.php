<?php

namespace App\Policies;

class ProjectPolicy extends BasePolicy
{
    public function before(): ?bool
    {
        return config('stickler.options.enable_project_management') ? null : false;
    }
}
