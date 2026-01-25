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

            // Health routes
            Route::namespace($namespace)
                ->group(base_path('routes/health.php'));

            // API routes
            Route::middleware(['api'])
                ->prefix('api')
                ->namespace($namespace)
                ->group(base_path('routes/api.php'));

            // Mobile routes
            Route::middleware(['api', 'logRequest', 'updateAdjustDevices'])
                ->prefix('api')
                ->namespace($namespace)
                ->group(base_path('routes/mobile.php'));

            // Websites routes
            Route::middleware([
                'web',
                'localizationRedirectIfNotEnabled',
                'localeSessionRedirect',
                'localeViewPath',
            ])
                ->namespace($namespace)
                ->group(base_path('routes/web.php'));

            // Auth routes
            Route::middleware([
                'web',
                'localizationRedirectIfNotEnabled',
                'localeSessionRedirect',
                'localeViewPath',
                'setUtmDataToCookie',
            ])
                ->namespace($namespace)
                ->group(base_path('routes/auth.php'));

            // Portal routes (authenticated)
            Route::middleware([
                'web',
                'auth',
                'password.expiry',
                'localizationRedirectIfNotEnabled',
                'localeSessionRedirect',
                'localeViewPath',
            ])
                ->namespace($namespace)
                ->group(base_path('routes/portal.php'));

            // Webhooks routes
            Route::middleware(['web'])
                ->namespace($namespace)
                ->group(base_path('routes/webhooks.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Global middleware (runs on every request)
        $middleware->use([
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
        ]);

        // Web group - prepend encryption and append impersonation
        $middleware->web(prepend: [
            \App\Http\Middleware\EncryptCookies::class,
        ]);
        $middleware->web(append: [
            \App\Http\Middleware\ImpersonationMiddleware::class,
        ]);

        // API group - prepend JSON enforcement
        $middleware->api(prepend: [
            \App\Http\Middleware\EnforceJsonResponse::class,
        ]);

        // Middleware aliases
        $middleware->alias([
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
        ]);

        // Middleware priority
        $middleware->priority([
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\Authenticate::class,
            \Illuminate\Auth\Middleware\Authenticate::class,
            \App\Http\Middleware\LogRequestMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Don't report these exceptions
        $exceptions->dontReport([
            \Symfony\Component\Mime\Exception\RfcComplianceException::class,
        ]);

        // Don't flash these inputs
        $exceptions->dontFlash([
            'current_password',
            'password',
            'password_confirmation',
        ]);

        // Sentry integration
        $exceptions->reportable(function (\Throwable $e) {
            \Sentry\Laravel\Integration::captureUnhandledException($e);
        });

        // Don't report OAuthServerException with code 9 (access denied)
        $exceptions->report(function (\League\OAuth2\Server\Exception\OAuthServerException $e) {
            if ($e->getCode() == 9) {
                return false;
            }
        });

        // Handle ArgumentCountError
        $exceptions->report(function (\ArgumentCountError $e) {
            abort(404);
        });

        // Custom API rendering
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
