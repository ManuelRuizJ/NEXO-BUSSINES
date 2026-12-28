<?php

namespace App\Services;

use App\Models\Business;
use App\Models\Permission;
use App\Models\Role;
use App\Support\Permissions;

class RoleService
{
    /**
     * Crea los tres roles default para un negocio. Idempotente.
     *
     * @return array{owner: Role, admin: Role, cashier: Role}
     */
    public function createDefaultsFor(Business $business): array
    {
        if ($business->roles()->exists()) {
            return [
                'owner' => $business->roles()->where('is_owner', true)->firstOrFail(),
                'admin' => $business->roles()->where('name', 'Administrador')->firstOrFail(),
                'cashier' => $business->roles()->where('name', 'Cajero')->firstOrFail(),
            ];
        }

        $owner = Role::create([
            'business_id' => $business->id,
            'name' => 'Dueño',
            'is_owner' => true,
        ]);
        $owner->permissions()->sync(Permission::pluck('id'));

        $admin = Role::create([
            'business_id' => $business->id,
            'name' => 'Administrador',
            'is_owner' => false,
        ]);
        $admin->permissions()->sync(
            Permission::where('name', '!=', Permissions::BUSINESS_CONFIGURE)->pluck('id')
        );

        $cashier = Role::create([
            'business_id' => $business->id,
            'name' => 'Cajero',
            'is_owner' => false,
        ]);
        $cashier->permissions()->sync(
            Permission::whereIn('name', [
                Permissions::PRODUCTS_VIEW,
                Permissions::SALES_VIEW,
                Permissions::SALES_CREATE,
                Permissions::INVENTORY_VIEW,
            ])->pluck('id')
        );

        return ['owner' => $owner, 'admin' => $admin, 'cashier' => $cashier];
    }
}
