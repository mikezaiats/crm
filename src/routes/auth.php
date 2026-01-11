<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'template' => 'site',
    'prefix' => LaravelLocalization::setLocale()], function () {
        Auth::routes();

        Route::group(['namespace' => 'Auth'], function () {
            Route::get('/accounts/open-account/{app_type?}/{token?}', 'RegisterController@showRegistrationForm')->name('open-account')->middleware('auth.accountDomainRoute');
            Route::get('/accounts/{app_type?}/{token?}', 'RegisterController@showRegistrationForm')->name('open-account-url')->middleware('auth.accountDomainRoute');
            Route::get('/accounts/confirm/{token?}', 'RegisterController@confirmEmail')->name('registration.confirm-email');
            Route::post('/accounts/store', 'RegisterController@store')->name('registration.store');
            Route::get('/social-auth/{provider?}', 'SocialAuthController@redirectToProvider')->name('social-auth');
            Route::get('/social-callback/{provider?}', 'SocialAuthController@handleProviderCallback')->name('social-callback');
            Route::get('/reactivate/{token}', 'LoginController@reactivate')->name('reactivate');
            Route::get('/verify-register', 'RegisterController@showCodeForm')->name('otp-verify-register');
        });
    });
