<?php

use App\Http\Controllers\PaymentConfirmationController;
use App\Http\Controllers\Webhook\AdjustAttributionController;
use App\Http\Controllers\Webhook\CliQGate2PayController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'confirmation'], function () {
    Route::post('/help2pay', 'PaymentConfirmationController@help2pay')->name('help2pay-front');
    Route::post('/cellulant-success', 'PaymentConfirmationController@cellulant')->name('cellulant-status-check');
    Route::match(['get', 'post'], '/meps-status', 'PaymentConfirmationController@meps')->name('meps-status-check');
    Route::match(['get', 'post'], '/praxis-status', 'PaymentConfirmationController@praxis')->name('praxis-status-check');
    Route::get('/network-pay-status', 'PaymentConfirmationController@networkPay')->name('network-pay-status-check');
    Route::get('/ozow-status', 'PaymentConfirmationController@ozow')->name('ozow-status-check');
    Route::match(['get','post'], '/ipay-status-check', [PaymentConfirmationController::class, 'ipay'])->name('ipay-status-check');
    Route::get('/external/{hash}', 'VerifyExternalUserController@verify')->name('verify-external');
    Route::get('/user/{token}/{type?}', 'VerifyExternalUserController@verifyToken')->name('verify-external-token');
    Route::get('adjust-attribution', AdjustAttributionController::class)->name('mobile-attribution');
});

Route::group(['namespace' => 'Webhook', 'prefix' => 'webhooks'], function () {
    Route::post('sumsub-applicant-reviews', 'SumsubController@applicantReviewed')->name('sumsub-applicant-reviews');
    Route::post('bridgerpay-transaction', 'BridgerpayController@status')->name('bridgerpay-transaction');
    Route::post('zotapay-transaction', 'ZotapayController@status')->name('zotapay-transaction');
    Route::post('polipay-transaction', 'PolipayController@status')->name('polipay-transaction');
    Route::post('bttpay-transaction', 'BttpayController@status')->name('bttpay-transaction');
    Route::post('payspace-transaction', 'PayspaceController@status')->name('payspace-transaction');
    Route::post('help2pay-transaction', 'Help2payController@status')->name('help2pay-transaction');
    Route::post('help2pay-transaction-withdraw', 'Help2payController@verifyWithdraw')->name('help2pay-transaction-withdraw');
    Route::post('help2pay-transaction-withdraw-status', 'Help2payController@withdrawStatus')->name('help2pay-transaction-withdraw-status');
    Route::post('mepspay-transaction', 'MepsPayController@status')->name('mepspay-transaction');
    Route::post('hexopay-transaction', 'HexoPayController@status')->name('hexopay-transaction');
    Route::post('pay-retails-transaction', 'PayRetailsController@status')->name('pay-retails-transaction');
    Route::post('coinify-transaction', 'CoinifyController@status')->name('coinify-transaction');
    Route::post('interac-transaction', 'InteracController@status')->name('interac-transaction');
    Route::post('astropay-transaction', 'AstroPayController@status')->name('astropay-transaction');
    Route::post('sticpay-transaction', 'SticPayController@status')->name('sticpay-transaction');
    Route::post('paypal-transaction', 'PaypalController@status')->name('paypal-transaction');
    Route::post('fasapay-transaction', 'FasaPayController@status')->name('fasapay-transaction');
    Route::post('thunderxpay-transaction', 'ThunderxPayController@status')->name('thunderxpay-transaction');
    Route::post('tazapay-transaction', 'TazaPayController@status')->name('tazapay-transaction');
    Route::post('cellulant-transaction', 'CellulantController@status')->name('cellulant-transaction');
    Route::post('fawry-transaction', 'FawryController@status')->name('fawry-transaction');
    Route::post('mpesapay-transaction', 'MPesaPayController@status')->name('mpesapay-transaction');
    Route::post('mpesapay-withdraw-status', 'MPesaPayController@withdrawStatus')->name('mpesapay-withdraw-status');
    Route::post('idwise-webhook', 'IDWiseController@store')->name('idwise-webhook');
    Route::post('documents-verification/{entity?}', 'IDWiseController@store')->name('documents-verification');
    Route::post('ozow-webhook', 'OzowController@status')->name('ozow-webhook');
    Route::post('praxis-webhook', 'PraxisController@status')->name('praxis-webhook');
    Route::post('perfect-money-webhook', 'PerfectMoneyController@status')->name('perfect-money-webhook');
    Route::post('new-age-crypto-deposit-webhook', 'NewAgeCryptoController@depositStatus')->name('new-age-crypto-deposit-webhook');
    Route::post('new-age-crypto-withdraw-webhook', 'NewAgeCryptoController@withdrawStatus')->name('new-age-crypto-withdraw-webhook');
    Route::post('deus-x-pay-webhook', 'DeusXPayCryptoController@status')->name('deus-x-pay-webhook');
    Route::post('uwallet', 'UWalletWebhookController@status')->name('uwallet-webhook');

    Route::group(['prefix' => 'e-fawateercom'], function () {
        Route::post('payment', 'EfawateercomController@payment')->name('efawateercom-payment');
        Route::post('inquiry', 'EfawateercomController@inquiry')->name('efawateercom-inquiry');
    });

    Route::group(['prefix' => 'madfooatcom'], function () {
        Route::post('validate-prepaid', 'MadfooatcomController@prepaidValidation')->name('validate-prepaid');
        Route::post('process-payment', 'MadfooatcomController@processPayment')->name('madfooatcom-process-payment');
    });

    Route::post('cliq-g2p-webhook', CliQGate2PayController::class)->name('cliq-g2p-webhook');
});
