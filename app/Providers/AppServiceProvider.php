<?php

namespace App\Providers;

use App\Helpers\MembershipTypes;
use App\Helpers\SystemSettings;
use App\Helpers\Translations;
use App\Models\Organization;
use App\Models\PublicationsLink;
use App\Models\WebsiteItem;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Js;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(SystemSettings::class);
        $this->app->scoped(MembershipTypes::class);
        $this->app->scoped(Translations::class);
    }

    public function boot(): void
    {
        foreach (['staff-accounts' => false, 'member-accounts' => true] as $driver => $memberAccounts) {
            Auth::provider($driver, function (Application $app, array $config) use ($memberAccounts): EloquentUserProvider {
                return (new EloquentUserProvider($app['hash'], $config['model']))->withQuery(function (Builder $query) use ($memberAccounts): void {
                    if ($memberAccounts) {
                        $query->whereHas('member');
                    } else {
                        $query->whereDoesntHave('member');
                    }
                });
            });
        }

        Paginator::defaultView('partials.pagination');
        View::composer('*', function (BladeView $view): void {
            $settings = system_settings();
            $settings['locale'] = app()->getLocale();
            $view->with([
                'systemSettings' => $settings,
                'systemBranding' => system_branding(),
                'systemSettingsJson' => Js::from($settings),
            ]);
        });

        View::composer('partials.sko.footer', function (BladeView $view): void {
            $items = WebsiteItem::where('is_active', true)->whereIn('type', ['footer', 'footer-link', 'social-link'])->orderBy('sort_order')->orderBy('id')->get()->groupBy('type');
            $view->with([
                'footerProfile' => $items->get('footer', collect())->first(),
                'footerLinks' => $items->get('footer-link', collect())->groupBy('settings.group'),
                'footerSocials' => $items->get('social-link', collect()),
            ]);
        });
        View::composer('partials.sko.*', function ($view) {
            $view->with(
                'navOrganizations',
                Organization::where('status', 'active')
                    ->where('show_on_website', 1)
                    ->orderBy('id')
                    ->get(['id', 'name_bn', 'name_en', 'acronym', 'code'])
            );
        });

        View::composer('partials.sko.*', function ($view) {
            $view->with([
                'navOrganizations' => Organization::where('status', 'active')
                    ->where('show_on_website', 1)
                    ->orderBy('id')
                    ->get(['id', 'name_bn', 'name_en', 'acronym', 'code', 'slug']),

                'pratyusherAloLink' => PublicationsLink::orderBy('id')->value('link'),
            ]);
        });
        RateLimiter::for('login', function (Request $request): Limit {
            $login = $request->input('login');
            $identifier = is_string($login) ? Str::lower(trim($login)) : '';

            return Limit::perMinute(5)->by(hash('sha256', $identifier.'|'.$request->ip()));
        });
    }
}
