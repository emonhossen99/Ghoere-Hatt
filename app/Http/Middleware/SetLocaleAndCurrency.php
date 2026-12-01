<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;

class SetLocaleAndCurrency
{
    public function handle(Request $request, Closure $next)
    {
        $languages = collect(View::shared('activeLanguages', []));
        $currencies = collect(View::shared('activeCurrencies', []));

        // Resolve Language (Session override if valid & active, else Admin default)
        $sessionLocale = Session::get('locale');
        $activeLanguage = $sessionLocale
            ? $languages->firstWhere('code', $sessionLocale)
            : null;
        if (!$activeLanguage) {
            $activeLanguage = $languages->firstWhere('is_default', true) ?? $languages->first();
        }
        $localeCode = $activeLanguage->code ?? 'en';
        App::setLocale($localeCode);

        // Resolve Currency (Session override if valid & active, else Admin default)
        $sessionCurrency = Session::get('currency');
        $activeCurrency = $sessionCurrency
            ? $currencies->firstWhere('code', $sessionCurrency)
            : null;
        if (!$activeCurrency) {
            $activeCurrency = $currencies->firstWhere('is_default', true) ?? $currencies->first();
        }
        $defaultCurrency = $currencies->firstWhere('is_default', true) ?? $activeCurrency;

        View::share('activeLanguage', $activeLanguage);
        View::share('activeCurrency', $activeCurrency);
        View::share('defaultCurrency', $defaultCurrency);

        return $next($request);
    }
}
