<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Resolve and apply the active application locale (German by default).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('app.supported_locales', ['de', 'fr']);
        $default = config('app.locale', 'de');

        $queryLocale = $request->query('lang');
        if (is_string($queryLocale) && in_array($queryLocale, $supported, true)) {
            $request->session()->put('locale', $queryLocale);
            $locale = $queryLocale;
        } else {
            $sessionLocale = $request->session()->get('locale');
            $locale = (is_string($sessionLocale) && in_array($sessionLocale, $supported, true))
                ? $sessionLocale
                : $default;
        }

        App::setLocale($locale);

        return $next($request);
    }
}
