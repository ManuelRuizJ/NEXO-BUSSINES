<?php

namespace App\Observers;

use App\Models\Business;
use App\Services\RoleService;

class BusinessObserver
{
    public function created(Business $business): void
    {
        app(RoleService::class)->createDefaultsFor($business);
    }
}
