<?php

use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

$models_config = config('adminroutes.config');
foreach ($models_config as $config) {
    $permission = $config['permission'];
    $controller = $config['controller'];
    $url = $config['url'];
    $table = $config['table'];
    $has_crud = $config['has_crud'] ?? false;
    $actions = $config['actions'] ?? [];
    $other_permissions = $config['other_permissions'] ?? [];
    $current_locale = LaravelLocalization::setLocale();

    foreach ($other_permissions as $other_permission) {
        $method = $other_permission['method'];
        $name = $other_permission['name'];
        $fname = $other_permission['fname'];
        $sub_permission = $other_permission['permission'] ?? $name . '-' . $permission;
        $params = $other_permission['params'];
        $middleware = $other_permission['middleware'] ?? null;
        $gates = $other_permission['gates'] ?? null;

        $url_path = $current_locale . '/' . $url . '/' . $name;
        if (!empty($params)) {
            $url_path .= '/{' . join('}/{', $params) . '}';
        }

        $middlewares = [
            $middleware,
            'can:' . $sub_permission,
            'Ingotbrokers',
        ];

        if ($gates) {
            $middlewares[] = 'can:' . $gates;
        }

        $middlewares = array_filter($middlewares);

        Route::group([
            'namespace' => 'Admin',
            'middleware' => $middlewares,
        ], function () use ($method, $url_path, $controller, $fname, $url, $name) {
            Route::$method($url_path, $controller . 'Controller@' . $fname)->name($url . '.' . $name);
        });
    }

    if ($has_crud || !empty($actions)) {
        $available_actions = $has_crud ? ['create', 'edit', 'delete', 'view'] : $actions;

        if (in_array('create', $available_actions)) {
            Route::group([
                'namespace' => 'Admin',
                'prefix' => $current_locale . '/' . $url,
                'middleware' => array_filter([
                    'can:create-' . $permission,
                    'Ingotbrokers',
                ]),
            ], function () use ($controller, $url) {
                Route::post('/', $controller . 'Controller@store')->name($url . '.store');
                Route::get('/create', $controller . 'Controller@create')->name($url . '.create');
            });
        }

        if (in_array('edit', $available_actions)) {
            Route::group([
                'namespace' => 'Admin',
                'prefix' => $current_locale . '/' . $url,
                'middleware' => array_filter([
                    'can:edit-' . $permission,
                    'Ingotbrokers',
                ]),
            ], function () use ($controller, $url) {
                Route::put('/{param}', $controller . 'Controller@update')->name($url . '.update');
                Route::get('/{param}/edit/{locale?}', $controller . 'Controller@edit')->name($url . '.edit');
            });
        }

        if (in_array('delete', $available_actions)) {
            Route::delete($current_locale . '/' . $url . '/{param}/{param2?}', 'Admin\\' . $controller . 'Controller@destroy')
                 ->name($url . '.destroy')->middleware([
                     'can:delete-' . $permission,
                     'Ingotbrokers',
                 ]);
        }
    }

    // view
    Route::group([
        'namespace' => 'Admin',
        'prefix' => $current_locale . '/' . $url,
        'middleware' => array_filter([
            'can:view-' . $permission,
            'Ingotbrokers',
        ]),
    ], function () use ($controller, $url) {
        Route::get('/', $controller . 'Controller@index')->name($url . '.index');
        Route::get('/{param1}/{param2?}/{param3?}', $controller . 'Controller@show')->name($url . '.show');
    });
}

