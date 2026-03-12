<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: base_path('routes/console.php'),
        health: '/up',
        then: function () {
            $namespace = 'App\\Http\\Controllers';

            Route::namespace($namespace)
                ->withoutMiddleware([
                    \Illuminate\Cookie\Middleware\EncryptCookies::class,
                    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
                    \App\Http\Middleware\SetTenantSessionCookie::class,
                    \Illuminate\Session\Middleware\StartSession::class,
                    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
                    \App\Http\Middleware\ClientOriginalIpMiddleware::class,
                    \App\Http\Middleware\SetAppTimezoneMiddleware::class,
                    \App\Http\Middleware\MobileAppParamsMiddleware::class,
                    \App\Http\Middleware\GlobalConfigMiddleware::class,
                    \App\Http\Middleware\IngotbrokersMiddleware::class,
                    \App\Http\Middleware\StripEmptyParams::class,
                ])
                ->group(base_path('routes/health.php'));

            Route::middleware(['api'])
                ->prefix('api')
                ->namespace($namespace)
                ->group(base_path('routes/api.php'));

            Route::middleware(['api', 'logRequest', 'updateAdjustDevices'])
                ->prefix('api')
                ->namespace($namespace)
                ->group(base_path('routes/mobile.php'));

            Route::middleware(['web', 'localizationRedirectIfNotEnabled', 'localeSessionRedirect', 'localeViewPath'])
                ->namespace($namespace)
                ->group(base_path('routes/web.php'));

            Route::middleware(['web', 'localizationRedirectIfNotEnabled', 'localeSessionRedirect', 'localeViewPath', 'setUtmDataToCookie'])
                ->namespace($namespace)
                ->group(base_path('routes/auth.php'));

            Route::middleware(['web', 'auth', 'password.expiry', 'localizationRedirectIfNotEnabled', 'localeSessionRedirect', 'localeViewPath'])
                ->namespace($namespace)
                ->group(base_path('routes/portal.php'));

            Route::middleware(['web'])
                ->namespace($namespace)
                ->group(base_path('routes/webhooks.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Prepend session middleware to global stack so auth() works in controller constructors
        $middleware->prepend([
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \App\Http\Middleware\SetTenantSessionCookie::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        ]);

        // Append custom global middleware
        $middleware->append([
            \App\Http\Middleware\ClientOriginalIpMiddleware::class,
            \App\Http\Middleware\SetAppTimezoneMiddleware::class,
            \App\Http\Middleware\MobileAppParamsMiddleware::class,
            \App\Http\Middleware\GlobalConfigMiddleware::class,
            \App\Http\Middleware\IngotbrokersMiddleware::class,
            \App\Http\Middleware\StripEmptyParams::class,
        ]);

        // Remove middleware from web group (already in global)
        $middleware->web(remove: [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        ]);

        // Web middleware group - add remaining middleware
        $middleware->web(append: [
            \App\Http\Middleware\ImpersonationMiddleware::class,
        ]);

        // CSRF token exceptions
        $middleware->validateCsrfTokens(except: [
            'webhooks/*',
            'confirmation/*',
            '*/portal/deposit-fund/callback/*',
            '*/portal/deposit-fund/canceled/*',
            '*/portal/deposit-fund/completed/*',
            '*/telescope/*',
        ]);

        // API group
        $middleware->api(prepend: [
            \App\Http\Middleware\EnforceJsonResponse::class,
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        $middleware->priority([
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\Authenticate::class,
            \Illuminate\Auth\Middleware\Authenticate::class,
            \App\Http\Middleware\LogRequestMiddleware::class,
        ]);

        // Middleware aliases
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class,
            'auth.accountDomainRoute' => \App\Http\Middleware\AuthAccountDomainRoute::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'password.expiry' => \App\Http\Middleware\CheckPasswordExpiryMiddleware::class,
            'Ingotbrokers' => \App\Http\Middleware\IngotbrokersMiddleware::class,
            'localize' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
            'localizationRedirect' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
            'localeSessionRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
            'localeCookieRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
            'localeViewPath' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
            'localizationRedirectIfNotEnabled' => \App\Http\Middleware\LocalizationRedirectIfNotEnabled::class,
            'setUtmDataToCookie' => \App\Http\Middleware\SetUtmDataToCookieMiddleware::class,
            'auth.apikey' => \App\Http\Middleware\AuthorizeApiKey::class,
            'verifyDocumentsUpload' => \App\Http\Middleware\VerifyDocumentsUploadMiddleware::class,
            'logRequest' => \App\Http\Middleware\LogRequestMiddleware::class,
            'updateAdjustDevices' => \App\Http\Middleware\UpdateUserMobileDevicesMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->dontReport([
            \Symfony\Component\Mime\Exception\RfcComplianceException::class,
        ]);

        $exceptions->dontFlash([
            'current_password',
            'password',
            'password_confirmation',
        ]);

        $exceptions->reportable(function (\Throwable $e) {
            \Sentry\Laravel\Integration::captureUnhandledException($e);
        });

        $exceptions->report(function (\League\OAuth2\Server\Exception\OAuthServerException $e) {
            if ($e->getCode() == 9) {
                return false;
            }
        });

        $exceptions->render(function (\Throwable $e, Request $request) {
            if (!$request->wantsJson() || $request->is('livewire/*')) {
                return;
            }

            return match (true) {
                $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException,
                $e instanceof \Symfony\Component\Routing\Exception\RouteNotFoundException => sendApiError(
                    code: \Illuminate\Http\Response::HTTP_NOT_FOUND
                ),
                $e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException,
                $e instanceof \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException => sendApiError(
                    message: 'Not Found',
                    code: \Illuminate\Http\Response::HTTP_NOT_FOUND
                ),
                $e instanceof \Illuminate\Auth\AuthenticationException => sendApiError(
                    code: \Illuminate\Http\Response::HTTP_FORBIDDEN
                ),
                $e instanceof \Laravel\Passport\Exceptions\AuthenticationException => sendApiError(
                    message: 'Invalid client credentials',
                    code: \Illuminate\Http\Response::HTTP_FORBIDDEN
                ),
                $e instanceof \Illuminate\Auth\Access\AuthorizationException => sendApiError(
                    code: \Illuminate\Http\Response::HTTP_UNAUTHORIZED
                ),
                $e instanceof \Illuminate\Validation\ValidationException => sendApiError(
                    data: $e->errors(),
                    message: 'Validation failed.',
                    code: \Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY
                ),
                $e instanceof \Illuminate\Http\Exceptions\ThrottleRequestsException => sendApiError(
                    message: __('auth.throttle', ['seconds' => 60]),
                    code: \Illuminate\Http\Response::HTTP_TOO_MANY_REQUESTS
                ),
                $e instanceof \Illuminate\Http\Client\RequestException => sendApiError(
                    message: $e->getMessage(),
                    code: $e->getCode()
                ),
                default => sendApiError(
                    message: $e->getMessage() . ' |' . $e->getFile() . ':' . $e->getLine(),
                    code: \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR
                )
            };
        });
    })
    ->create();
