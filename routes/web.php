<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\Auth\ChangePasswordController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

$current_locale = LaravelLocalization::setLocale();

Route::group(['namespace' => 'Site', 'template' => 'site'], function () use ($current_locale) {
    Route::group([
        'prefix' => $current_locale,
    ], function () {
        Route::get('/', 'HomeController@index')->name('home');
        Route::get('/web-trader/{platform?}/{type?}/{order?}', 'HomeController@webTrader')->name('site-web-trader');
    });

    Route::group([
        'prefix' => LaravelLocalization::setLocale() . '/online-kpis',
    ], function () {
        Route::get('/sales', 'DashboardKPIController@index')->name('kpis');
    });
});

Route::get('/track/{action}/{param}', 'TrackEmailController@track')->name('track');
Route::withoutMiddleware(['localeSessionRedirect', 'localizationRedirectIfNotEnabled', 'localeViewPath'])->group(function () {
    Route::get('/media-assets', 'MediaAssetsController@publicAssets')->name('media-assets.show');
    Route::get('/media-resources', 'MediaAssetsController@privateAssets')->name('media-resources.show');

    Route::group([
        'prefix' => 'portfolio',
    ], function () {
        Route::get('/{slug}', 'PublicController@portfolio')->name('portfolio.index');
        Route::get('/{portfolio}/vcard', 'PublicController@vcard')->name('portfolio.vcard');
    });

    Route::get('/sharepoint-redirect', 'PublicController@sharepointRedirect')->name('sharepoint-redirect');
});

Route::group([
    'prefix' => $current_locale
], function () {
    Route::get('/verify-login/{method?}', [TwoFactorController::class, 'showOtpForm'])->name('otp-verify-login');
    Route::get('/switch-verify-method/{method?}', [TwoFactorController::class, 'switchVerifyMethod'])->name('switch-verify-method');
    Route::post('/verify-login', [TwoFactorController::class, 'verifyOtp'])->name('submit.verify-otp');
    Route::get('/resend-otp/{method}', [TwoFactorController::class, 'resendOtp'])->name('resend-otp');
    Route::get('/ingot-storage/{token}', 'DynamicEmailTrackerController@trackOpen');
    Route::middleware(['auth'])->group(function () {
        Route::get('/password/change', [ChangePasswordController::class, 'changePasswordForm'])->name('password.change');
    });

    // Livewire update route inside locale prefix group
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle);
    });
});

if (is_local_env()) {
    Route::group([
        'namespace' => 'Development',
        'prefix' => $current_locale . '/dev',
    ], function () {
        Route::get('/test', 'DevelopmentController@test')->name('test');
        Route::post('/test-store', 'DevelopmentController@testStore')->name('test-store');
        Route::get('/sheet', 'DevelopmentController@generateTranslationCSV')->name('generateTranslationCSV');
    });
}