# extra request tab for admin
Route::group([
    'namespace' => 'Admin',
    'prefix' => $current_locale . '/request',
    'middleware' => [
        'can:access-account-manager-account',
    ]
], function () {
    Route::get('/instrument', 'RequestManagementController@instrument')->name('admin-request-instrument');
    Route::post('/instrument/store', 'RequestManagementController@storeInstrument')->name('admin-store-request-instrument');
    Route::get('/leverage', 'RequestManagementController@leverage')->name('admin-request-change-leverage');
    Route::post('/leverage-leverage/store', 'RequestManagementController@storeLeverage')->name('admin-store-change-leverage');
    Route::get('/attach', 'RequestManagementController@attachMam')->name('admin-request-attach');
    Route::post('/attach/store', 'RequestManagementController@storeAttachMam')->name('admin-store-request-attach');
    Route::get('/detach', 'RequestManagementController@detachMam')->name('admin-request-detach');
    Route::post('/detach/store', 'RequestManagementController@storeDetachMam')->name('admin-store-request-detach');
    Route::get('/report', 'RequestManagementController@report')->name('admin-request-report');
    Route::post('/report/store', 'RequestManagementController@storeReport')->name('store-admin-request-report');
    Route::get('/vacation', 'RequestManagementController@vacation')->name('vacation-request')->middleware('can:request-vacation');
    Route::post('/vacation/store', 'RequestManagementController@storeVacation')->name('store-vacation-request');
    Route::post('/vacation/response/{id}/{status}', 'RequestManagementController@storeVacationResponse')->name('store-vacation-response');
    Route::get('/my-requests', 'RequestManagementController@myRequests')->name('my-requests')->middleware('can:view-my-requests');
    Route::post('/cancel-request/{id}/{type}', 'RequestManagementController@cancelRequest')->name('cancel-requests')->middleware('can:view-my-requests');
});

Route::group([
    'namespace' => 'Admin',
    'prefix' => $current_locale . '',
    'middleware' => ['can:access-employee-account'],
], function () {
    Route::get('/account-transactions/{app_id}', 'UserTransactionController@accountTransactions')->name('wallet-summary');
    Route::get('/account-transactions-export/{app_id?}', 'UserTransactionController@export')->name('wallet-summary-export');
    Route::get('/fraud-dashboard/{app_id}', 'FraudManagementController@show')->name('fraud-dashboard');
});

# routes shared with admin and user
Route::group([
    'namespace' => 'Admin',
    'prefix' => $current_locale . '',
], function () {
    Route::get('/dashboard', 'DashboardController@dashboard')->name('dashboard');
    Route::get('/login-log', 'DashboardController@loginLog')->name('login-log');
    Route::get('/profile-information', 'ProfileController@profileInformation', )->name('profile-information');
    Route::put('/store-profile-information', 'ProfileController@storeProfileInformation')->name('store-profile-information');
    Route::get('/profile-password', 'ProfileController@profilePassword')->name('profile-password');
    Route::get('/profile-preferences', 'ProfileController@profilePreferences')->name('profile-preferences');
    Route::put('/store-profile-preferences', 'ProfileController@storeProfilePreferences')->name('store-profile-preferences');
    Route::put('/store-profile-image', 'ProfileController@storeProfileImage')->name('store-profile-image');
    Route::get('/affiliate-program', 'IngoteersClubController@joinAffiliate')->name('affiliate-program');
    Route::put('/store-affiliate-link-keyword', 'IngoteersClubController@storeKeyword')->name('store-affiliate-link-keyword');
    Route::put('/update-user-applications/{param}/{param_id}', 'ApplicationManagementController@update')->name('update-user-applications.update')->middleware('can:edit-manage_application');
    Route::get('/account-orders/{user_id?}', 'OrderController@accountOrders')->name('account-orders');
    Route::put('/store-personal-documents/{user_id?}', 'ProfileController@storePersonalDocuments')->name('store-personal-documents');
    Route::put('/store-corporate-documents/{user_id?}', 'UserCompanyController@storeCorporateDocuments')->name('store-corporate-documents');
    Route::delete('/destroy-documents/{path}', 'UserCompanyController@destroyDocuments')->name('destroy-documents');
    Route::post('/sort-faqs', 'FaqCategoryController@sortFaqs')->name('sortFaqs.sort');
    Route::get('/webinar/{id}/users/{export?}', 'WebinarController@webinarUsers')->name('webinar-users');
    Route::get('/webinar/{id}/add-user', 'WebinarController@registerWebinarUserPage')->name('webinar-new-user');
    Route::post('/webinar/{id}/add-user', 'WebinarController@registerWebinarUser')->name('webinar-new-user-store');
    Route::get('/webinar/{id}/export-users', 'WebinarController@webinarUserExport')->name('webinar-users.export');
    Route::post('/webinar/{id}/attendees', 'WebinarController@attendeesNumber')->name('webinar-attendees');
    Route::post('/webinar-feedback/{id}', 'WebinarUserController@webinarFeedback')->name('webinar-feedback');
    Route::get('/comment-history/{id}', 'CommentController@showCommentHistory')->name('show-comment-history');
    Route::get('/flagtype-history/{id}', 'FlagTypeController@showFlagtypetHistory')->name('show-flagtype-history');
    Route::get('/seminar/{id}/users/{export?}', 'SeminarController@seminarUsers')->name('seminar-users');
    Route::post('/sort-asic-questions', 'AsicQuestionController@updateSortOrder')->name('sortAsicQuestions.sort');
    Route::post('/sort-asic-answers', 'AsicAnswerController@updateSortOrder')->name('sortAsicAnswers.sort');
    Route::group(['middleware' => ['can:access-security-preferences']], function () {
        Route::get('/security-preferences', 'ProfileController@profileSecurityPreferences')->name('security-preferences');
    });
    Route::group(['middleware' => ['can:access-user-promotions']], function () {
        Route::get('/promotions', 'UserPromotionController@promotions')->name('promotions');
        Route::get('/user-promotions', 'UserPromotionController@index')->name('user-promotions');
        Route::post('/promotions-enroll/{id}', 'UserPromotionController@enrollPromotion')->name('promotions-enroll');
    });
    Route::group(['middleware' => ['can:access-partner-user-management']], function () {
        Route::get('/affiliate-users', 'IngoteersClubController@affiliateUsers')->name('affiliate-users');
        Route::get('/export-affiliate-users', 'IngoteersClubController@exportAffiliateUsers')->name('affiliate-users.export');
        Route::get('/affiliate-accounts', 'IngoteersClubController@affiliateAccounts')->name('affiliate-accounts');
        Route::get('/export-affiliate-accounts', 'IngoteersClubController@exportAffiliateAccounts')->name('affiliate-accounts.export');
        Route::get('/affiliate-transactions/{export?}', 'UserTransactionController@childTransactions')->name('affiliate-transactions');
        Route::get('/export-affiliate-transactions', 'UserTransactionController@exportChildTransactions')->name('affiliate-transactions.export');
    });
    Route::post('/check-transaction-item', 'CheckListController@checkItem')->name('check-transaction-item');
});

