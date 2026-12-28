<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Support\Permissions;
use Illuminate\Database\Seeder;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Permissions::all() as $name => $description) {
            Permission::updateOrCreate(
                ['name' => $name],
                ['description' => $description],
            );
        }
    }
}
