<?php

namespace App\Http\Middleware;

use App\Helpers\SystemSettings;
use App\Helpers\Translations;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplySystemSettings
{
    public function handle(Request $request, Closure $next): Response
    {
        app(SystemSettings::class)->forget();

        app(Translations::class)->forget();
        $locale = $request->session()->get('locale', system_setting('locale', 'bn'));
        app()->setLocale(in_array($locale, ['bn', 'en'], true) ? $locale : 'bn');
        config(['app.name' => system_setting('system_name')]);

        if ($request->routeIs('home') && ! system_feature_enabled('public_website')) {
            abort(404);
        }

        return $next($request);
    }
}