# routes for user
Route::group([
    'namespace' => 'Admin',
    'prefix' => $current_locale . '',
    'middleware' => ['can:access-user-account'],
], function () {
    Route::get('/profile-document', 'ProfileController@profileDocument')->name('profile-document');
    Route::get('/upload-documents', 'ProfileController@uploadDocuments')->name('upload-documents');
    Route::get('/verification', 'ProfileController@profileVerification')->name('verification');
    Route::delete('/verification/company-holders/{id}/', 'UserCompanyController@destroy')->name('destroy-company-holders');
    Route::get('ib-offer/offers', 'ProfileController@showIbOffer')->name('ib-offer')->middleware(['can:access-agent-offer']);
    Route::put('/store-client-eligibility', 'ProfileController@storeClientEligibility')->name('store-client-eligibility');
    Route::get('/client-support', 'UserTicketsController@index')->name('my-tickets');
    Route::get('/client-support/create', 'UserTicketsController@create')->name('create-ticket');
    Route::post('/client-support/store-ticket', 'UserTicketsController@storeTicket')->name('store-ticket');
    Route::post('/client-support/store-ticket-conversation/{ticket_id}', 'UserTicketsController@storeTicketConversation')->name('store-ticket-conversation');
    Route::get('/client-support/{ticket_id}', 'UserTicketsController@show')->name('show-ticket');
    Route::get('/client-support/{ticket_id}/rate/{rate_id}', 'UserTicketsController@rateTicket')->name('rate-ticket');
    Route::delete('client-support/{ticket_id}', 'UserTicketsController@destroy')->name('delete-ticket');
    Route::group([
        'prefix' => 'view-accounts',
    ], function () {
        Route::get('/real', 'UserMtAccountController@viewRealAccounts')->name('view-accounts');
        Route::get('/demo', 'UserMtAccountController@viewDemoAccounts')->name('view-demo-accounts');
    });
    Route::redirect('/view-accounts', '/view-accounts/demo');
    Route::get('/webtrader/{login}', 'UserMtAccountController@webTrader')->name('web-trader');

    Route::group([
        'prefix' => 'affiliate-accounts',
    ], function () {
        Route::get('/metatrader-summary/{mt_account_id}', 'UserMtAccountController@accountSummary')->name('advanced-report');
        Route::get('/metatrader-history/{mt_account_id}', 'UserMtAccountController@accountHistory')->name('mt-history');
        Route::get('/metatrader-positions/{mt_account_id}', 'UserMtAccountController@accountPositions')->name('mt-positions');
        Route::get('/metatrader-orders/{mt_account_id}', 'UserMtAccountController@accountOrders')->name('mt-orders');
    });
    Route::get('/account-commissions/{mt_account_id}', 'UserMtAccountController@accountCommissions')->name('account-commissions');
    Route::get('/account-label/{mt_account_id}', 'UserMtAccountController@accountLabel')->name('account-label');
    Route::put('/store-account-label', 'UserMtAccountController@storeAccountLabel')->name('store-account-label');
    Route::get('/change-leverage/{mt_account_id}', 'UserMtAccountController@changeLeverage')->name('change-leverage');
    Route::get('/swap-free-request/{mt_account_id}', 'UserMtAccountController@swapFreeRequest')->name('swap-free-request');
    Route::put('/store-change-leverage/{mt_account_id}', 'UserMtAccountController@storeChangeLeverage')->name('store-change-leverage');
    Route::post('/store-swap-request', 'UserMtAccountController@storeSwapFreeRequest')->name('store-swap-request');
    Route::get('/demo-account', 'UserMtAccountController@demoAccount')->name('demo-account');
    Route::put('/store-demo-account', 'UserMtAccountController@storeDemoAccount')->name('store-demo-account');
    Route::get('/real-account', 'UserMtAccountController@realAccount')->name('real-account');
    Route::put('/store-real-account', 'UserMtAccountController@storeRealAccount')->name('store-real-account');
    Route::put('/store-company-holders', 'UserCompanyController@storeCompanyHolders')->name('store-company-holders');
    Route::put('/store-company-profile', 'UserCompanyController@storeCompanyProfile')->name('store-company-profile');
    Route::get('/become-a-partner', 'IngoteersClubController@becomePartner')->name('become-a-partner');
    Route::get('/copy-trading', 'CopyTradingController@providers')->name('copy-trading')->middleware(['can:access-copy-trading']);
    Route::get('/application-commission-transactions', 'ApplicationManagementController@commissionTransactions')->name('commission-transactions');
    Route::get('/client-complaint', 'UserComplaintController@index')->name('my-complaint');
    Route::get('/client-complaint/create', 'UserComplaintController@create')->name('create-complaint');
    Route::post('/client-complaint/store-complaint', 'UserComplaintController@storeComplaint')->name('store-complaint');
    Route::post('/client-complaint/store-complaint-conversation/{ticket_id}', 'UserComplaintController@storeComplaintConversation')->name('store-complaint-conversation');
    Route::get('/client-complaint/{complaint_id}', 'UserComplaintController@show')->name('show-complaint');
    Route::match(['get', 'post'], '/client-complaint/rate/{complaint_id}', 'UserComplaintController@rateComplaint')->name('rate-complaint');
    Route::delete('client-complaint/{complaint_id}', 'UserComplaintController@destroy')->name('delete-complaint');
    Route::get('/call-request', 'RequestCallController@index')->name('call-request');
    Route::post('/call-request', 'RequestCallController@store')->name('store-call-request');
    Route::group(['middleware' => ['can:access-asic-regulation']], function () {
        Route::get('/become-wholesale-trader', 'IngoteersClubController@becomeWholesale')->name('become-wholesale-trader');
        Route::post('/wholesale-docs', 'IngoteersClubController@storeWholesaleDocs')->name('store-wholesale-docs');
        Route::post('/sophisticated-docs', 'IngoteersClubController@storeSophisticatedDocs')->name('store-sophisticated-docs');
        Route::get('/eligibility-test', 'IngoteersClubController@eligibilityTest')->name('eligibility-test');
        Route::post('/submit-eligibility-test', 'IngoteersClubController@submitWholesaleEligibilityTest')->name('submit-eligibility-test');
    });
    Route::post('/store-affiliate-program', 'IngoteersClubController@storeJoinAffiliate')->name('store-affiliate-program')->middleware(['can:join-cpa-program']);
    Route::get('/request-ingot-card', 'RequestCardController@create')->name('create-request-card')->middleware(['can:approved-account']);
    Route::post('/store-ingot-card-request', 'RequestCardController@store')->name('store-ingot-card-request')->middleware(['can:approved-account']);
    Route::put('/store-offer', 'IngoteersClubController@storeIbOffer')->name('store-ib-offer');
    Route::get('/financial-information', 'UserTransactionController@financialInformation')->name('financial-information');
    Route::get('/financial-information-changes/{payment_type}/{id}', 'UserTransactionController@viewFinancialInformationChanges')->name('view-financial-information-changes');
    Route::put('/store-financial-information-changes/{id}', 'UserTransactionController@storeFinancialInformationChanges')->name('store-financial-information-changes');
    Route::get('/financial-information/{payment_type}/{id}', 'UserTransactionController@editFinancialInfo')->name('edit-financial-information');
    Route::put('/financial-information/{payment_type}/{id}', 'UserTransactionController@updateFinancialInfo')->name('update-financial-information');
    Route::delete('/financial-information/{payment_type}/{id}', 'UserTransactionController@deleteFinancialInfo')->name('delete-financial-information');
    Route::post('/store-financial-information', 'UserTransactionController@storeFinancialInformation')->name('store-financial-information');
    Route::post('/get-banking-details', 'UserTransactionController@getBankingDetails')->name('get-banking-details');
    Route::get('/wallet-summary', 'UserMtAccountController@viewWalletSummary')->name('client-wallet-summary');
    Route::get('/deposit-funds/{payment_gateway_name?}', 'UserTransactionController@depositFund')->name('deposit-fund');
    Route::get('/withdraw-funds/{payment_gateway_name?}', 'UserTransactionController@withdrawFund')->name('withdraw-fund');
    Route::get('/withdraw-funds/{payment_gateway_name}/success', 'UserPaymentController@successWithdraw')->name('success-withdraw');
    Route::get('/transfer-funds', 'UserTransactionController@transferFund')->name('transfer-fund');
    Route::put('/store-mpesapay-withdraw', 'UserTransactionController@storeMpesaWithdraw')->name('store-mpesapay-withdraw');
    Route::put('/store-payments-withdraw', 'UserTransactionController@storePaymentsWithdraw')->name('store-payments-withdraw');
    Route::put('/store-payments-withdraw-chq', 'UserTransactionController@storeChequeWithdrawal')->name('store-jordan-chq-withdraw');
    Route::put('/store-gate-to-pay-withdraw', 'UserTransactionController@storeGateToPayWithdraw')->name('store-gate-to-pay-withdraw');
    Route::get('/reset-gate-to-pay-deposit', 'UserPaymentController@resetGatetopayDeposit')->name('reset-gate-to-pay-deposit');
    Route::put('/store-bank-withdraw', 'UserTransactionController@storeBankWithdraw')->name('store-bank-withdraw');
    Route::put('/store-zain-cash-iraq-withdraw', 'UserTransactionController@storeZainCashIraqWithdraw')->name('store-zain-iraq-withdraw');
    Route::put('/store-transfer-fund', 'UserTransactionController@storeTransferFund')->name('store-transfer-fund');
    Route::put('/store-wmd-kuwait-withdraw', 'UserTransactionController@storeWmdKuwaitWithdraw')->name('store-wmd-kuwait-withdraw');
    Route::put('/store-link-transfer-kuwait-withdraw', 'UserTransactionController@storeLinkTransferKuwaitWithdraw')->name('store-link-transfer-kuwait-withdraw');
    Route::get('/40-min-guarantee', 'DashboardController@minForGuarantee')->name('40-min-guarantee')->middleware(['can:access-application-verification-bonus']);
    Route::group([
        'prefix' => 'resources',
        'middleware' => ['can:access-none-cyprus-regulation'],
    ], function () {
        Route::get('/market-analysis', 'MarketAnalysisController@index')->name('crm-market-analysis');
        Route::get('/newsletter', 'NewsletterController@index')->name('newsletter')->middleware(['can:access-newsletter']);
    });
    Route::get('/deposit-fund/declined/{fund_token?}', 'UserPaymentController@failedDeposit')->name('failed-deposit');
    Route::get('/deposit-fund/captured/{fund_token?}', 'UserPaymentController@successDeposit')->name('success-deposit');
    Route::get('/deposit-fund/pending-request/{fund_token?}', 'UserPaymentController@successDepositPendingRequest')->name('success-deposit-pending-request');
    Route::get('/deposit-fund/canceled-status', 'UserPaymentController@viewFailedDeposit')->name('view-failed-deposit');
    Route::get('/deposit-fund/completed-status', 'UserPaymentController@virwSuccessDeposit')->name('view-success-deposit');
    Route::post('/store-fawry-deposit', 'UserPaymentController@storeFawryDeposit')->name('store-fawry-deposit');
    Route::put('/store-bank-deposit', 'UserPaymentController@storeBankDeposit')->name('store-bank-deposit');
    Route::put('/store-payid-deposit', 'UserPaymentController@storePayidDeposit')->name('store-payid-deposit');
    Route::put('/store-local-exchanger-transfer', 'UserPaymentController@storeLocalExchangerTransfer')->name('store-local-exchanger-transfer');
    Route::put('/store-local-bangladesh-transfer', 'UserPaymentController@storeLocalBangladeshTransfer')->name('store-local-bangladesh-transfer');
    Route::put('/store-local-egypt-transfer', 'UserPaymentController@storeLocalEgyptTransfer')->name('store-local-egypt-transfer');
    Route::put('/store-skrill-deposit', 'UserPaymentController@storeSkrillDeposit')->name('store-skrill-deposit');
    Route::put('/store-tazapay-deposit', 'UserPaymentController@storeTazapayDeposit')->name('store-tazapay-deposit');
    Route::get('/deposit-fund/callback/skrill', 'UserPaymentController@skrillCallback')->name('skrill-callback');
    Route::put('/store-neteller-deposit', 'UserPaymentController@storeNetellerDeposit')->name('store-neteller-deposit');
    Route::put('/store-bttpay-deposit', 'UserPaymentController@storeBttpayDeposit')->name('store-bttpay-deposit');
    Route::put('/store-zotapay-deposit', 'UserPaymentController@storeZotapayDeposit')->name('store-zotapay-deposit');
    Route::get('/deposit-fund/callback/zotapay', 'UserPaymentController@zotaPayFrontUri')->name('zotapay-front');
    Route::put('/store-bitcoin-deposit', 'UserPaymentController@storeBitcoinDeposit')->name('store-bitcoin-deposit');
    Route::put('/store-ethereum-deposit', 'UserPaymentController@storeEthereumDeposit')->name('store-ethereum-deposit');
    Route::put('/store-tron-usdt-deposit', 'UserPaymentController@storeTronUsdtDeposit')->name('store-tron-usd-deposit');
    Route::put('/store-tether-deposit', 'UserPaymentController@storeTetherDeposit')->name('store-tether-deposit');
    Route::put('/store-new-age-crypto-deposit', 'UserPaymentController@storeNewAgeCryptoDeposit')->name('store-new-age-crypto-deposit');
    Route::put('/store-deus-x-pay-deposit', 'UserPaymentController@storeDeusXPayCryptoDeposit')->name('store-deus-x-pay-deposit');
    Route::get('/place-order-deus-x-pay-deposit', 'UserPaymentController@placeOrderDeusXPayCryptoDeposit')->name('place-order-deus-x-pay-deposit');
    Route::post('/store-place-order-deus-x-pay-deposit', 'UserPaymentController@storePlaceOrderDeusXPayCryptoDeposit')->name('store-place-order-deus-x-pay-deposit');
    Route::put('/store-trc-ether-deposit', 'UserPaymentController@storeMetaMaskDeposit')->name('store-metamask-ether-deposit');
    Route::get('/place-order-crypto-deposit', 'UserPaymentController@placeOrderCryptoDeposit')->name('place-order-crypto-deposit');
    Route::get('/place-order-new-age-crypto-deposit', 'UserPaymentController@placeOrderNewAgeCryptoDeposit')->name('place-order-new-age-crypto-deposit');
    Route::get('/place-order-coinify-deposit', 'UserPaymentController@placeOrderCoinifyDeposit')->name('place-order-coinify-deposit');
    Route::post('/store-place-order-new-age-crypto-deposit', 'UserPaymentController@storePlaceOrderNewAgeCryptoDeposit')->name('store-place-order-new-age-crypto-deposit');
    Route::post('/store-place-order-crypto-deposit', 'UserPaymentController@storeplaceOrderCryptoDeposit')->name('store-place-order-crypto-deposit');
    Route::put('/store-place-order-coinify-deposit', 'UserPaymentController@storeplaceOrderCoinifyDeposit')->name('store-place-order-coinify-deposit');
    Route::put('/store-help2pay-deposit', 'UserPaymentController@storeHelp2payDeposit')->name('store-help2pay-deposit');
    Route::put('/store-polipay-deposit', 'UserPaymentController@storePolipayDeposit')->name('store-polipay-deposit');
    Route::get('/polipay-callback/{fund_token?}', 'UserPaymentController@polipayCallback')->name('polipay-callback');
    Route::put('/store-payspace-deposit', 'UserPaymentController@storePayspaceDeposit')->name('store-payspace-deposit');
    Route::put('/store-meps-deposit', 'UserPaymentController@storeNewMepsDeposit')->name('store-meps-deposit');
    Route::put('/store-coinify-deposit', 'UserPaymentController@storeCoinifyDeposit')->name('store-coinify-deposit');
    Route::put('/store-sticpay-deposit', 'UserPaymentController@storeSticpayDeposit')->name('store-sticpay-deposit');
    Route::put('/store-interac-deposit', 'UserPaymentController@storeInteracDeposit')->name('store-interac-deposit');
    Route::put('/store-pay-retail-deposit', 'UserPaymentController@storePayretailDeposit')->name('store-pay-retail-deposit');
    Route::put('/store-creditcard-deposit', 'UserPaymentController@storeCreditCardDeposit')->name('store-creditcard-deposit');
    Route::put('/store-bridgerpay-deposit', 'UserPaymentController@storeBridgerpayDeposit')->name('store-bridgerpay-deposit');
    Route::put('/store-nganluong-deposit', 'UserPaymentController@storeNganluongDeposit')->name('store-nganluong-deposit');
    Route::put('/store-paypal-deposit', 'UserPaymentController@storePaypalDeposit')->name('store-paypal-deposit');
    Route::put('/store-fasapay-deposit', 'UserPaymentController@storeFasapayDeposit')->name('store-fasapay-deposit');
    Route::put('/store-gatetopay-deposit', 'UserPaymentController@storeGatetopayDeposit')->name('store-gatetopay-deposit');
    Route::put('/store-thunderx-qr-deposit', 'UserPaymentController@storeThunderxQRDeposit')->name('store-thunderx-qr-deposit');
    Route::put('/store-thunderx-instant-deposit', 'UserPaymentController@storeThunderxInstantDeposit')->name('store-thunderx-instant-deposit');
    Route::put('/store-astropay-deposit', 'UserPaymentController@storeAstropayDeposit')->name('store-astropay-deposit');
    Route::put('/store-mpesapay-deposit', 'UserPaymentController@storeMPesapayDeposit')->name('store-mpesapay-deposit');
    Route::put('/store-praxis-deposit', 'UserPaymentController@storePraxisDeposit')->name('store-praxis-deposit');
    Route::put('/store-orange-deposit', 'UserPaymentController@storeOrangeDeposit')->name('store-orangemoney-deposit');
    Route::put('/store-zain-deposit', 'UserPaymentController@storeOrangeDeposit')->name('store-storeZainCash-deposit');
    Route::post('/store-cliq-deposit', 'UserPaymentController@storeCliqDeposit')->name('store-cliq-deposit');
    Route::put('/store-ipay-deposit', 'UserPaymentController@storeIpayDeposit')->name('store-ipay-deposit');
    Route::put('/store-network-pay-deposit', 'UserPaymentController@storeNetworkPayDeposit')->name('store-network-pay-deposit');
    Route::put('/store-cellulant-deposit', 'UserPaymentController@storeCellulantDeposit')->name('store-cellulant-deposit');
    Route::put('/store-ozow-deposit', 'UserPaymentController@storeOzowDeposit')->name('store-ozow-deposit');
    Route::put('/store-perfect-money-deposit', 'UserPaymentController@storePerfectMoney')->name('store-perfect-money-deposit');
    Route::post('/deposit-fund/canceled/{fund_token?}', 'UserPaymentController@failedDeposit')->name('failed-deposit-post');
    Route::post('/deposit-fund/completed/{fund_token?}', 'UserPaymentController@successDeposit')->name('success-deposit-post');
    Route::put('/client-cancel-request/{id}/{type}', 'UserRequestsController@clientCancelRequest')->name('client-cancel-request');
    Route::put('/store-efawateercom-deposit', 'UserPaymentController@storeEfawateercomDeposit')->name('store-efawateercom-deposit');
    Route::get('/efawateercom-bill', 'UserPaymentController@storeEfawateercomBill')->name('efawateercom-bill');
    Route::put('/store-zain-cash-iraq', 'UserPaymentController@storeZainCashIraqDeposit')->name('store-zain-iraq-deposit');
    Route::post('/store-hold-transaction', 'FraudManagementController@storeHoldTransaction')->name('store-hold-transaction');
    Route::post('/store-u-wallet-deposit', 'UserPaymentController@storeUWalletDeposit')->name('store-u-wallet-deposit');
    Route::get('/exchange', 'UserPaymentController@exchange')->name('exchange');
    Route::post('/exchange', 'UserPaymentController@exchange')->name('store-exchange');
    Route::get('/social-media', 'SocialMedialLinksController@index')->name('social-media')->middleware(['can:access-social-media-links']);
    Route::get('/offers', 'OffersController@index')->name('offers');
    Route::group(['middleware' => ['can:access-offers']], function () {
        Route::get('/offers/view/{id}', 'OffersController@show')->name('offer');
        Route::post('/offers/approve-offer/{id}', 'OffersController@approve')->name('offer-approve');
        Route::post('/offers/reject-offer/{id}', 'OffersController@reject')->name('offer-reject');
        Route::get('/offers/export/{id}/{client_type?}', 'OffersController@export')->name('offer-export');
    });
    Route::group(['middleware' => ['can:access-commission-profit-report']], function () {
        Route::get('/commission-report', 'CommissionsReportController@index')->name('commission-report');
    });
    Route::group([
        'prefix' => 'user-request',
        'middleware' => ['can:approved-account'],
    ], function () {
        Route::group(['middleware' => ['can:access-request-report']], function () {
            Route::get('/report', 'UserRequestsController@report')->name('request-report');
            Route::post('/report/store', 'UserRequestsController@storeReport')->name('store-request-report');
        });
        Route::group(['middleware' => ['can:access-request-mam-pamm']], function () {
            Route::get('/mam-account', 'UserRequestsController@mamAccount')->name('request-open-mam-account');
            Route::post('/mam-account/store', 'UserRequestsController@storeMamAccount')->name('store-request-open-mam-account');
            Route::put('/agent-execute-request/{order_id}/{status}', 'UserRequestsController@agentExecuteRequest')->name('agent-execute-request');
        });
        Route::group(['middleware' => ['can:access-request-mam-attach']], function () {
            Route::get('/mam-attach', 'UserRequestsController@attachMam')->name('request-attach');
            Route::post('/mam-attach/store', 'UserRequestsController@storeAttachMam')->name('store-request-attach');
        });
        Route::group(['middleware' => ['can:access-request-mam-detach']], function () {
            Route::get('/mam-detach', 'UserRequestsController@detachMam')->name('request-detach');
            Route::post('/mam-detach/store', 'UserRequestsController@storeDetachMam')->name('store-request-detach');
        });
    });

    Route::post('/verify-financial-information', 'UserTransactionController@verifyFinancialInformation')->name('verify-financial-information');
    Route::post('/step-two-submit', 'ProfileController@storeStepTwoRegistration')->name('step-two-submit');
    Route::post('/verify-financial-information-otp', 'UserTransactionController@verifyFinancialOtp')->name('submit-financial-otp');
    Route::post('/resend-financial-otp', 'UserTransactionController@resendFinancialOtp')->name('resend-financial-otp');
    Route::post('/cancel-financial-otp', 'UserTransactionController@cancelFinancialOtp')->name('cancel-financial-otp');
    Route::post('/risk-warning-cyprus', 'ProfileController@assignCyprusRiskWarning')->name('risk-warning-cyprus');
    Route::post('/marginal-pass-cyprus', 'ProfileController@assignCyprusMarginalPass')->name('marginal-pass-cyprus');
});
