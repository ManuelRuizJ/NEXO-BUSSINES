<?php

namespace App\Support;

use App\Models\Business;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CurrentBusiness
{
    private ?Business $business = null;

    private ?Role $role = null;

    private bool $roleLoaded = false;

    public function set(Business $business): void
    {
        $this->business = $business;
        $this->role = null;
        $this->roleLoaded = false;
    }

    public function get(): ?Business
    {
        return $this->business;
    }

    public function id(): ?int
    {
        return $this->business?->id;
    }

    public function check(): bool
    {
        return $this->business !== null;
    }

    public function clear(): void
    {
        $this->business = null;
        $this->role = null;
        $this->roleLoaded = false;
    }

    public function role(): ?Role
    {
        if ($this->roleLoaded) {
            return $this->role;
        }
        $this->roleLoaded = true;

        if (! $this->business || ! Auth::check()) {
            return null;
        }

        $roleId = DB::table('business_user')
            ->where('user_id', Auth::id())
            ->where('business_id', $this->business->id)
            ->value('role_id');

        $this->role = $roleId ? Role::find($roleId) : null;

        return $this->role;
    }

    public function isOwner(): bool
    {
        return $this->role()?->is_owner === true;
    }
}
