<?php

namespace App\Observers;

use App\Models\Policy;

class PolicyObserver
{
    public function created(Policy $policy)
    {

    }

    public function updated(Policy $policy): void
    {
        if ($policy->wasChanged('version')) {

        }
    }
}
