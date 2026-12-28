<?php

namespace App\Http\Middleware;

use App\Support\CurrentBusiness;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCurrentBusiness
{
    public function __construct(private readonly CurrentBusiness $currentBusiness) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $businessId = $request->session()->get('current_business_id');

        $business = $businessId
            ? $user->businesses()->where('businesses.id', $businessId)->first()
            : null;

        // Si el ID de sesión no pertenece al usuario, se descarta por seguridad.
        if ($businessId && ! $business) {
            $request->session()->forget('current_business_id');
        }

        $business ??= $user->businesses()->first();

        if ($business) {
            $this->currentBusiness->set($business);
            $request->session()->put('current_business_id', $business->id);
        } else {
            $this->currentBusiness->clear();
        }

        // Si la ruta requiere negocio activo y no hay ninguno, ir a onboarding.
        if (! $business && ! $request->routeIs('onboarding.*')) {
            return redirect()->route('onboarding.create');
        }

        return $next($request);
    }
}
