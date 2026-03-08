<?php

use App\Http\Controllers\Admin\DepositsAndWithdrawalsSummaryController;
use App\Http\Controllers\Admin\MarketAnalysisController;
use App\Http\Controllers\Api\IngotApiController;

use App\Http\Controllers\Auth\TwoFactorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group([
    'namespace' => 'Api',
    'prefix' => '/v1',
    'middleware' => ['auth.apikey'],
], function () {
    Route::post('get-account-manager', 'BusinessChatApiController@getAccountManager')->name('api.get-account-manager');
    Route::group(['prefix' => '/ingot/'], function () {
        Route::post('create-application', 'IngotApiController@createApplication')->name('api.create-application');
        Route::post('create-campaign-lead', 'IngotApiController@createCampaignLead')->name('api.create-campaign-lead');
        Route::get('get-countries', 'IngotApiController@getCountries')->name('api.get-countries');
        Route::get('get-country', 'IngotApiController@getCountry')->name('api.get-country');
        Route::get('get-country-code', 'IngotApiController@getCountryCode')->name('api.get-country-code');
        Route::get('get-currencies', 'IngotApiController@getCurrencies')->name('api.get-currencies');
        Route::get('get-product-categories', 'IngotApiController@getProductCategories')->name('api.get-product-categories');
        Route::get('get-webinars', 'IngotApiController@getWebinars')->name('api.get-webinars');
        Route::get('get-referrals', 'IngotApiController@getReferrals')->name('api.get-referrals');
        Route::post('create-seminar', 'IngotApiController@createSeminar')->name('api.create-seminar');
        Route::get('get-seminar', 'IngotApiController@getSeminar')->name('api.get-seminar');
        Route::post('create-seminar-user', 'IngotApiController@createSeminarUser')->name('api.create-seminar-user');
        Route::get('get-seminar-user', 'IngotApiController@getSeminarUser')->name('api.get-seminar-user');
        Route::put('set-seminar-user-attend/{user}', 'IngotApiController@setSeminarUserAttend')->name('api.set-seminar-user-attend');
        Route::get('get-user', 'IngotApiController@getUser')->name('api.get-user');
        Route::get('get-affiliate-website', 'IngotApiController@getAffiliateWebsite')->name('api.get-affiliate-website');
        Route::get('detect-referral-source', 'IngotApiController@detectReferralSource')->name('api.detect-referral-source');
        Route::get('get-product-category-examples', 'IngotApiController@getProductCategoryExamples')->name('api.get-product-category-examples');
        Route::get('get-affiliate-website', 'IngotApiController@getAffiliateWebsite')->name('api.get-affiliate-website');
        Route::get('get-affiliate-config', 'IngotApiController@getAffiliateConfig')->name('api.get-affiliate-config');
        Route::get('get-affiliate-translatable-config', 'IngotApiController@getAffiliateTranslatableConfig')->name('api.get-affiliate-translatable-config');
        Route::get('get-language', 'IngotApiController@getLanguage')->name('api.get-language');
        Route::get('check-site-license-country', 'IngotApiController@checkSiteLicenseCountry')->name('api.check-site-license-country');
        Route::group(['prefix' => 'campaign', 'name' => 'campaign.'], function () {
            Route::get('get-by-name', 'CampaignController@getByName')->name('api.get-by-name');
            Route::put('add-campaign-view/{campaign}', 'CampaignController@addCampaignView')->name('api.add-campaign-view');
            Route::get('notify-new-lead', 'CampaignController@notifyNewCampaignLead')->name('api.notify-new-lead');
            Route::post('create-webinars-user', 'CampaignController@createWebinarsUser')->name('api.create-webinars-user');
        });
    });

    Route::group(['prefix' => '/g2p/'], function () {
        Route::post('feed-my-trading', 'GateToPayController@transferFunds')->name('g2p.feed-my-trading');
    });
    Route::post('gate2pay-feed-account', 'GateToPayController@transferFunds')->name('gate2pay.feed-account');
});

