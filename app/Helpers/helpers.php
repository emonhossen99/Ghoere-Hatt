<?php

use Illuminate\Support\Facades\View;

if (!function_exists('gh_active_lang')) {
    function gh_active_lang()
    {
        return View::shared('activeLanguage');
    }
}

if (!function_exists('gh_is_rtl')) {
    function gh_is_rtl(): bool
    {
        $lang = gh_active_lang();
        return ($lang->direction ?? 'ltr') === 'rtl';
    }
}

if (!function_exists('gh_active_currency')) {
    function gh_active_currency()
    {
        return View::shared('activeCurrency');
    }
}

if (!function_exists('gh_currency_symbol')) {
    function gh_currency_symbol(): string
    {
        return (string) (gh_active_currency()->symbol ?? '৳');
    }
}

if (!function_exists('gh_currency_code')) {
    function gh_currency_code(): string
    {
        return (string) (gh_active_currency()->code ?? 'BDT');
    }
}

if (!function_exists('gh_convert')) {
    function gh_convert($amount): float
    {
        $num = (float) str_replace([',', ' '], '', (string) $amount);
        $rate = (float) (gh_active_currency()->exchange_rate ?? 1.0);
        if ($rate <= 0) {
            $rate = 1.0;
        }
        $decimals = (int) (gh_active_currency()->decimals ?? 0);
        return round($num * $rate, $decimals);
    }
}

if (!function_exists('gh_price')) {
    function gh_price($amount, bool $convert = true): string
    {
        $currency = $convert ? gh_active_currency() : (View::shared('defaultCurrency') ?: gh_active_currency());
        $decimals = (int) ($currency->decimals ?? 0);
        $symbol = (string) ($currency->symbol ?? '$');
        $position = (string) ($currency->position ?? 'left');

        $value = $convert ? gh_convert($amount) : round((float) str_replace([',', ' '], '', (string) $amount), $decimals);
        $formatted = number_format($value, $decimals);

        return $position === 'right' ? ($formatted . ' ' . $symbol) : ($symbol . $formatted);
    }
}

if (!function_exists('gh_t')) {
    function gh_t(string $key, array $replace = []): string
    {
        $lang = gh_active_lang();
        $overrides = is_array($lang?->translations) ? $lang->translations : [];

        if (isset($overrides[$key]) && $overrides[$key] !== '') {
            $line = (string) $overrides[$key];
            foreach ($replace as $rKey => $rVal) {
                $line = str_replace([':' . $rKey, ':' . ucfirst($rKey), ':' . strtoupper($rKey)], [$rVal, ucfirst((string) $rVal), strtoupper((string) $rVal)], $line);
            }
            return $line;
        }

        return __($key, $replace);
    }
}
