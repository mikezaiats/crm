<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * @var string
     */
    public const HOME = 'dashboard';

    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->mapHealthRoutes();

        $this->mapApiRoutes();

        $this->mapMobileRoutes();

        $this->mapWebsitesRoutes();

        $this->mapAuthRoutes();

        $this->mapPortalRoutes();

        $this->mapWebhooksRoutes();
    }

    protected function mapHealthRoutes()
    {
        Route::namespace($this->namespace)
            ->group(base_path('routes/health.php'));
    }

    protected function mapApiRoutes()
    {
        Route::middleware(['api'])
            ->prefix('api')
            ->namespace($this->namespace)
            ->group(base_path('routes/api.php'));
    }

    protected function mapMobileRoutes()
    {
        Route::middleware(['api', 'logRequest' , 'updateAdjustDevices'])
            ->prefix('api')
            ->namespace($this->namespace)
            ->group(base_path('routes/mobile.php'));
    }

    protected function mapWebsitesRoutes()
    {
        Route::middleware([
            'web',
            'localizationRedirectIfNotEnabled',
            'localeSessionRedirect',
            'localeViewPath'
        ])
            ->namespace($this->namespace)
            ->group(base_path('routes/web.php'));
    }

    protected function mapAuthRoutes()
    {
        Route::middleware([
            'web',
            'localizationRedirectIfNotEnabled',
            'localeSessionRedirect',
            'localeViewPath' ,
            'setUtmDataToCookie'
        ])
            ->namespace($this->namespace)
            ->group(base_path('routes/auth.php'));
    }

    protected function mapPortalRoutes()
    {
        Route::middleware([
            'web',
            'auth',
            'password.expiry',
            'localizationRedirectIfNotEnabled',
            'localeSessionRedirect',
            'localeViewPath'
        ])
            ->namespace($this->namespace)
            ->group(base_path('routes/portal.php'));
    }

    protected function mapWebhooksRoutes()
    {
        Route::middleware(['web'])
            ->namespace($this->namespace)
            ->group(base_path('routes/webhooks.php'));
    }

    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            if (in_array(server_ip_address(), config('app.whitelist_api_ips'))) {
                return Limit::none()->by(server_ip_address());
            }

            if (in_array(remote_ip_address(), config('app.whitelist_api_ips'))) {
                return Limit::none()->by(remote_ip_address());
            }

            if (in_array(ip_address(), config('app.whitelist_api_ips'))) {
                return Limit::none()->by(ip_address());
            }

            return Limit::perMinute(120)->by($request->user()?->id ?: ip_address());
        });
    }
}
