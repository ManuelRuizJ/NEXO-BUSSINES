<?php

namespace App\Http\Middleware;

use App\Models\Business;
use App\Support\CurrentBusiness;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
            'currentBusiness' => fn () => $this->currentBusiness(),
            'businesses' => fn () => $this->businesses($request),
        ];
    }

    private function currentBusiness(): ?array
    {
        $business = app(CurrentBusiness::class)->get();

        if (! $business) {
            return null;
        }

        return [
            'id' => $business->id,
            'name' => $business->name,
            'slug' => $business->slug,
            'tracks_inventory' => $business->tracks_inventory,
        ];
    }

    private function businesses(Request $request): array
    {
        $user = $request->user();

        if (! $user) {
            return [];
        }

        return $user->businesses()
            ->orderBy('businesses.name')
            ->get()
            ->map(fn (Business $business) => [
                'id' => $business->id,
                'name' => $business->name,
                'slug' => $business->slug,
            ])
            ->all();
    }
}