Route::group([
    'namespace' => 'Api',
    'prefix' => '/v1',
], function () {
    Route::group(['prefix' => '/ingot/'], function () {
        Route::get('create-application-get', 'IngotApiController@createApplication')->name('api.create-application-get');
        Route::post('create-application-post', 'IngotApiController@createApplication');
        Route::post('create-campaign-lead-post', 'IngotApiController@createCampaignLead');
        Route::post('create-university-lead-post', 'IngotApiController@createUniversityLead');
        Route::get('get-countries-api', 'IngotApiController@getCountries')->name('api.get-countries-api');
        Route::get('get-universities-api', 'IngotApiController@getUniversities')->name('api.get-universities-api');
        Route::get('get-university-colleges-api', 'IngotApiController@getUniversityColleges')->name('api.get-university-colleges-api');
        Route::get('get-postcode-api', 'IngotApiController@getPhoneCode')->name('api.get-postcode-api');
        Route::get('help2pay-payout-transaction/{transaction_id}/{key}', 'Help2payAPIController@transaction')->name('api.help2pay-payout');
        Route::get('get-account-form', 'IngotApiController@getAccountForm')->name('api.get-account-form');
        Route::get('verify-otp', 'IngotApiController@verifyOtp')->name('api.verify-otp');
        Route::get('/kurd-campaign/data', 'KurdCampaignController@getData')->name('api.kurd-campaign-data');
    });
});

Route::group([
    'namespace' => 'Api',
    'prefix' => '/v1',
], function () {
    Route::group(['prefix' => '/affiliate/'], function () {
        Route::get('/clicks/{key}', 'CellxpertAffiliatePerformance@clicks');
        Route::get('/registrations/{key}', 'CellxpertAffiliatePerformance@registrations');
        Route::get('/registrations-by-country/{key}', 'CellxpertAffiliatePerformance@registrationsByCountry');
        Route::get('/transactions/{key}', 'CellxpertAffiliatePerformance@transactions');
        Route::get('/ftd/{key}', 'CellxpertAffiliatePerformance@firstTimeDeposits');
        Route::get('/deals/{key}', 'CellxpertAffiliatePerformance@deals');
        Route::get('/positions/{key}', 'CellxpertAffiliatePerformance@positions');
        Route::get('/commissions/{key}', 'CellxpertAffiliatePerformance@commissions');
        Route::get('/client/{key}', 'CellxpertAffiliatePerformance@clientDetails');
    });
});

// SITE AJAX ROUTES
Route::group([
    'namespace' => 'Site',
], function () {
    Route::post('/get-ticker-prices', 'HomeController@getTickerPrices')->name('get-ticker-prices');
});

// USER AJAX ROUTES
Route::group([
    'namespace' => 'Admin',
    'middleware' => ['can:access-user-account'],
], function () {
    Route::post('/update-wallet-currency', 'UserTransactionController@updateWalletCurrency')->name('update-wallet-currency');
});

// ADMIN AJAX ROUTES
Route::group([
    'namespace' => 'Api',
    'middleware' => ['auth'],
], function () {
    Route::post('/get-schedule', 'MicrosoftCalendarApiGraphController@getSchedule');
});

