<?php

use App\Models\Business;
use App\Models\Concerns\BelongsToBusiness;
use App\Models\User;
use App\Support\CurrentBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

class TenantTestItem extends Model
{
    use BelongsToBusiness;

    protected $table = 'tenant_test_items';

    protected $guarded = [];
}

beforeEach(function () {
    Schema::create('tenant_test_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('business_id')->constrained()->cascadeOnDelete();
        $table->string('name');
        $table->timestamps();
    });
});

afterEach(function () {
    Schema::dropIfExists('tenant_test_items');
    app(CurrentBusiness::class)->clear();
});

it('crea un negocio con valores por defecto', function () {
    $business = Business::create([
        'name' => 'Abarrotes La Estrella',
        'slug' => 'abarrotes-la-estrella',
    ]);

    expect($business->tracks_inventory)->toBeTrue();
    expect($business->cancellations_enabled)->toBeTrue();
    expect($business->cashier_can_cancel_same_day)->toBeFalse();
    expect($business->iva_rate)->toBe('0.1600');
});

it('permite que un usuario pertenezca a varios negocios', function () {
    $user = User::factory()->create();
    $b1 = Business::create(['name' => 'Negocio A', 'slug' => 'negocio-a']);
    $b2 = Business::create(['name' => 'Negocio B', 'slug' => 'negocio-b']);

    $user->businesses()->attach([$b1->id, $b2->id]);

    expect($user->businesses)->toHaveCount(2);
    expect($user->belongsToBusiness($b1))->toBeTrue();
});

it('no permite asignar is_superadmin por asignación masiva', function () {
    $user = User::create([
        'name' => 'Test',
        'email' => 'test@example.com',
        'password' => 'password',
        'is_superadmin' => true,
    ]);

    expect($user->fresh()->is_superadmin)->toBeFalse();
});

it('filtra modelos por el negocio activo', function () {
    $b1 = Business::create(['name' => 'Negocio A', 'slug' => 'negocio-a']);
    $b2 = Business::create(['name' => 'Negocio B', 'slug' => 'negocio-b']);

    TenantTestItem::create(['business_id' => $b1->id, 'name' => 'Item A']);
    TenantTestItem::create(['business_id' => $b2->id, 'name' => 'Item B']);

    app(CurrentBusiness::class)->set($b1);

    $items = TenantTestItem::all();

    expect($items)->toHaveCount(1);
    expect($items->first()->name)->toBe('Item A');
});

it('falla cerrado si no hay negocio activo en el contexto', function () {
    $b1 = Business::create(['name' => 'Negocio A', 'slug' => 'negocio-a']);
    TenantTestItem::create(['business_id' => $b1->id, 'name' => 'Item A']);

    expect(fn () => TenantTestItem::all())
        ->toThrow(RuntimeException::class, 'No hay un negocio activo');
});
