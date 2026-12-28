<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SwitchBusinessController extends Controller
{
    public function __invoke(Request $request, Business $business): RedirectResponse
    {
        abort_unless($request->user()->belongsToBusiness($business), 403);

        $request->session()->put('current_business_id', $business->id);

        return redirect()->route('dashboard');
    }
}