// Charts API Routes
Route::group([
    'namespace' => 'Admin',
    'middleware' => ['auth'],
], function () {
    Route::group([
        'prefix' => 'fraud',
    ], function () {
        Route::get('/credit-cards-used/{app_id}', 'FraudManagementController@creditCardUsed')->name('credit-cards-used');
        Route::get('/rejected-transactions/{app_id}', 'FraudManagementController@rejectedTransactions')->name('rejected-transactions');
        Route::get('/trading-activity/{app_id}', 'FraudManagementController@tradingActivity')->name('trading-activity');
        Route::get('/client-locations/{app_id}', 'FraudManagementController@clientLocations')->name('client-locations');
        Route::get('/last-deposit-withdraw/{app_id}', 'FraudManagementController@lastDepositWithdraw')->name('last-deposit-withdraw');
        Route::get('/registered-ip-address/{app_id}', 'FraudManagementController@registeredIpAddress')->name('registered-ip-address');
        Route::get('/registered-country/{app_id}', 'FraudManagementController@registeredCountry')->name('registered-country');
        Route::get('/credit-cards-used-table/{app_id}', 'FraudManagementController@creditCardsUsedTable')->name('credit-cards-used-table');
        Route::get('/rejected-transactions-table/{app_id}', 'FraudManagementController@rejectedTransactionsTable')->name('rejected-transactions-table');
        Route::post('freeze-account/{app_id}', 'FraudManagementController@freezeAccount')->name('freeze-account');
        Route::get('flag-account/{app_id}', 'FraudManagementController@flagAccount')->name('flag-account');
        Route::get('/client-locations-map/{app_id}', 'FraudManagementController@clientLocationsMap')->name('client-locations-map');
        Route::get('/get-held-transactions/{app_id}', 'FraudManagementController@heldTransactions')->name('get-held-transactions');
        Route::get('/get-disabled-account-features/{app_id}', 'FraudManagementController@getDisabledApplicationFeatures')->name('get-disabled-account-features');
        Route::post('/remove-held-amount/{app_id}', 'FraudManagementController@removeHeldAmount')->name('remove-held-amount');
        Route::post('/add-hold-amount/{app_id}', 'FraudManagementController@addHeldAmount')->name('add-hold-amount');
        Route::post('/toggle-feature/{app_id}', 'FraudManagementController@toggleFeature')->name('toggle-feature');
        Route::get('/user-fraud-score/{applicationId}', 'FraudManagementController@userFraudScore')->name('user-fraud-score');
    });

    Route::group([
        'prefix' => 'charts',
    ], function () {
        Route::get('/mt-accounts', 'ChartController@getMtAccountsChart')->name('charts.mt-accounts');
        Route::get('/app-analytics', 'ChartController@getApplicationsChart')->name('charts.app-analytics');
        Route::get('/aff-links/{application_id?}/{add_views}', 'ChartController@getAffiliateChart')->name('charts.aff-links');
        Route::get('/daily-deposits', 'ChartController@getTransactionsChart')->name('charts.daily-deposits');
        Route::get('/open-rate', 'ChartController@getOpenRateChart')->name('charts.open-rate');
        Route::get('/login-log', 'ChartController@getLoginLogChart')->name('charts.login-log');
        Route::get('/equity/{platform}', 'ChartController@getEquityChart')->name('charts.equity');
        Route::get('/app-logins-browser', 'ChartController@getBrowserLoginChart')->name('charts.app-logins-browser');
        Route::get('/app-logins-platform', 'ChartController@getPlatformLoginChart')->name('charts.app-logins-platform');
        Route::get('/app-by-entity', 'ChartController@getApplicationsByEntityChart')->name('charts.app-by-entity');
        Route::get('/group-positions-by-sentiment/{mt_account_ids}', 'ChartController@getAccountsPositionsBySentiment')->name('charts.accounts-positions-by-sentiment');
        Route::get('/group-traded-lots-by-volume/{mt_account_ids}', 'ChartController@getAccountsTradedLotsByVolume')->name('charts.accounts-traded-lots-by-volume');
        Route::get('/group-most-traded-instruments/{mt_account_ids}', 'ChartController@getAccountsMostTradedInstrumentChart')->name('charts.accounts-most-traded-instruments');
        Route::get('/mt-groups-analytics', 'ChartController@getMtGroupsChart')->name('charts.mt-groups-analytics');
        Route::get('/countries-analytics', 'ChartController@getUserCountriesChart')->name('charts.countries-analytics');
        Route::get('/contacts', 'ChartController@getContactsRateChart')->name('charts.contacts');
        Route::get('/reports/{id}', 'ChartController@getReportEmailChart')->name('charts.reports');
        Route::get('/commissions-chart/{login_id}/{interval?}', 'ChartController@getAgentCommissionsChart')->name('charts.commissions');
        Route::get('/transactions/{login}', 'ChartController@getUserTransactionsChart')->name('charts.transactions');
        Route::get('/tickets', 'ChartController@getTicketsChart')->name('charts.tickets');
        Route::get('/tickets-categories', 'ChartController@getTicketsByCategoryChart')->name('charts.tickets-categories');
        Route::get('/tickets-rates', 'ChartController@getTicketsByRateChart')->name('charts.tickets-rates');
        Route::get('/market-reports-requests', 'ChartController@getMarketReportRequestChart')->name('charts.market-reports-requests');
        Route::get('/market-reports-language-requests', 'ChartController@getMarketReportLanguageRequestChart')->name('charts.market-reports-language-requests');
        Route::get('/market-reports-instrument-requests', 'ChartController@getMarketReportInstrumentRequestChart')->name('charts.market-reports-instrument-requests');
    });

    Route::group([
        'prefix' => 'summary-report',
        'as' => 'summary-report.',
        'controller' => DepositsAndWithdrawalsSummaryController::class,
    ], function () {
        Route::get('stats', 'stats')->name('stats');
        Route::get('transactions-per-month', 'transactionsPerMonth')->name('transactions-per-month');
        Route::get('net-deposit-per-entity-monthly', 'netDepositPerEntityMonthly')->name('net-deposit-per-entity-monthly');
        Route::get('net-deposit-per-entity', 'netDepositPerEntity')->name('net-deposit-per-entity');
        Route::get('transactions-percentage', 'transactionPercentage')->name('transaction-percentage');
        Route::get('net-deposit-per-month', 'netDepositPerMonth')->name('net-deposit-per-month');
        Route::get('transactions-per-client', 'transactionsPerClient')->name('transactions-per-client');
        Route::get('transactions-per-account-manager', 'transactionsPerAccountManager')->name('transactions-per-account-manager');
    });

    Route::get('/get-provinces-by-country-code', 'ProvinceController@getProvincesByCountryCode')->name('get-provinces-by-country-code');
    Route::post('/store-mt-password', 'UserMtAccountController@storeMtPassword')->name('store-mt-password');
    Route::get('/get-retention-kpi-data', 'DashboardController@retentionKpi')->name('retention-kpi');
    Route::get('/get-acquisition-kpi-data', 'DashboardController@acquisitionKpi')->name('acquisition-kpi');
    Route::get('/get-retention-kpi', 'RetentionReportController@getRetentionKpi')->name('get-retention-kpi');
    Route::get('/get-acquisition-daily-kpi', 'AcquisitionReportController@getAcquisitionDailyKpi')->name('get-retention-daily-kpi');
    Route::get('/get-acquisition-monthly-kpi', 'AcquisitionReportController@getAcquisitionMonthlyKpi')->name('get-retention-monthly-kpi');
    Route::post('/store-app-watch-list', 'WatchListController@storeWatchListApplications')->name('store-app-watch-list');
    Route::post('/get-app-watch-list-ids', 'WatchListController@getWatchListAppIds')->name('get-app-watch-list-ids');
    Route::post('/store-mt-account-watch-list', 'WatchListController@storeWatchListMtAccounts')->name('store-mt-account-watch-list');
    Route::post('/get-mt-account-watch-list-ids', 'WatchListController@getWatchListMtAccountIds')->name('get-mt-account-watch-list-ids');
    Route::get('/get-reminder-details', 'ContactReminderController@getReminderDetails')->name('get-reminder-details');
    Route::get('/get-others-reminder-details', 'ContactReminderController@getOthersReminderDetails')->name('get-others-reminder-details');
    Route::get('/get-instruments', 'InstrumentController@getInstruments')->name('get-instruments');
    Route::get('/get-instruments-having-categories', 'InstrumentController@getInstrumentsHavingCategories')->name('get-instruments-having-categories');
    Route::post('/calculate-dynamic-leverage', 'DynamicLeverageCalculatorController@calculate')->name('calculate-dynamic-leverage');
    Route::get('/get-payment-accounts', 'PaymentGatewayController@getPaymentAccounts')->name('get-payment-accounts');
    Route::post('/get-payment-name', 'PaymentGatewayController@getPaymentSlugs')->name('get-payment-name');
    Route::post('/get-payment-with-currency', 'PaymentGatewayController@getPaymentSlugsWithCurrency')->name('get-payment-currencies');
    Route::post('/get-mobile-providers', 'PaymentGatewayController@getMobileProviders')->name('get-mobile-providers');
    Route::post('/get-banks-name', 'PaymentGatewayController@getBanksName')->name('get-banks-name');
    Route::post('/get-help2pay-currencies', 'PaymentGatewayController@getHelp2PayCurrencies')->name('get-help2pay-currencies');
    Route::post('/get-cellulant-currencies', 'PaymentGatewayController@getCellulantCurrencies')->name('get-cellulant-currencies');
    Route::post('/get-crypto-coins-data', 'PaymentGatewayController@getCryptoCoinsData')->name('get-crypto-coins-data');
    Route::post('/get-thunderx-instant-currencies', 'PaymentGatewayController@getThunderxInstantCurrencies')->name('get-thunderx-instant-currencies');
    Route::get('/get-question-answers', 'AsicAnswerController@getQuestionAnswers')->name('get-question-answers');
    Route::get('/get-questions', 'AsicAnswerController@getQuestions')->name('get-questions');
    Route::get('/get-answers', 'AsicAnswerController@getAnswers')->name('get-answers');
    Route::post('/get-app-type-name', 'ApplicationController@getAppType')->name('get-app-type-name');
    Route::post('/get-referral-code', 'ApplicationController@getReferralCode')->name('get-referral-code');
    Route::post('/get-referral-applications', 'ApplicationController@getReferralApplications')->name('get-referral-applications');
    Route::post('/get-group-specs', 'UserMtAccountController@getGroupSpecs')->name('get-group-specs');
    Route::post('/get-group-configurations', 'UserMtAccountController@getGroupConfigurations')->name('get-group-leverages');
    Route::post('/get-groups', 'UserMtAccountController@getTradingGroups')->name('get-groups');
    Route::post('/get-company-type', 'CompanyTypeController@getCompanyType')->name('get-company-type');
    Route::post('/get-my-groups', 'MtAccountManagementController@getMyTradingGroups')->name('get-my-groups');
    Route::post('/get-platform-account', 'MtAccountManagementController@getAccountPlatform')->name('get-platform-account');
    Route::post('/exchange-rate', 'UserTransactionController@geAjaxExchangeRate')->name('ajax.exchange-rate');
    Route::get('/theme-mode', 'ProfileController@storeThemeMode')->name('store-theme-mode');
    Route::post('/get-transfer-currency', 'UserTransactionController@getTransferCurrency')->name('get-transfer-currency');
    Route::post('/get-transfer-mt-recipients', 'UserTransactionController@getTransferMtRecipients')->name('get-transfer-mt-recipients');
    Route::post('/get-transfer-user-recipients', 'UserTransactionController@getTransferUserRecipients')->name('get-transfer-user-recipients');
    Route::post('/get-key-email', 'ApplicationController@getKeyEmail')->name('get-key-email');
    Route::post('/get-account-types', 'OfferAccountTypeController@getAccountTypes')->name('get-account-types');
    Route::post('/get-leverage', 'RequestManagementController@getLeverage')->name('admin-get-leverage');
    Route::post('/get-user-attached-mam-account', 'UserRequestsController@getUserAttachedMamAccount')->name('get-user-attached-mam-account');
    Route::post('/get-user-login-mam-accounts', 'RequestManagementController@getUserLoginMamAccounts')->name('get-user-login-mam-accounts');
    Route::post('/add-ticket-tags', 'TicketTagController@storeUserTicketTags')->name('add-ticket-tags');
    Route::get('/get-user-payment-gateways-with-details/{id}', 'TransactionManagementController@getUserPaymentGatewaysWithDetails')->name('user-payment-gateways');
    Route::get('/get-user-accounts-with-wallet/{id}', 'TransactionManagementController@getUserAccountsWithWallet')->name('user-accounts-with-wallet');
    Route::get('/get-user-account-currency/{user_id}', 'TransactionManagementController@getUserAccountCurrency')->name('user-account-currency');
    Route::get('/get-user-accounts-with-currency/{id}/{user_id}', 'TransactionManagementController@getUserAccountsWithCurrency')->name('user-payment-account-number');
    Route::get('/get-email-transaction-type', 'TransactionManagementController@getEmailTransactionType')->name('get-email-transaction-type');
    Route::get('/check-iban', 'TransactionManagementController@checkIbanInformation')->name('check-ibant');
    Route::get('/check-swift', 'TransactionManagementController@checkSwiftInformation')->name('check-swift');
    Route::post('/calculate-transaction-values', 'TransactionManagementController@getCalculatedValues')->name('calculate-transaction-values');
    Route::get('/mark-tx-as-done/{id}/{status}', 'TransactionManagementController@markProcessingAsDone')->name('mark-tx-as-done');
    Route::post('/store-archive-app', 'ApplicationStatusTagController@storeArchiveTags')->name('store-archive-tags');
    Route::post('/store-disable-app', 'ApplicationStatusTagController@storeDisableTags')->name('store-disable-tags');
    Route::get('/get-email-order-type', 'OrderManagementController@getEmailOrderType')->name('get-email-order-type');
    Route::get('/get-email-ticket-subject', 'TicketManagementController@getEmailTicketSubject')->name('get-email-ticket-subject');
    Route::get('/get-order-user-details/{id}', 'OrderManagementController@getUserOrderDetails')->name('get-user-order-details');
    Route::get('/get-email-tags', 'EmailTagController@getEmailTags')->name('get-email-tags');
    Route::post('/get-button-body', 'UserMtAccountController@getButtonBody')->name('get-button-body');
    Route::post('/store-license-confirmation', 'NewLicenseConfirmationController@storeConfirmation')->name('store-new-license-confirmation');
    Route::get('/get-daily-risk-kpi', 'RiskKpiController@getDailyRiskKpi')->name('get-daily-risk-kpi');
    Route::get('/get-weekly-risk-kpi', 'RiskKpiController@getWeeklyRiskKpi')->name('get-weekly-risk-kpi');
    Route::get('/get-monthly-risk-kpi', 'RiskKpiController@getMonthlyRiskKpi')->name('get-monthly-risk-kpi');
    Route::get('/get-mt-groups-list', 'MtGroupController@getMtGroupsList')->name('get-mt_groups-list');
    Route::get('/get-mt-groups-list-by-agent', 'MtGroupController@getMtGroupsListByAgent')->name('get-mt-groups-list-by-agent');
    Route::get('/get-mt-groups-list-per-currency', 'MtGroupController@getMtGroupsListPerCurrency')->name('get-mt_groups-list-per-currency');
    Route::post('/bulk-assign', 'MigrationSalesApplicationController@getBulkAssignUsersData')->name('bulk-assign-users');
    Route::get('/get-scenario-details', 'AppOfferController@getScenarioDetails')->name('scenario-details');
    Route::get('/get-app-offer-scenario-groups', 'AppOfferController@getAppOfferScenarioGroups')->name('app-offer-scenario-groups');
    Route::get('/get-daily-product-kpi', 'RiskKpiController@getDailyProductKpi')->name('get-daily-product-kpi');
    Route::get('/get-weekly-product-kpi', 'RiskKpiController@getWeeklyProductKpi')->name('get-weekly-product-kpi');
    Route::get('/get-monthly-product-kpi', 'RiskKpiController@getMonthlyProductKpi')->name('get-monthly-product-kpi');
    Route::get('/get-symbols', 'SymbolController@getSymbols')->name('get-symbols');
    Route::get('/deposit-and-withdrawal-volumes', 'ChartController@getDepositAndWithdrawalVolumes')->name('charts.deposit-and-withdrawal-volumes');
    Route::get('/deposits-transactions', 'ChartController@depositTransactions')->name('charts.deposits-transactions');
    Route::get('/deposit-attempts', 'ChartController@depositAttempts')->name('charts.deposit-attempts');
    Route::get('/user-promotions-groups', 'UserPromotionController@getGroups')->name('user-promotions-groups');
    Route::get('/get-similar-applications/{applicationId}', 'ApplicationManagementController@getSimilarApplications')->name('get-similar-applications');
    Route::get('/client-summary/{applicationId}', 'ApplicationController@getClientSummary')->name('client-summary');
    Route::get('/check-email', 'UserController@exchangeCheckEmail')->name('check-email');
    Route::get('/get-users', 'UserController@getUsers')->name('get-users');
    Route::get('/get-applications', 'UserController@getApplications')->name('get-applications');
    Route::get('/get-account-form-versions', 'UserController@getAccountFormVersions')->name('get-account-form-versions');
    Route::post('/store-account-form-acceptance', 'AcceptNewAccountFormVersionController')->name('store-account-form-acceptance');
    Route::get('/get-map-data', 'DashboardController@getMapData')->name('get-map-data');
    Route::get('/get-transaction-types/{user_id}', 'UserTransactionController@getTransactionTypes')->name('get-transaction-types');
    Route::post('/change-stop-out-level', 'InternalEventsController@storeChangeStopOutLevel')->name('change-stop-out-level');
    Route::post('/subscribe-global-ramadan-campaign', 'InternalEventsController@subscribeGlobalRamadanCampaign')->name('subscribe-global-ramadan-campaign');
    Route::get('/get-user-internal-events/{applicationId}', 'InternalEventsController@getInternalEvents')->name('get-user-internal-events');
    Route::get('/get-user-aml-results/{applicationId}', 'AmlReportController@getAmlResults')->name('get-user-aml-results');

    Route::get('/get-symbols-by-name', 'GenericApiController@getSymbolsPluckNameAndId')->name('get-symbols-by-name');
    Route::get('/get-agents-by-name', 'GenericApiController@getAgentsPluckNameAndId')->name('get-agents-by-name');
    Route::get('/get-mt-accounts-by-server-id/{server_id}', 'GenericApiController@getMtAccountsByServerId')->name('get-mt-accounts-by-server-id');
    Route::get('/get-clients-by-agent-id/{id}', 'GenericApiController@getClientByAgentIdPluckNameAndId')->name('get-clients-by-agent-id');
    Route::get('/get-groups-by-type/{type?}', 'GenericApiController@getGroupsByTypeIdPluckNameAndId')->name('get-groups-by-type');
    Route::get('/get-model-viewers-results/{model}/{id}', 'GenericApiController@getModelViewersResults')->name('get-model-viewers-results');
});

