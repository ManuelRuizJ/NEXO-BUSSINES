<?php

use App\Models\Business;
use App\Models\Permission;
use App\Models\User;
use App\Services\RoleService;
use App\Support\CurrentBusiness;
use App\Support\Permissions;
use Database\Seeders\PermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(PermissionsSeeder::class);
});

it('crea tres roles default al crear un negocio', function () {
    $business = Business::create(['name' => 'Tienda X', 'slug' => 'tienda-x']);

    expect($business->roles)->toHaveCount(3);

    $owner = $business->roles()->where('is_owner', true)->first();
    expect($owner)->not->toBeNull();
    expect($owner->name)->toBe('Dueño');
    expect($owner->permissions()->count())->toBe(count(Permissions::all()));

    $admin = $business->roles()->where('name', 'Administrador')->first();
    expect($admin->permissions()->count())->toBe(count(Permissions::all()) - 1);
    expect($admin->permissions()->where('name', Permissions::BUSINESS_CONFIGURE)->exists())->toBeFalse();

    $cashier = $business->roles()->where('name', 'Cajero')->first();
    expect($cashier->permissions()->count())->toBe(4);
});

it('es idempotente al crear roles default', function () {
    $business = Business::create(['name' => 'Tienda X', 'slug' => 'tienda-x']);

    // Segunda llamada no debe duplicar
    app(RoleService::class)->createDefaultsFor($business);

    expect($business->roles)->toHaveCount(3);
});

it('asigna rol Dueño al creador del negocio en onboarding', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/onboarding', ['name' => 'Abarrotes X'])
        ->assertRedirect(route('dashboard'));

    $business = Business::where('slug', 'abarrotes-x')->firstOrFail();
    $pivot = $user->businesses()->where('business_id', $business->id)->first()->pivot;

    expect($pivot->role_id)->not->toBeNull();

    $role = $business->roles()->find($pivot->role_id);
    expect($role->is_owner)->toBeTrue();
});

it('Gate::before deja pasar al Dueño para cualquier ability', function () {
    $user = User::factory()->create();
    $business = Business::create(['name' => 'Tienda X', 'slug' => 'tienda-x']);
    $owner = $business->roles()->where('is_owner', true)->first();

    $user->businesses()->attach($business->id, ['role_id' => $owner->id]);

    app(CurrentBusiness::class)->set($business);

    $this->actingAs($user);

    expect(Gate::forUser($user)->allows('anything.at.all'))->toBeTrue();
});

it('no deja pasar a un no-Dueño vía before', function () {
    $user = User::factory()->create();
    $business = Business::create(['name' => 'Tienda X', 'slug' => 'tienda-x']);
    $cashier = $business->roles()->where('name', 'Cajero')->first();

    $user->businesses()->attach($business->id, ['role_id' => $cashier->id]);

    app(CurrentBusiness::class)->set($business);

    $this->actingAs($user);

    // No hay policy definida para 'anything' → false
    expect(Gate::forUser($user)->allows('anything.at.all'))->toBeFalse();
});

it('el catálogo de permisos es idempotente al re-seedear', function () {
    $countBefore = Permission::count();
    $this->seed(PermissionsSeeder::class);
    expect(Permission::count())->toBe($countBefore);
});
