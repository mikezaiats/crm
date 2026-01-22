<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        \Illuminate\Http\Middleware\HandleCors::class,
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \App\Http\Middleware\ClientOriginalIpMiddleware::class,
        \App\Http\Middleware\SetAppTimezoneMiddleware::class,
        \App\Http\Middleware\MobileAppParamsMiddleware::class,
        \App\Http\Middleware\GlobalConfigMiddleware::class,
        \App\Http\Middleware\IngotbrokersMiddleware::class,
        \App\Http\Middleware\StripEmptyParams::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\ImpersonationMiddleware::class,
            // 'throttle:web',
        ],

        'api' => [
            \App\Http\Middleware\EnforceJsonResponse::class,
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /*
    * The priority-sorted list of middleware.
    *
    * This forces non-global middleware to always be in the given order.
    *
    * @var array
    */
    protected $middlewarePriority = [
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\Authenticate::class,
        \Illuminate\Auth\Middleware\Authenticate::class,
        \App\Http\Middleware\LogRequestMiddleware::class,
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $middlewareAliases = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.accountDomainRoute' => \App\Http\Middleware\AuthAccountDomainRoute::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'password.expiry' => \App\Http\Middleware\CheckPasswordExpiryMiddleware::class,
        'precognitive' => \Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests::class,
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        // custom routeMiddleware
        'localize' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
        'Ingotbrokers' => \App\Http\Middleware\IngotbrokersMiddleware::class,
        'localizationRedirect' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
        'localeSessionRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
        'localeCookieRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
        'localeViewPath' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
        'setUtmDataToCookie' => \App\Http\Middleware\SetUtmDataToCookieMiddleware::class,
        'auth.apikey' => \App\Http\Middleware\AuthorizeApiKey::class,
        'verifyDocumentsUpload' => \App\Http\Middleware\VerifyDocumentsUploadMiddleware::class,
        'logRequest' => \App\Http\Middleware\LogRequestMiddleware::class,
        'updateAdjustDevices' => \App\Http\Middleware\UpdateUserMobileDevicesMiddleware::class,
        'localizationRedirectIfNotEnabled' => \App\Http\Middleware\LocalizationRedirectIfNotEnabled::class,
    ];
}
