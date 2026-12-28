<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class OnboardingController extends Controller
{
    public function create(Request $request): RedirectResponse|Response
    {
        if ($request->user()->businesses()->exists()) {
            return redirect()->route('dashboard');
        }

        return Inertia::render('Onboarding/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->businesses()->exists()) {
            return redirect()->route('dashboard');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
        ]);

        $business = DB::transaction(function () use ($request, $validated) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $i = 2;

            while (Business::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$i}";
                $i++;
            }

            $business = Business::create([
                'name' => $validated['name'],
                'slug' => $slug,
            ]);

            $ownerRole = $business->roles()->where('is_owner', true)->firstOrFail();

            $request->user()->businesses()->attach($business->id, [
                'role_id' => $ownerRole->id,
            ]);

            return $business;
        });

        $request->session()->put('current_business_id', $business->id);

        return redirect()->route('dashboard');
    }
}
