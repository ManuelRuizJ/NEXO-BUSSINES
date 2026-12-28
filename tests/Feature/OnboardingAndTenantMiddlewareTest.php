<?php

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirige a login si un invitado entra al dashboard', function () {
    $this->get('/dashboard')->assertRedirect(route('login'));
});

it('redirige a onboarding si el usuario autenticado no tiene negocio', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertRedirect(route('onboarding.create'));
});

it('permite crear el primer negocio mediante onboarding', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/onboarding', [
        'name' => 'Abarrotes La Estrella',
    ]);

    $response->assertRedirect(route('dashboard'));

    $business = Business::where('slug', 'abarrotes-la-estrella')->firstOrFail();

    expect($user->businesses()->where('businesses.id', $business->id)->exists())->toBeTrue();
    expect(session('current_business_id'))->toBe($business->id);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertSee('Dashboard de: Abarrotes La Estrella');
});

it('genera slug único si ya existe un negocio con el mismo nombre', function () {
    $otro = User::factory()->create();
    $b1 = Business::create(['name' => 'Abarrotes La Estrella', 'slug' => 'abarrotes-la-estrella']);
    $otro->businesses()->attach($b1->id);

    $user = User::factory()->create();

    $this->actingAs($user)->post('/onboarding', [
        'name' => 'Abarrotes La Estrella',
    ])->assertRedirect(route('dashboard'));

    expect(Business::where('slug', 'abarrotes-la-estrella-2')->exists())->toBeTrue();
});

it('descarta un business_id manipulado en sesión que no pertenece al usuario', function () {
    $user = User::factory()->create();
    $b1 = Business::create(['name' => 'Negocio A', 'slug' => 'negocio-a']);
    $user->businesses()->attach($b1->id);

    $otro = User::factory()->create();
    $b2 = Business::create(['name' => 'Negocio B', 'slug' => 'negocio-b']);
    $otro->businesses()->attach($b2->id);

    $response = $this->actingAs($user)
        ->withSession(['current_business_id' => $b2->id])
        ->get('/dashboard');

    $response->assertSee('Dashboard de: Negocio A');
    $response->assertDontSee('Negocio B');
    expect(session('current_business_id'))->toBe($b1->id);
});

it('permite cambiar entre negocios propios pero rechaza negocios ajenos', function () {
    $user = User::factory()->create();
    $b1 = Business::create(['name' => 'Negocio A', 'slug' => 'negocio-a']);
    $b2 = Business::create(['name' => 'Negocio B', 'slug' => 'negocio-b']);
    $user->businesses()->attach([$b1->id, $b2->id]);

    $otro = User::factory()->create();
    $ajeno = Business::create(['name' => 'Negocio C', 'slug' => 'negocio-c']);
    $otro->businesses()->attach($ajeno->id);

    $this->actingAs($user)
        ->post("/businesses/{$b2->id}/switch")
        ->assertRedirect(route('dashboard'));

    expect(session('current_business_id'))->toBe($b2->id);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertSee('Dashboard de: Negocio B');

    $this->actingAs($user)
        ->post("/businesses/{$ajeno->id}/switch")
        ->assertForbidden();
});

it('redirige a dashboard si un usuario con negocio visita onboarding', function () {
    $user = User::factory()->create();
    $b1 = Business::create(['name' => 'Negocio A', 'slug' => 'negocio-a']);
    $user->businesses()->attach($b1->id);

    $this->actingAs($user)
        ->get('/onboarding')
        ->assertRedirect(route('dashboard'));
});