// group middleware auth
Route::group(['middleware' => 'auth'], function () {
    // 2FA Enable/Disable
    Route::post('/enable-2fa', [TwoFactorController::class, 'enableUser2FA'])->name('enable-2fa');
    Route::post('/enable-sms-otp', [TwoFactorController::class, 'enableUserSmsOTP'])->name('enable-sms-otp');
    Route::post('/enable-email-otp', [TwoFactorController::class, 'enableUserEmailOTP'])->name('enable-email-otp');
    Route::post('/disable-2fa', [TwoFactorController::class, 'disableUser2FA'])->name('disable-2fa');
    // 2FA Verification
    Route::post('/verify-2fa', [TwoFactorController::class, 'verifyUserAppOtp'])->name('verify-2fa');
    Route::post('/send-otp', [TwoFactorController::class, 'sendUserOtp'])->name('send-otp');
    Route::post('/verify-sms-otp', [TwoFactorController::class, 'verifyUserSmsOtp'])->name('verify-sms-otp');
    Route::post('/verify-email-otp', [TwoFactorController::class, 'verifyUserEmailOtp'])->name('verify-email-otp');
    // 2FA Device Management
    Route::post('/update-2fa-device', [TwoFactorController::class, 'updateUser2FADevice'])->name('update-2fa-device');
    Route::post('/remove-2fa-device', [TwoFactorController::class, 'removeUser2FADevice'])->name('remove-2fa-device');
    Route::get('/current-2fa-devices', [TwoFactorController::class, 'currentUser2FADevices'])->name('current-2fa-devices');
    Route::middleware(['throttle:3,1'])->group(function () {
        Route::get('/resend-verify-otp-code', [TwoFactorController::class, 'resendOtpCode'])->name('resend-verify-otp-code');
    });
    Route::post('/expo-dubai/skip', [IngotApiController::class, 'skipExpoDubai'])->name('expo-dubai-skip');
    Route::post('/expo-dubai/close', [IngotApiController::class, 'closeExpoDubai'])->name('expo-dubai-close');
    Route::post('/kenya-seminar/skip', [IngotApiController::class, 'skipKenyaSeminar'])->name('kenya-seminar-skip');
    Route::post('/kenya-seminar/close', [IngotApiController::class, 'closeKenyaSeminar'])->name('kenya-seminar-close');
    Route::get('/generate-trading-central-url', [MarketAnalysisController::class, 'tradingCentralTokenApi']);
});
