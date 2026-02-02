<?php

use App\Http\Controllers\Api\Mobile\AuthController;
use App\Http\Controllers\Api\Mobile\LookupController;
use App\Http\Controllers\Api\Mobile\AccountController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->group(function (): void {
    Route::prefix('account')->controller(AccountController::class)->group(function (): void {
        Route::get('/balance', 'getBalance');
        Route::get('/kycStatus', 'getKycStatus');
        Route::get('/metatraderAccount/list', 'getMetaTraderAccounts');
        Route::post('/create/demo', 'createDemoAccount');
        Route::post('/create/real', 'createRealAccount');
        Route::post('/changeMtPassword', 'changeMtAccountPassword');
        Route::post('/changeMtLeverage', 'changeMtAccountLeverage');
        Route::post('/changeMtLabel', 'changeMtAccountLabel');
        Route::get('/ingotCardStatus', 'ingotCardStatus');
        Route::get('/transactions', 'getTransactions');
        Route::get('/graph', 'getGraph');
        Route::get('/profileInformation', 'getProfileInformation');
        Route::post('/changeProfileInformation', 'changeProfileInformation');
        Route::post('/changeProfilePassword', 'changeProfilePassword');
        Route::post('/sendPhoneOtp', 'sendPhoneOtp');
        Route::post('/verifyPhoneOtp', 'verifyPhoneOtp');
        Route::post('/sendEmailOtp', 'sendEmailOtp');
        Route::post('/verifyEmailOtp', 'verifyEmailOtp');
    });

    Route::controller(LookupController::class)->group(function (): void {
        Route::get('/mtGroup/lookup', 'mtGroupsLookup');
        Route::get('/accountType/lookup', 'accountTypeLookup');
        Route::get('/tradingPlatform/lookup', 'tradingPlatformsLookup');
        Route::get('/tradingServersList/lookup', 'tradingServersListLookup');
        Route::get('/ingotCard/lookup', 'ingotCardLookup');
        Route::get('/leverage/lookup', 'leverageLookup');
    });
});

Route::controller(LookupController::class)->group(function (): void {
    Route::get('/country/lookup', 'countryLookup');
    Route::get('/nationality/lookup', 'nationalityLookup');
    Route::get('/entity/lookup', 'entityLookup');
    Route::get('/verifyChannel/lookup', 'verifyChannelLookup');
});

Route::controller(AuthController::class)->group(function (): void {
    Route::post('/signup', 'signup');
    Route::post('/resetPassword', 'resetPassword');
    Route::get('/legalDocuments', 'legalDocuments');
});
