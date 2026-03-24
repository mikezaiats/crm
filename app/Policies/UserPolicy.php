<?php

namespace App\Policies;

use App\Enums\AccountFormVersionStatus;
use App\Enums\OrderTypesEnum;
use App\Enums\UserPreferencesKeysEnum;
use App\Models\AffiliateWebsite;
use App\Models\Application;
use App\Models\AppOffer;
use App\Models\AppType;
use App\Models\Exchanger;
use App\Models\IbOffer;
use App\Models\IbOfferScenario;
use App\Models\InternalEvent;
use App\Models\InternalRequest;
use App\Models\MtAccount;
use App\Models\MtAgentRestriction;
use App\Models\MtCampaignParticipant;
use App\Models\MtGroup;
use App\Models\MtGroupShared;
use App\Models\NewLicenseConfirmation;
use App\Models\OfferScenario;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\PaymentGateway;
use App\Models\Promotion;
use App\Models\Role;
use App\Models\TemporaryAssignedLead;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\TutorialVideo;
use App\Models\User;
use App\Models\Webinar;
use Carbon\Carbon;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    private $roles;

    private $ignoredAppTypes = [];

    private $ignoredCountries = [];

    public function __construct()
    {
        $this->ignoredAppTypes = ['agent', 'agent-corporate', 'referral', 'affiliate', 'corporate'];

        $this->ignoredCountries = ['VN', 'IR', 'TR'];
    }

    public function show_whatsapp_icon_for_client(User $user)
    {
        return ($this->access_global_regulation($user)
            || $this->access_uae_regulation($user))
            && $user->application?->getAccountManager()?->conversAccount?->phone_number;
    }

    public function show_whatsapp_icon_for_account_manager(User $user, Application $clientApp)
    {
        return $user->application?->conversAccount?->phone_number && $clientApp->mainUser->phone;
    }

    // DETERMINE IF THE USER IN UAE REGULATION
    public function access_uae_regulation(User $user)
    {
        return $this->access_client_account($user) && $user->application?->affiliateWebsite?->iso == 'uae';
    }

    // DETERMINE IF THE USER IN JSC REGULATION TO DISPLAY EXTRA FIELDS
    public function access_jsc_regulation(User $user)
    {
        return $this->access_client_account($user) && $user->application?->affiliateWebsite?->iso == 'jo';
    }

    // DETERMINE IF THE USER IN JSC REGULATION TO DISPLAY EXTRA FIELDS
    public function access_asic_regulation(User $user)
    {
        return $this->access_client_account($user) && $user->application?->affiliateWebsite?->iso == 'au';
    }

    // DETERMINE IF THE USER IN JSC REGULATION TO DISPLAY EXTRA FIELDS
    public function access_sv_regulation(User $user)
    {
        return $this->access_client_account($user) && $user->application?->affiliateWebsite?->iso == 'sv';
    }

    public function access_global_regulation(User $user)
    {
        return $this->access_client_account($user) && $user->application?->affiliateWebsite?->iso == 'global';
    }

    public function access_africa_regulation(User $user)
    {
        return $this->access_client_account($user) && $user->application?->affiliateWebsite?->iso == 'africa';
    }

    public function access_cyprus_regulation(User $user)
    {
        return $this->access_client_account($user) && $user->application?->affiliateWebsite?->iso == 'cyprus';
    }

    public function access_none_cyprus_regulation(User $user)
    {
        return $this->access_client_account($user) && $user->application?->affiliateWebsite?->iso != 'cyprus';
    }

    // DETERMINE WHETHER THE APPLICATION CAN TRANSFER FUND TO ANOTHER ACCOUNTS
    // THE USER CAN ACCESS TRANSFER FUND PAGE IF IT ALLOWED FROM THEIR IB OR HAS MORE THAN 1 ACCOUNT
    // OR USER UNDER IB
    public function access_transfer_account(User $user)
    {
        $minAccount = 0;
        if (!$this->access_app_wallet($user)) {
            $minAccount = 1;
        }

        return !$this->suspended_application($user) && $this->access_client_account($user)
            && ($this->has_real_mt_account($user) > $minAccount || $this->is_under_partner($user));
    }

    // CHECK IF THE USER IS OR UNDER AGENT
    public function is_under_partner(User $user)
    {
        // load missing
        $user->loadMissing([
            'application.appType',
            'application.appRelation.parentApplication.appType',
        ]);

        if (in_array($user->application?->appType?->name, AppType::$partnerAppTypes)
            || (in_array($user->application?->appRelation?->parentApplication?->appType?->name, AppType::$partnerAppTypes))
        ) {
            return true;
        }
    }

    public function mobile_deposit_semi_approved(User $user)
    {
        $application = $user->application;

        // if not a mobile user, skip this rule
        if (!has_mobile_eligibility()) {
            return false;
        }

        // Application completed (level 1) and approved (level 1) — can deposit up to 10,000
        // user has uploaded the documents only and documents are approved
        if ($application->completed == '1' && $application->approved == '1') {
            return true;
        }

        return false;
    }

    // DETERMINE IF USER APPLICATION IS APPROVED OR PRE-APPROVED
    public function pre_approved_account(User $user)
    {
        return $this->access_pre_approved($user)
            && (
                // if client completed the application
                ($user->application?->completed == Application::COMPLETED
                // or partner completes the profile info
                || (in_array($user->role->name, MtGroup::AGENT_ACCOUNT_TYPES) && $user->application?->completed == '1'))
                && $user->application?->approved == '1'
            );
    }

    // DETERMINE WHETHER THE APPLICATION CAN FUND ACCOUNT (DEPOSIT).
    // THE USER CAN DEPOSIT IF APPROVED / PRE-APPROVED OR HAS WALLET OR DOESN'T HAS A WALLET BUT THEY HAS MT ACCOUNT
    public function access_deposit_account(User $user)
    {
        // not suspended app & in client roles
        $status = !$this->suspended_application($user) && $this->access_client_account($user)
            // has e-wallet or mt wallet
            && ($this->access_app_wallet($user) || (!$this->access_app_wallet($user) && $this->has_real_mt_account($user)))
            // client approved or pre-approved or direct deposit
            && ($this->approved_account($user) || $this->pre_approved_account($user) || $this->access_direct_deposit($user));

        if (!$status) {
            return false;
        }

        // check if mobile
        if (has_mobile_eligibility()) {
            return $this->semi_approved_account($user);
        }

        return $status;
    }

    // for mobile users, once the user uploads the documents and gets documents,
    // the application will be semi-approved
    private function semi_approved_account(User $user)
    {
        return $user->application?->completed >= 1 && $user->application?->approved >= 1;
    }

    // DETERMINE WHETHER THE APPLICATION RESTRICTED TO DEPOSIT AN AMOUNT.
    // THE USER CAN ACCESS DEPOSIT PAGES IF IT ALLOWED FROM THEIR IB
    public function auth_deposit(User $user)
    {
        if ($this->access_deposit_account($user)) {
            return MtAgentRestriction::isAuthorized('deposit', $user)['authorized'];
        }

        return false;
    }

    // DETERMINE WHETHER THE APPLICATION CAN FUND ACCOUNT (WITHDRAW).
    // USER CAN WITHDRAW FROM THEIR ACCOUNT IF THEY HAS AN APPROVED APPLICATION
    public function access_withdraw_account(User $user)
    {
        $policy =
            !$this->suspended_application($user) && !$this->disabledWithdraw($user) &&
            $this->approved_account($user) &&
            $this->access_client_account($user) &&
            (
                $this->access_app_wallet($user) ||
                (
                    !$this->access_app_wallet($user) &&
                    $this->has_real_mt_account($user)
                )
            );

        return $policy;
    }

    private function has_approved_compliance_review(User $user)
    {
        return $user->orders()
        ->whereRelation('orderType', 'key', 'compliance_review')
        ->where('status', '1')
        ->exists();
    }

    public function access_affiliate_withdrawal(User $user)
    {
        $policy = !$this->suspended_application($user)
            && ($this->access_client_account($user)
                && $this->approved_account($user))
            && ($this->financial_info($user));

        return $policy;
    }

    public function withdraw_exceptions($user)
    {
        if (!$user->relationLoaded('country')) {
            $user->loadMissing('country');
        }

        if (!$user->relationLoaded('role')) {
            $user->loadMissing('role');
        }

        if ($user->country->country_code != 'PK'
            && !in_array($user->role->name, Role::$agent_roles)
            && !$this->access_jsc_regulation($user)
            && !$this->user_has_wallet_balance($user)
        ) {
            return true;
        }

        return false;
    }

    // DETERMINE WHETHER THE APPLICATION RESTRICTED TO WITHDRAWAL AN AMOUNT.
    // THE USER CAN ACCESS WITHDRAWAL PAGES IF APPROVED & ALLOWED FROM THEIR IB
    public function auth_withdrawal_restriction(User $user): bool
    {
        $policy = true;
        if ($this->access_withdraw_account($user)) {
            $policy = $policy && MtAgentRestriction::isAuthorized('withdraw', $user)['authorized'];
        }

        return $policy;
    }

    // DETERMINE WHETHER THE APPLICATION RESTRICTED TO WITHDRAW.
    // THE USER CAN'T WITHDRAWAL IF HAVE CHANGE PROFILE INFORMATION ORDER AND APPROVED FOR 24 HOURS
    public function auth_withdraw_profile_update_restriction(User $user): bool
    {
        $fieldsToCheck = ['email', 'last_name', 'first_name', 'phone'];

        $orders = Order::query()
            ->where('application_id', $user->application_id)
            ->where('status', Order::STATUS_APPROVED) // current order status
            ->where('updated_at', '>=', now()->subDay()) // we dont have executed_at with orders
            ->whereRelation('orderType', 'key', 'update_profile_information')
            ->whereHas('temporaryData', function ($q) use ($fieldsToCheck) {
                $q->where(function ($s) use ($fieldsToCheck) {
                    foreach ($fieldsToCheck as $field) {
                        $s->orWhereNotNull("new->$field");
                    }
                });
            })
            ->with([
                'firstOrderLog.executedBy.application.appType:id,name'
            ])
            ->get();

        $hasRecentProfileUpdate = false;

        foreach ($orders as $order) {
            $firstApprovedLog = $order->firstOrderLog;

            if (!in_array($firstApprovedLog?->executedBy?->application?->appType?->name, ['employee', 'admin'])) {
                $hasRecentProfileUpdate = true;

                break;
            }
        }

        if ($hasRecentProfileUpdate) {
            return false;
        }

        // Check for recent password change (user changed their own password)
        $hasRecentPasswordChange = Order::query()
            ->where('application_id', $user->application_id)
            ->where('status', Order::STATUS_APPROVED)
            ->where('created_at', '>=', now()->subDay())
            ->whereRelation('orderType', 'key', OrderTypesEnum::UPDATE_USER_PASSWORD->value)
            ->exists();

        if ($hasRecentPasswordChange) {
            return false;
        }

        return true;
    }

    public function auth_withdrawal(User $user): bool
    {
        $policy = true;

        # check if he is :
        # under JSC Or Africa
        # then check if he has an approved compliance review.
        if ($this->access_jsc_regulation($user) || $this->access_africa_regulation($user)) {
            $policy = $this->has_approved_compliance_review($user);
        }

        return $policy;
    }

    // CHECK IF THE USER IS OR UNDER REFERRAL
    public function is_under_referral(User $user)
    {
        $user->loadMissing([
            'application.appType',
            'application.appRelation.parentApplication.appType',
        ]);

        if ($user->application?->appType?->name == 'referral'
            || $user->application?->appRelation?->parentApplication?->appType?->name == 'referral'
        ) {
            return true;
        }
    }

    // DETERMINE WHETHER THE APPLICATION RESTRICTED TO TRANSFER AN AMOUNT.
    // THE USER CAN ACCESS TRANSFER FUND PAGE IF IT ALLOWED FROM THEIR IB
    public function auth_fund_transfer(User $user, $mt_group_id)
    {
        if ($this->access_transfer_account($user)) {
            return MtAgentRestriction::isAuthorized('fund_transfer', $user, ['mt_group' => $mt_group_id])['authorized'];
        }

        return false;
    }

    // DETERMINE IF THE APPLICATIONS CAN USE A WALLET ON THE WEBSITE
    // THE USER CAN USE A WALLET IF ITS OPEN TO THEIR ENTITY
    public function auth_wallet(User $user)
    {
        $user->loadMissing('application.affiliateWebsite');

        $affWebsiteName = $user->application?->affiliateWebsite->name ?? null;
        $hasWalletConfig = site_config('ingot_wallet', $affWebsiteName);

        return $hasWalletConfig && $hasWalletConfig == 'yes';
    }

    public function access_mt_statistics(User $user)
    {
        $user->loadMissing('application.affiliateWebsite');

        $affWebsiteName = $user->application?->affiliateWebsite->name ?? null;
        $hasWalletConfig = site_config('mt_statistics', $affWebsiteName);

        return $hasWalletConfig && $hasWalletConfig == 'yes';
    }

    public function access_copy_trading(User $user)
    {
        $user->loadMissing('application.affiliateWebsite');

        $affWebsiteName = $user->application?->affiliateWebsite->name ?? null;
        $hasWalletConfig = site_config('copy_trading', $affWebsiteName);

        return $hasWalletConfig && $hasWalletConfig == 'true';
    }

    // DETERMINE WHETHER THE APPLICATION RESTRICTED TO OPEN A TRADING ACCOUNT
    // THE USER CAN ACCESS OPEN A TRADING ACCOUNT PAGES CAN OPEN AN ACCOUNT & ALLOWED FROM THEIR IB
    public function auth_open_trading_account(User $user)
    {
        return !$this->suspended_application($user) && $this->access_open_trading_account($user);
    }

    // DETERMINE IF THE USER ABLE TO OPEN A TRADING ACCOUNT
    // THE USER WILL ABLE TO OPEN AN AN ACCOUNT IF THEIR ACCOUNT IS APPROVED/PRE-APPROVED OR CAN ACCESS DIRECT DEPOSIT
    public function access_open_trading_account(User $user)
    {
        return $this->approved_account($user)
            || $this->pre_approved_account($user) || $this->access_direct_deposit($user);
    }

    // direct_fund
    // direct_mt_fund
    // app_pre_approved

    // DETERMINE IF THE USER CAN DIRECT DEPOSIT BEFORE APPROVE THEIR ACCOUNT
    public function access_direct_deposit(User $user)
    {
        $affWebsiteName = $user->application?->affiliateWebsite->name ?? null;
        $directDepositConfig = site_config('direct_fund', $affWebsiteName);

        return $directDepositConfig && $directDepositConfig == 'yes';
    }

    // deposit to metatrader account directly without wallet or app wallet
    public function access_direct_to_metatrader(User $user)
    {
        $affWebsiteName = $user->application?->affiliateWebsite->name ?? null;
        $directMtDepositConfig = site_config('direct_mt_fund', $affWebsiteName);

        $hasDirectMtDeposit = $directMtDepositConfig && $directMtDepositConfig == 'true';

        return $hasDirectMtDeposit || (!$this->access_app_wallet($user) && !$this->access_mt_wallet($user));
    }

    // DETERMINE IF USER APPLICATION IS APPROVED OR PRE-APPROVED
    public function access_pre_approved(User $user)
    {
        $affWebsiteName = $user->application?->affiliateWebsite->name ?? null;
        $preApprovedConfig = site_config('app_pre_approved', $affWebsiteName);

        return $preApprovedConfig && $preApprovedConfig == 'yes';
    }

    // DETERMINE IF THE APPLICATION HAS A CORPORATE APPLICATION
    public function access_corporate_account(User $user)
    {
        $user->loadMissing('application.appType');

        return in_array($user->application?->appType?->name, AppType::$corporateAppTypes);
    }

    // DETERMINE IF THE APPLICATION HAS A AFFILIATE APPLICATION
    public function access_affiliate_account(User $user)
    {
        $user->loadMissing('application.appType');

        return $user->application?->appType?->name == 'affiliate';
    }

    public function access_cellxpert_app(User $user)
    {
        if ($user->isTest()) {
            return false;
        }

        $user->loadMissing('application.affiliateWebsite');

        $affWebsiteName = $user->application?->affiliateWebsite->name ?? null;
        $hasCellxpertConfig = site_config('cellxpert_app', $affWebsiteName);

        return ($hasCellxpertConfig && $hasCellxpertConfig == 'true');
    }

    public function has_cellxpert_app(User $user)
    {
        $user->loadMissing('application.cellxpertApplication');

        return $this->access_cellxpert_app($user) && $user->application?->cellxpertApplication;
    }

    // DETERMINE WHETHER THE AGENTS CAN ACCESS TO FILL OUT THEIR OFFERS
    // THE AGENTS CAN FILL OUT THEIR OFFERS IF THEY COMPLETED THEIR PERSONAL INFORMATION AND DOCUMENTS
    public function access_agent_offer(User $user)
    {
        $app_offer = AppOffer::query()
            ->where('application_id', $user->application_id)
            ->where('status', '<>', AppOffer::STATUS_INCOMPLETE)
            ->exists();

        if ($app_offer) {
            return true;
        }

        $user->loadMissing('application');

        return $this->access_agent_account($user)
            && $user->application?->approved > 0
            && $user->application?->completed > 0;
    }

    // DETERMINE WHETHER THE AGENTS CAN ACCESS COMMISSION PROFIT REPORT
    public function access_commission_profit_report(User $user)
    {
        $user->loadMissing('application');

        return $this->access_agent_account($user)
            && $user->application?->approved > 0
            && $user->application?->completed > 0
            && AppOffer::query()->where('application_id', $user->application_id)->where('status', AppOffer::STATUS_APPROVED)->count() > 0;
    }

    // DETERMINE WHETHER THE USER ROLES CAN ACCESS CLIENT WALLET IN PORTAL
    public function access_app_wallet(User $user)
    {
        return !blank($user->application?->mainAppWallet);
    }

    public function access_mt_wallet(User $user)
    {
        return $user->application?->mtAccount()->whereHas('mtGroup', function ($g) {
            $g->where('account_type', 'wallet');
        })->count();
    }

    // DETERMINE WHETHER THE USER ROLES CAN ACCESS CLIENT MENU IN TRADING HUB.
    // THE USER CAN ACCESS CLIENT MENU THEIR ROLE IS AGENT OR CLIENT
    public function access_client_account(User $user)
    {
        return in_array($user->role->name, Role::$client_roles);
    }

    public function access_whitelabel_account(User $user)
    {
        return in_array($user->role->name, Role::$whitelabel_roles);
    }

    public function access_employee_account(User $user)
    {
        return !in_array($user->role->name, Role::$client_roles);
    }

    public function access_agent_account(User $user)
    {
        return in_array($user->role->name, Role::$agent_roles);
    }

    // DETERMINE WHETHER THE USER ROLES CAN ACCESS ACCOUNT MANAGER MENU IN TRADING HUB.
    // THE USER CAN ACCESS CLIENT MENU THEIR ROLE IS SALES OR TELESALES OR CS
    public function access_account_manager_account(User $user)
    {
        return in_array($user->role->name, Role::$account_manager_roles);
    }

    // DETERMINE WHETHER THE USER CAN ACCESS THE LIVE CHAT AFTER REGISTER
    // THE USER WILL ABLE TO ACCESS THE LIVE CHAT IF THEIR ACCOUNT NOT APPROVED
    public function access_live_chat(User $user)
    {
        return $this->access_client_account($user) && (!$this->approved_account($user) || $this->suspended_application($user));
    }

    public function completed_account(User $user)
    {
        return $user->application?->completed == Application::COMPLETED;
    }

    // DETERMINE IF THE ACCOUNT HAS BEEN APPROVED
    public function approved_account(User $user)
    {
        return $user->application?->approved == Application::APPROVED;
    }

    // DETERMINE WHETHER USER IS COMPLETED THE APPLICATION
    public function complete_account(User $user)
    {
        // status not in 2 and -1
        return !$this->approved_account($user) && !$this->rejected_account($user);
    }

    // DETERMINE IF THE ACCOUNT HAS BEEN REJECTED
    public function rejected_account(User $user)
    {
        return $user->application?->approved == '-1';
    }

    // DETERMINE IF THE APPLICATION HAS DISABLED WITHDRAWALS
    public function disabledWithdraw(User $user)
    {
        $disabledAutomation = $user->application?->disableApplicationFeature()->whereHas('disableType', function ($t) {
            $t->where('key', 'disable_withdraw');
        })->orderBy('created_at', 'desc')->first();

        // Disable Automation
        if ($disabledAutomation && $disabledAutomation->active) {
            return true;
        }

        return false;
    }

    // DETERMINE WHETHER THE APPLICATION CAN ACCESS AFFILIATE LINKS.
    // THE USER CAN TRANSFER A FUND WHEN THEY HAVE A REAL ACCOUNT.
    public function access_affiliate_links(User $user)
    {
        $user_role = $user->role->name;
        if (in_array($user_role, Role::$agent_roles)) {
            $cellxpert_app = $this->has_cellxpert_app($user);

            $dedicated_groups = MtGroup::query()->where('account_type', 'real')->whereHas('mtAccount', function ($m) use ($user) {
                $m->where('application_id', $user->application_id);
            })->count();

            $shared_groups = MtGroupShared::query()
            ->where('application_id', $user->application_id)
            ->orWhereHas('mtAccount', function ($a) use ($user) {
                $a->where('application_id', $user->application_id);
            })->count();

            $app_offers = AppOffer::query()->where('application_id', $user->application_id)->where('status', AppOffer::STATUS_APPROVED)->count();

            return (!$cellxpert_app && ($dedicated_groups || $shared_groups || $app_offers));
        } elseif ($user->application?->appType?->name == 'employee'
            && $user->application?->referral_hash
            && $user->application?->affiliateWebsite?->iso != 'cyprus') {
            return true;
        }
    }

    public function access_partner_user_management(User $user)
    {
        return $this->access_affiliate_links($user) || $this->has_cellxpert_app($user);
    }

    public function freeze_withdrawals_after_last_deposit(User $user)
    {
        $affWebsiteName = $user->application?->affiliateWebsite->name ?? null;
        $directDepositConfig = site_config('freeze_withdrawals', $affWebsiteName);
        $lastDeposit = $user->application?->lastDeposit;

        if ($lastDeposit) {
            $lastDepositDate = $lastDeposit->created_at;
            $now = now();
            $diff = $now->diffInHours($lastDepositDate);

            if ($diff < 24) {
                $lastDeposit = false;
            } else {
                $lastDeposit = true;
            }
        }

        return $directDepositConfig && $directDepositConfig == 'yes' && $lastDeposit === false;
    }

    // DETERMINE WHETHER THE APPLICATION HAS META TRADER ACCOUNT REAL OR AGENT
    public function has_real_mt_account(User $user)
    {
        return $user->application?->realWithWalletMtAccounts->count();
    }

    public function is_deposit(User $user)
    {
        return $user->application?->firstDeposit || $user->application?->hasMtDeposits();
    }

    public function access_request_mam_attach(User $user)
    {
        return MtAccount::getAvailableParentMamMtAccounts($user)->isNotEmpty()
            && MtAccount::getUserRealMtAccountsNotInAttach()->isNotEmpty();
    }

    public function access_request_mam_detach(User $user)
    {
        return $user->application?->mtAccount()->whereHas('mtAccountAccountAttach', function ($q) {
            $q->where('status', '1');
        })->count();
    }

    // the user can asl fpr a new PAMM/MAM if only
    // - has an MT4 agent account
    // - has move than 3 active real mt accounts
    public function access_request_mam_pamm(User $user)
    {
        return $this->access_sv_regulation($user)
            && $this->access_agent_account($user)
            && $user->application?->mtAccount()->whereHas('mtGroup', function ($g) {
                $g->whereHas('tradingPlatform', function ($t) {
                    $t->where('name', 'mt4');
                })->whereIn('account_type', MtGroup::AGENT_ACCOUNT_TYPES);
            })->activeAccount()->count()

            && MtAccount::query()->whereHas('mtGroup', function ($g) {
                $g->where('account_type', 'real');
            })->whereHas('application', function ($a) use ($user) {
                $a->whereHas('appRelation', function ($p) use ($user) {
                    $p->where('parent_app_id', $user->application_id);
                });
            })->count() >= 3;
    }

    // DETERMINE WHETHER THE USER CAN REQUEST A CUSTOM REPORT
    // THE USER WILL ABLE TO REQUEST A CUSTOM REPORT IF ONLY HAS DEPOSITED AN AMOUNT MOVE THAT US$ 100
    // AND TOTAL ORDERS IS BELLOW 9
    public function access_request_report(User $user)
    {
        return $user->application?->totalTransactions(['deposit', 'deposit_correction']) >= 100
            && Order::query()->status(Order::STATUS_PENDING)->whereHas('orderType', function ($t) {
                $t->where('key', 'request_new_report');
            })->count() < 9;
    }

    public function access_webinar(User $user)
    {
        return true;

        if ($user->application?->affiliateWebsite) {
            return Webinar::whereHas('webinarRegulationEntities', function ($q) use ($user) {
                $q->where('entity_id', $user->application?->affiliateWebsite->regulation_entity_id);
            })->where('status', '1')->count() >= 1;
        }
    }

    public function access_platform_tutorial(User $user)
    {
        $affiliate_website_id = AffiliateWebsite::query()->where('name', host_name())->value('id');

        return TutorialVideo::whereJsonContains('websites', (string) $affiliate_website_id)->count() > 0;
    }

    public function suspended_application(User $user)
    {
        return $user->application?->suspendedApplication;
    }

    public function not_verified(User $user)
    {
        return $user->application?->approved != 2;
    }

    public function access_application_verification_bonus(User $user)
    {
        if (is_local_env()) {
            return (!in_array(date('N'), [6, 7]) || (in_array(date('N'), [5]) && date('H:i') < '22:50'))
                && $this->access_jsc_regulation($user) &&
                $user->orders()->where('status', Order::STATUS_PENDING)->whereHas('orderType', function ($o) {
                    $o->where('key', 'application_verification');
                })->whereHas('user.userExtra', function ($u) {
                    $u->where('trading_on_behalf', '0');
                })->whereHas('user.application.appType', function ($type) {
                    $type->where('name', '!=', 'corporate');
                })->whereDoesntHave('user.transactions', function ($trans) {
                    $trans->whereHas('transactionType', function ($t) {
                        $t->key('bonus');
                    })->status('1');
                })->exists();
        }
    }

    public function financial_info(User $user)
    {
        return !$user->application?->appPaymentBank()->whereHas('application')->count()
            && !$user->application?->appPaymentGateway()->whereHas('application')->count();
    }

    public function access_crm_market_report(User $user)
    {
        //no need for it while enabled on jo/au ,access_client_account middleware already applied on route group
        return ($this->access_sv_regulation($user) && $this->access_client_account($user)) || !$this->access_client_account($user);
    }

    public function access_offers(User $user)
    {
        return AppOffer::query()
            ->where('application_id', $user->application_id)
            ->where('status', '<>', AppOffer::STATUS_INCOMPLETE)
            ->exists() || $user->application?->ibOffer()->exists() && $user->application?->hasActiveIbOfferOrder();
    }

    public function ready_offer(User $user, $id)
    {
        return AppOffer::find($id)->IbOfferScenarioDetails()->exists();
    }

    public function edit_offer_scenario(User $user, OfferScenario $scenario)
    {
        return !IbOfferScenario::query()->where('offer_scenario_id', $scenario->id)->whereHas('appOffer', function ($offer) {
            $offer->where('status', '>', AppOffer::STATUS_INCOMPLETE);
        })->exists();
    }

    public function access_account_manager_widget(User $user)
    {
        $user->loadMissing([
            'application.appRelation.followerApplication.mainUser',
            'application.appRelation.closerApplication.mainUser',
        ]);

        $appRelation = $user->application?->appRelation;
        $accountManagers = [
            $appRelation?->followerApplication?->mainUser,
            $appRelation?->closerApplication?->mainUser
        ];

        foreach ($accountManagers as $manager) {
            if ($manager) {
                $sales = user_preferences(
                    key: UserPreferencesKeysEnum::SALES,
                    user: $manager
                );

                if (blank($sales)) {
                    continue;
                }

                if (in_array(UserPreferencesKeysEnum::DISPLAY_ACCOUNT_MANAGER_WIDGET->value, $sales)) {
                    return true;
                }
            }
        }

        return false;
    }

    public function access_receive_team_notifications(User $user)
    {
        $sales = user_preferences(
            key: UserPreferencesKeysEnum::SALES,
            user: $user
        );

        if (blank($sales)) {
            return false;
        }

        if (in_array(UserPreferencesKeysEnum::RECEIVE_TEAM_NOTIFICATIONS->value, $sales)) {
            return true;
        }

        return false;
    }

    public function confirm_new_license(User $user): bool
    {
        return $user->can(['access-global-regulation', 'access-user-account'])
            && Carbon::parse($user->created_at)->lt('2022-06-23')
            && !session()->has('original_user_id')
            && !NewLicenseConfirmation::query()->whereBelongsTo($user)->exists();
    }

    public function withdraw_payment($user, $key): bool
    {
        $payment_gateway = PaymentGateway::query()->where('name', $key)->first();

        $deposits = Transaction::query()
            ->where('user_id', $user->id)
            ->where('status', Transaction::STATUS_APPROVED)
            ->whereHas('paymentGateway', function ($q) use ($key) {
                $q->where('name', $key);
            })->count();

        return $deposits && $payment_gateway->allow_withdraw == '0';
    }

    public function change_app_general_settings(User $user): bool
    {
        return in_array($user->role->name, array_merge(Role::$admin_role, Role::$customer_services));
    }

    public function change_mt_group_settings(User $user): bool
    {
        return in_array($user->role->name, array_merge(Role::$admin_role, ['mg-customer-service', 'sr-customer-service']));
    }

    public function access_cpa_program(?User $user)
    {
        if ($this->is_cpa_program_enabled($user)) {
            if (!$user) {
                return true;
            } elseif ($user && in_array($user->role->name, Role::$client_roles)) {
                return !in_array($user->application?->appType?->name, $this->ignoredAppTypes)
                && !in_array($user->country?->country_code, $this->ignoredCountries);
            }
        }
    }

    public function join_cpa_program(User $user)
    {
        // Check if the user doesn't have partnership lead or has a rejected order.
        $partnership_lead = $user->partnershipLead;

        $has_rejected_order = $user->orders()
            ->whereHas('orderType', function ($q) {
                $q->where('key', 'join_partnership_program');
            })->latest('id')?->value('status') == '-1';

        return !$partnership_lead
            || ($partnership_lead && $partnership_lead->status == '-1')
            || ($has_rejected_order && $partnership_lead->status != '0');
    }

    public function is_cpa_program_enabled(?User $user)
    {
        $user->loadMissing('application.affiliateWebsite');

        $affWebsiteName = $user->application?->affiliateWebsite?->name ?? null;
        $cpaProgramConfig = site_config('cpa_program', $affWebsiteName);

        return $cpaProgramConfig && $cpaProgramConfig == 'yes';
    }

    public function view_vacation_requests(User $user)
    {
        if (!$user->relationLoaded('role')) {
            $user->loadMissing('role');
        }

        return $user->role->is_manager;
    }

    public function is_cs_kpi_audit(User $user): bool
    {
        if (!$user->relationLoaded('role')) {
            $user->loadMissing('role');
        }

        return in_array($user->role->name, array_merge(
            Role::$customer_services,
            Role::$admin_role,
            Role::$audit_roles
        ));
    }

    public function request_vacation(User $user)
    {
        $vacation_request_order_id = OrderType::query()->where('key', 'vacation_request')->value('id');
        if ($vacation_request_order_id) {
            $request_enabled_to_role = InternalRequest::where('role_id', $user->role?->id)
                ->where('order_type_id', $vacation_request_order_id)
                ->where('status', InternalRequest::STATUS_ENABLED)
                ->exists();

            $in_vacation = TemporaryAssignedLead::query()->where('from_id', $user->application_id)->activeVacation()->exists();
            if ($request_enabled_to_role && !$in_vacation) {
                return true;
            }
        }
    }

    public function view_my_requests(User $user)
    {
        $vacation_request_order_id = OrderType::query()->where('key', 'vacation_request')->value('id');
        if ($vacation_request_order_id) {
            return Order::query()->where('order_type_id', $vacation_request_order_id)->where('user_id', $user->id)->exists();
        }
    }

    public function admin_access(User $user): bool
    {
        return $user->isAdmin();
    }

    public function risk_timeframe(User $user): bool
    {
        if (!$user->relationLoaded('role')) {
            $user->loadMissing('role');
        }

        return in_array($user->role?->name, array_merge(Role::$risk_roles));
    }

    public function is_payment(User $user): bool
    {
        if (!$user->relationLoaded('role')) {
            $user->loadMissing('role');
        }

        return in_array($user->role->name, array_merge(Role::$payment_analysis_roles, Role::$admin_role));
    }

    public function approved_completed(User $user): bool
    {
        if (!$user->relationLoaded('application')) {
            $user->loadMissing('application');
        }

        return $user->application?->approved >= 1 && $user->application?->completed >= 1;
    }

    public function payment_timeframe(User $user): bool
    {
        if (!$user->relationLoaded('role')) {
            $user->loadMissing('role');
        }

        return in_array($user->role?->name, array_merge(Role::$payment_analysis_roles));
    }

    // DETERMINE WHETHER THE APPLICATION HAS A BALANCE IN HIS/HER WALLET
    private function user_has_wallet_balance(User $user)
    {
        $user->loadMissing('application.mainAppWallet');

        return $this->access_app_wallet($user) && $user->application?->mainAppWallet->balance > 0;
    }

    public function agent_have_ib_offer(User $user, $application_id)
    {
        $application = Application::query()->where('id', $application_id)->first()?->appRelation?->parentApplication?->id;

        if ($application) {
            return IbOffer::query()->whereHas('application', function ($app) use ($application) {
                $app->where('id', $application);
            })->exists();
        } else {
            return false;
        }
    }

    public function offer_disabled(User $user, $app_offer_id)
    {
        $app_offer = AppOffer::query()->findOrFail($app_offer_id);

        if (!$user->relationLoaded('role')) {
            $user->loadMissing('role');
        }

        $is_role_allowed_to_update = in_array($user->role->name, ['partnership-product', 'data-analytics', 'admin']);

        $can_edit = $user?->can('edit-app_offer');

        return in_array($app_offer->status, [AppOffer::STATUS_APPROVED, AppOffer::STATUS_PENDING]) && !$is_role_allowed_to_update && !$can_edit;
    }

    public function has_un_rated_ticket(User $user)
    {
        $closed_status = array_search('closed', Ticket::$statuses);

        // check if user has closed un rated ticket after specific date
        return $user->tickets()
            ->whereDate('created_at', '>=', Ticket::RATE_TRACK_START_DATE)
            ->whereDoesntHave('ticketRate')
            ->where('status', (string) $closed_status)
            ->count() > 0;
    }

    public function show_held_amount(User $user)
    {
        $payment_roles = array_filter(Role::$payment_analysis_roles, function ($val) {
            return $val != 'jr-payment-analyst';
        });

        if (!$user->relationLoaded('role')) {
            $user->loadMissing('role');
        }

        return in_array($user->role?->name, [...$payment_roles, ...Role::$admin_role]);
    }

    public function persian_acquisition_role(User $user)
    {
        return in_array($user->role?->name, ['persian-acquisition']);
    }

    public function persian_retention_role(User $user)
    {
        return in_array($user->role?->name, ['persian-retention']);
    }

    public function persian_kpis(User $user)
    {
        return in_array($user->role?->name, ['sales-manager']);
    }

    public function access_user_promotions(User $user)
    {
        return Promotion::getAvailablePromotionsPerApp()?->count();
    }

    public function show_risk_flags(User $user): bool
    {
        if (!$user->relationLoaded('role')) {
            $user->loadMissing('role');
        }

        return in_array($user->role->name, array_merge(Role::$risk_roles, Role::$admin_role));
    }

    public function exchanger_agent(User $user): bool
    {
        return in_array($user->role->name, Role::$agent_roles) && Exchanger::query()->where('application_id', $user->application_id)->exists();
    }

    public function australian_client(User $user)
    {
        return in_array($user->country?->country_code, ['AU']);
    }

    public function access_mt_groups_activity_logs(User $user): bool
    {
        return $user->can('view-activity_log') || in_array($user->role->name, [
            'mg-customer-service',
            'sr-customer-service',
        ]);
    }

    // can deposit
    // has access to Generate eFAWATEERcom Bill
    // has access to eFAWATEERcom
    public function access_create_ef_bill_number(User $user, Application $application): bool
    {
        $user_entity_id = $application->affiliate_website_id;
        $user_country_id = $application->mainUser->country_id;

        $slug = 'e-fawateercom';
        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->firstOrFail();
        $payment_websites = json_decode($paymentGateway->websites, true);
        $payment_countries = json_decode($paymentGateway->countries, true);

        $access_entity = in_array($user_entity_id, $payment_websites);

        $access_country = in_array($user_country_id, $payment_countries);

        return  $user->can('generate-bill-number-temporary_fund') &&
            $application->mainUser->can('auth-deposit') &&
            $access_entity &&
            $access_country;
    }

    public function access_security_preferences(User $user)
    {
        $access_user_account = $this->access_client_account($user);
        // if user and approved and completed
        // if not user (employee, etc)
        // already has 2fa enabled

        return (($access_user_account && $this->approved_completed($user)) || !$access_user_account) || $user?->twoFactorDevices?->count() > 0;
    }

    public function accept_new_account_form_versions(User $user)
    {
        $acceptedAccountFormVersions =
            !session()->has('original_user_id') &&
            $user->acceptedAccountFormVersions()
            ->where('language', locale())
            ->where('status', AccountFormVersionStatus::Released)
            ->wherePivotNull('accepted_at')
            ->exists();

        return $acceptedAccountFormVersions;
    }

    // DETERMINE WHETHER ACCOUNT HAS BEEN COMPLETED STEP 2 (First name , Last name , Date of Birth , Citizenship , Country code , Mobile , Wallet currency)
    public function complete_second_step_form(User $user)
    {
        // if not client role
        if (!in_array($user->role->name, Role::$client_roles)) {
            return false;
        }

        // if user sign the legal docs , but still in jobs
        if (session()->has('step_two_completed') && session()->get('step_two_completed') === true) {
            return false;
        }

        // if already signed the legal docs
        if ($user->userExtra?->legal_docs_signed_at) {
            return false;
        }

        return true;
    }

    public function change_stop_out_level(User $user)
    {
        // 1. Check if user belongs to 'jo' ISO (JSC entity)
        $isJscEntity = $user->application?->affiliateWebsite?->iso === 'jo';
        if (!$isJscEntity) {
            return false;
        }

        // 2. Check if no stop out change event exists
        $hasNotRespondedToEvent = !$user->application?->stopOutEvent;
        if (!$hasNotRespondedToEvent) {
            return false;
        }

        // 3. Check if user has any MT account in predefined groups
        $eligibleGroupNames = array_merge(InternalEvent::CHANGE_STOP_OUT_ELIGIBLE_GROUPS_MANUAL, array_keys(InternalEvent::CHANGE_STOP_OUT_ELIGIBLE_GROUPS_AUTOMATIC));
        $hasEligibleGroups = $user->application?->realMtAccount()
            ->whereHas('mtGroup', function ($mtGroup) use ($eligibleGroupNames) {
                $mtGroup->whereIn('name', $eligibleGroupNames);
            })
            ->exists();

        return $hasEligibleGroups;
    }

    public function accept_account_manager_call_request(User $user, $email)
    {
        if (strpos($email, 'ingotbrokers') !== false) {
            return true;
        }

        return false;
    }

    public function auth_open_demo_account(User $user)
    {
        $profileStrength = json_decode($user->application?->profile_strength, true);
        if ($user->application?->affiliateWebsite?->iso == 'au'
            && $user->application?->isRejected()
            && (isset($profileStrength['target_market_determination'])
            && in_array($profileStrength['target_market_determination'], [0, '0'], true))
        ) {
            return false;
        }

        return true;
    }

    public function is_account_manager(User $user): bool
    {
        if (!$user->relationLoaded('role')) {
            $user->loadMissing('role');
        }

        return $user->application?->appType?->name == AppType::EMPLOYEE;
    }

    public function access_newsletter(User $user): bool
    {
        return site_config('show_newsletter') === 'true';
    }

    public function access_social_media_links(User $user): bool
    {
        return $user->canAny([
            'access-global-regulation',
            'access-jsc-regulation',
            'access-africa-regulation'
        ]);
    }

    public function confirm_partnership_registration(User $user): bool
    {
        if (!$user->userTermConfirmation && in_array($user->application?->appType?->name, AppType::$agentAppTypes)) {
            return true;
        }

        return false;
    }

    public function confirm_referral_regulation(User $user): bool
    {
        if (!$user->userTermConfirmation && $user->application?->appType?->name == 'referral') {
            return true;
        }

        return false;
    }

    public function confirm_cpa_regulation(User $user): bool
    {
        if (!$user->userTermConfirmation && $user->application?->appType?->name == 'affiliate') {
            return true;
        }

        return false;
    }

    public function subscribe_global_ramadan_campaign(User $user): bool
    {
        $ramadanDates = ramadan_dates();

        $now = Carbon::now();

        $hasNotRespondedToEvent = !$user->application?->subscribeGlobalRamadanCampaign;

        if (!$hasNotRespondedToEvent) {
            return false;
        }

        if ($now->lt(Carbon::parse($ramadanDates['start_date']))) {
            return false;
        }

        if ($now->gt(Carbon::parse($ramadanDates['end_date']))) {
            return false;
        }

        if ($user->application?->affiliateWebsite?->iso !== 'global') {
            return false;
        }

        if (in_array($user->country_id, array_keys(MtCampaignParticipant::notEligibleCountriesForGlobalRamadanCampaign()))) {
            return false;
        }

        $hasMtAccount = $user->application->mtAccount()->exists();

        // if no mt account => eligible
        if (!$hasMtAccount) {
            return true;
        }

        // if has mt account but NOT Kurdistan allocation => eligible
        $hasMtAccountInKurdistan = $user->application->mtAccount()
            ->whereHas('mtGroup.mtGroupAllocation', function ($q) {
                $q->whereIn('name', ['FSA Kurdistan Welcoming Bonus', 'FSA IB Kurdistan USD']);
            })
            ->exists();

        return !$hasMtAccountInKurdistan;
    }

    public function risk_warning_cyprus(User $user): bool
    {
        if ($user?->userExtra?->show_knowledge_score == '1' && $user?->userExtra?->score_docs_signed_at == null) {
            return true;
        }

       return false;
    }

    public function marginal_pass_cyprus(User $user): bool
    {
        if ($user?->userExtra?->show_marginal_pass == '1' && $user?->userExtra?->score_docs_signed_at == null) {
            return true;
        }

       return false;
    }
}
