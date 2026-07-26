<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->cookie('locale');

        if (!$locale || !in_array($locale, config('app.supported_locales'), true)) {
            $locale = $request->getPreferredLanguage(config('app.supported_locales'))
                ?? config('app.fallback_locale');
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
