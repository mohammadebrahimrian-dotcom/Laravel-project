<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocaleController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'string', Rule::in(SetLocale::SUPPORTED_LOCALES)],
        ], [
            'locale.in' => __('ui.invalid_language'),
        ]);

        $request->session()->put('locale', $validated['locale']);

        $referer = $request->headers->get('referer');
        $refererHost = is_string($referer) ? parse_url($referer, PHP_URL_HOST) : null;
        $refererPath = is_string($referer) ? parse_url($referer, PHP_URL_PATH) : null;

        if (! is_string($refererPath)
            || $refererPath === ''
            || str_starts_with($refererPath, '//')
            || str_contains($refererPath, '\\')
            || ($refererHost !== null && strcasecmp($refererHost, $request->getHost()) !== 0)) {
            return redirect('/');
        }

        $query = is_string($referer) ? parse_url($referer, PHP_URL_QUERY) : null;

        return redirect()->to($refererPath.($query ? '?'.$query : ''));
    }
}
