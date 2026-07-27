<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function update(Request $request, string $locale): RedirectResponse
    {
        return redirect($request->headers->get('referer', route('public.home')))
            ->cookie('locale', $locale, 60 * 24 * 365);
    }
}
