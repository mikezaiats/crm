<?php

namespace App\Providers;

use App\Models\MtGroup;
use App\Models\RegulationEntity;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /*
     * TODO
     * What is the policies array key ?
     * */
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        User::class => 'App\Policies\UserPolicy',
        RegulationEntity::class => 'App\Policies\DomainPolicy',
        MtGroup::class => 'App\Policies\GroupPolicy',
        Transaction::class => 'App\Policies\TransactionPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        # DEFINE APPLICATION AND USER POLICY / BUSINESS PROCESS
        Gate::define('complete-step-two-form', 'App\Policies\UserPolicy@complete_second_step_form');
        Gate::define('change-stop-out-level', 'App\Policies\UserPolicy@change_stop_out_level');
        Gate::define('subscribe-global-ramadan-campaign', 'App\Policies\UserPolicy@subscribe_global_ramadan_campaign');
        Gate::define('approved-account', 'App\Policies\UserPolicy@approved_account');
        Gate::define('completed-account', 'App\Policies\UserPolicy@completed_account');
        Gate::define('pre-approved-account', 'App\Policies\UserPolicy@pre_approved_account');
        Gate::define('rejected-account', 'App\Policies\UserPolicy@rejected_account');
        Gate::define('complete-account', 'App\Policies\UserPolicy@complete_account');
        Gate::define('has-real-mt-account', 'App\Policies\UserPolicy@has_real_mt_account');
        Gate::define('has-cellxpert-app', 'App\Policies\UserPolicy@has_cellxpert_app');
        Gate::define('is-deposit', 'App\Policies\UserPolicy@is_deposit');
        Gate::define('direct-deposit-account', 'App\Policies\UserPolicy@access_direct_deposit');
        Gate::define('direct-deposit-mt', 'App\Policies\UserPolicy@access_direct_to_metatrader');
        Gate::define('is-under-agent', 'App\Policies\UserPolicy@is_under_partner');
        Gate::define('not-verified', 'App\Policies\UserPolicy@not_verified');
        Gate::define('access-live-chat', 'App\Policies\UserPolicy@access_live_chat');
        Gate::define('access-user-account', 'App\Policies\UserPolicy@access_client_account');
        Gate::define('access-employee-account', 'App\Policies\UserPolicy@access_employee_account');
        Gate::define('access-whitelabel-account', 'App\Policies\UserPolicy@access_whitelabel_account');
        Gate::define('access-agent-account', 'App\Policies\UserPolicy@access_agent_account');
        Gate::define('access-commission-profit-report', 'App\Policies\UserPolicy@access_commission_profit_report');
        Gate::define('access-account-manager-account', 'App\Policies\UserPolicy@access_account_manager_account');
        Gate::define('access-corporate-account', 'App\Policies\UserPolicy@access_corporate_account');
        Gate::define('access-affiliate-account', 'App\Policies\UserPolicy@access_affiliate_account');
        Gate::define('access-cellxpert-app', 'App\Policies\UserPolicy@access_cellxpert_app');
        Gate::define('access-affiliate-withdrawal', 'App\Policies\UserPolicy@access_affiliate_withdrawal');
        Gate::define('access-affiliate-links', 'App\Policies\UserPolicy@access_affiliate_links');
        Gate::define('access-agent-offer', 'App\Policies\UserPolicy@access_agent_offer');
        Gate::define('access-app-wallet', 'App\Policies\UserPolicy@access_app_wallet');
        Gate::define('access-mt-wallet', 'App\Policies\UserPolicy@access_mt_wallet');
        Gate::define('access-deposit-account', 'App\Policies\UserPolicy@access_deposit_account');
        Gate::define('access-withdraw-account', 'App\Policies\UserPolicy@access_withdraw_account');
        Gate::define('access-withdraw-exceptions', 'App\Policies\UserPolicy@withdraw_exceptions');
        Gate::define('access-transfer-account', 'App\Policies\UserPolicy@access_transfer_account');
        Gate::define('access-jsc-regulation', 'App\Policies\UserPolicy@access_jsc_regulation');
        Gate::define('access-asic-regulation', 'App\Policies\UserPolicy@access_asic_regulation');
        Gate::define('access-uae-regulation', 'App\Policies\UserPolicy@access_uae_regulation');
        Gate::define('access-sv-regulation', 'App\Policies\UserPolicy@access_sv_regulation');
        Gate::define('access-global-regulation', 'App\Policies\UserPolicy@access_global_regulation');
        Gate::define('access-africa-regulation', 'App\Policies\UserPolicy@access_africa_regulation');
        Gate::define('access-cyprus-regulation', 'App\Policies\UserPolicy@access_cyprus_regulation');
        Gate::define('access-none-cyprus-regulation', 'App\Policies\UserPolicy@access_none_cyprus_regulation');
        Gate::define('access-webinar', 'App\Policies\UserPolicy@access_webinar');
        Gate::define('access-newsletter', 'App\Policies\UserPolicy@access_newsletter');
        Gate::define('access-update-leverage', 'App\Policies\GroupPolicy@access_update_leverage');
        Gate::define('access-account-manager-widget', 'App\Policies\UserPolicy@access_account_manager_widget');
        Gate::define('access-receive-team-notifications', 'App\Policies\UserPolicy@access_receive_team_notifications');
        Gate::define('access-partner-user-management', 'App\Policies\UserPolicy@access_partner_user_management');
        Gate::define('has-un-rated-ticket', 'App\Policies\UserPolicy@has_un_rated_ticket');
        Gate::define('show-held-amount', 'App\Policies\UserPolicy@show_held_amount');
        Gate::define('auth-deposit', 'App\Policies\UserPolicy@auth_deposit');
        Gate::define('mobile-semi-approved', 'App\Policies\UserPolicy@mobile_deposit_semi_approved');
        Gate::define('auth-withdrawal-restriction', 'App\Policies\UserPolicy@auth_withdrawal_restriction');
        Gate::define('auth-withdraw-after-profile-update-restriction', 'App\Policies\UserPolicy@auth_withdraw_profile_update_restriction');
        Gate::define('auth-withdrawal', 'App\Policies\UserPolicy@auth_withdrawal');
        Gate::define('auth-open-trading-account', 'App\Policies\UserPolicy@auth_open_trading_account');
        Gate::define('auth-open-demo-account', 'App\Policies\UserPolicy@auth_open_demo_account');
        Gate::define('auth-fund-transfer', 'App\Policies\UserPolicy@auth_fund_transfer');
        Gate::define('auth-wallet', 'App\Policies\UserPolicy@auth_wallet');
        Gate::define('confirm-new-license', 'App\Policies\UserPolicy@confirm_new_license');
        Gate::define('access-cpa-program', 'App\Policies\UserPolicy@access_cpa_program');
        Gate::define('cpa-program-enabled', 'App\Policies\UserPolicy@is_cpa_program_enabled');
        Gate::define('join-cpa-program', 'App\Policies\UserPolicy@join_cpa_program');
        Gate::define('cancel-transaction', 'App\Policies\TransactionPolicy@cancel_transaction');
        Gate::define('edit-financial', 'App\Policies\FinancialInformationPolicy@edit_financial_information');
        Gate::define('delete-financial', 'App\Policies\FinancialInformationPolicy@delete_financial_information');
        Gate::define('access-asic-domain', 'App\Policies\DomainPolicy@access_asic_domain');
        Gate::define('access-jsc-domain', 'App\Policies\DomainPolicy@access_jsc_domain');
        Gate::define('access-sv-domain', 'App\Policies\DomainPolicy@access_sv_domain');
        Gate::define('access-glb-domain', 'App\Policies\DomainPolicy@access_global_domain');
        Gate::define('access-sv-au-domains', 'App\Policies\DomainPolicy@access_sv_au_domains');
        Gate::define('access-sv-au-glb-domains', 'App\Policies\DomainPolicy@access_sv_au_glb_domains');
        Gate::define('access-jsc-glb-domains', 'App\Policies\DomainPolicy@access_jsc_glb_domains');
        Gate::define('access-africa-domain', 'App\Policies\DomainPolicy@access_africa_domain');
        Gate::define('access-cyprus-domain', 'App\Policies\DomainPolicy@access_cyprus_domain');
        Gate::define('access-request-mam-attach', 'App\Policies\UserPolicy@access_request_mam_attach');
        Gate::define('access-request-mam-detach', 'App\Policies\UserPolicy@access_request_mam_detach');
        Gate::define('access-request-report', 'App\Policies\UserPolicy@access_request_report');
        Gate::define('access-request-mam-pamm', 'App\Policies\UserPolicy@access_request_mam_pamm');
        Gate::define('access-platform-tutorial', 'App\Policies\UserPolicy@access_platform_tutorial');
        Gate::define('access-application-verification-bonus', 'App\Policies\UserPolicy@access_application_verification_bonus');
        Gate::define('access-crm-market-report', 'App\Policies\UserPolicy@access_crm_market_report');
        Gate::define('access-offers', 'App\Policies\UserPolicy@access_offers');
        Gate::define('access-social-media-links', 'App\Policies\UserPolicy@access_social_media_links');
        Gate::define('edit-offer-scenario', 'App\Policies\UserPolicy@edit_offer_scenario');
        Gate::define('ready-offer', 'App\Policies\UserPolicy@ready_offer');
        Gate::define('withdraw-payment', 'App\Policies\UserPolicy@withdraw_payment');
        Gate::define('change-app-general-settings', 'App\Policies\UserPolicy@change_app_general_settings');
        Gate::define('change-group-settings', 'App\Policies\UserPolicy@change_mt_group_settings');
        Gate::define('view-vacation-requests', 'App\Policies\UserPolicy@view_vacation_requests');
        Gate::define('request-vacation', 'App\Policies\UserPolicy@request_vacation');
        Gate::define('view-my-requests', 'App\Policies\UserPolicy@view_my_requests');
        Gate::define('admin-access', 'App\Policies\UserPolicy@admin_access');
        Gate::define('view-risk-timeframe', 'App\Policies\UserPolicy@risk_timeframe');
        Gate::define('view-payment-timeframe', 'App\Policies\UserPolicy@payment_timeframe');
        Gate::define('approved-completed', 'App\Policies\UserPolicy@approved_completed');
        Gate::define('agent-have-ib-offer', 'App\Policies\UserPolicy@agent_have_ib_offer');
        Gate::define('offer-disabled', 'App\Policies\UserPolicy@offer_disabled');
        Gate::define('is-cs-kpi-audit', 'App\Policies\UserPolicy@is_cs_kpi_audit');
        Gate::define('access-copy-trading', 'App\Policies\UserPolicy@access_copy_trading');
        Gate::define('access-mt-statistics', 'App\Policies\UserPolicy@access_mt_statistics');
        Gate::define('persian-acquisition-role', 'App\Policies\UserPolicy@persian_acquisition_role');
        Gate::define('persian-retention-role', 'App\Policies\UserPolicy@persian_retention_role');
        Gate::define('persian-kpis', 'App\Policies\UserPolicy@persian_kpis');
        Gate::define('access-user-promotions', 'App\Policies\UserPolicy@access_user_promotions');
        Gate::define('show-risk-flags', 'App\Policies\UserPolicy@show_risk_flags');
        Gate::define('is-payment', 'App\Policies\UserPolicy@is_payment');
        Gate::define('is-exchanger-agent', 'App\Policies\UserPolicy@exchanger_agent');
        Gate::define('is-australian-client', 'App\Policies\UserPolicy@australian_client');
        Gate::define('access-mt-groups-activity-logs', 'App\Policies\UserPolicy@access_mt_groups_activity_logs');
        Gate::define('access-create-bill-number', 'App\Policies\UserPolicy@access_create_ef_bill_number');
        Gate::define('access-security-preferences', 'App\Policies\UserPolicy@access_security_preferences');
        Gate::define('freeze-withdrawals-after-last-deposit', 'App\Policies\UserPolicy@freeze_withdrawals_after_last_deposit');
        Gate::define('accept-new-account-form-versions', 'App\Policies\UserPolicy@accept_new_account_form_versions');
        Gate::define('accept-account-manager-call-request', 'App\Policies\UserPolicy@accept_account_manager_call_request');
        Gate::define('is-account-manager', 'App\Policies\UserPolicy@is_account_manager');
        Gate::define('show-whatsapp-icon-for-client', 'App\Policies\UserPolicy@show_whatsapp_icon_for_client');
        Gate::define('show-whatsapp-icon-for-account-manager', 'App\Policies\UserPolicy@show_whatsapp_icon_for_account_manager');
        Gate::define('confirm-partnership-registration', 'App\Policies\UserPolicy@confirm_partnership_registration');
        Gate::define('confirm-cpa-regulation', 'App\Policies\UserPolicy@confirm_cpa_regulation');
        Gate::define('confirm-referral-regulation', 'App\Policies\UserPolicy@confirm_referral_regulation');
        Gate::define('risk-warning-cyprus', 'App\Policies\UserPolicy@risk_warning_cyprus');
        Gate::define('marginal-pass-cyprus', 'App\Policies\UserPolicy@marginal_pass_cyprus');
    }
}
