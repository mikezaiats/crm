<?php

namespace App\Http\Controllers\Admin;

use App\Models\InternalEvent;
use App\Models\Order;
use App\Models\OrderType;
use stdClass;
use App\Models\Role;
use App\Models\User;
use App\Models\AppType;
use App\Models\Company;
use App\Models\Country;
use App\Models\MtGroup;
use App\Exports\PDF\PDF;
use App\Models\AppOffer;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\FlagType;
use App\Models\PageView;
use App\Models\Referral;
use App\Models\AppWallet;
use App\Models\Promotion;
use App\Models\WatchList;
use App\Rules\UniquePhone;
use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\AppRelation;
use App\Models\CallHistory;
use App\Models\CompanyType;
use App\Models\SalesTarget;
use App\Models\AsicQuestion;
use App\Models\UserDocument;
use Illuminate\Http\Request;
use App\Mail\RegisterWelcome;
use App\Models\MtGroupShared;
use App\Models\User2FADevice;
use App\Rules\StrongPassword;
use App\Enums\ApplicationEnum;
use App\Models\PaymentGateway;
use App\Rules\UnsignedInteger;
use App\Models\ContactReminder;
use App\Models\UserEligibility;
use Illuminate\Validation\Rule;
use App\Models\AffiliateWebsite;
use App\Models\AppClassification;
use App\Models\OpportunityOption;
use App\Jobs\ProcessDataExportJob;
use App\Libraries\Manaf\Customers;
use App\Models\ArchivedApplication;
use App\Models\DisabledApplication;
use App\Models\ReferralLinksConfig;
use App\Http\Controllers\Controller;
use App\Models\ApplicationStatusTag;
use App\Models\ClassificationOption;
use App\Models\SourceOfFundQuestion;
use App\Models\SuspendedApplication;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\MemberAddNewApplication;
use App\Providers\AppServiceProvider;
use App\Models\UserSourceOfFundAnswer;
use Illuminate\Support\Facades\Storage;
use App\Models\ApplicationMtAccountLimit;
use App\Jobs\RegisterWithLegalDocumentsJob;
use App\Models\Language;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\PaymentGatewayRepositoryInterface;
use App\Repositories\Interfaces\UserPreferenceRepositoryInterface;
use App\Repositories\Interfaces\TradingPlatformRepositoryInterface;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use Throwable;

class ApplicationManagementController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;

        $profile_strength = $app_watch_lists = $app_relation_ids = $user_actions = $app_statuses_filter = $opportunityOptions = [];

        $allowed_client_types_arr = AppType::$registrable;

        $role_settings = Role::setting($this->user) ?? [];

        $app_types = AppType::query();
        if ($role_settings && in_array('has_managed_roles', $role_settings)) {
            $allowed_client_types_arr[] = 'employee';
        }
        $app_types = $app_types->whereIn('name', $allowed_client_types_arr)->pluck('display_name', 'id')->toArray();

        $applications = Application::query()->userApplications();

        $app_statuses_filter = Application::APP_STATUSES_CRM_FILTER;

        if ($request->filled('deposit_from') || $request->filled('deposit_to')) {
            $applications->hasFirstDepositBetween(
                $request->get('deposit_from'),
                $request->get('deposit_to')
            );
        } elseif ($request->filled('has_deposited')) {
            // no need to run both conditions, because deposit date filter already filter the deposit transactions
            $applications->hasDeposit();
        }

        if ($request->filled('switched_to_agent') && $request->boolean('switched_to_agent')) {
            $applications->switchedToAgent(
                $request->get('switched_to_agent_from'),
                $request->get('switched_to_agent_to')
            );
        }

        if ($request->filled('from_app_date') || $request->filled('to_app_date')) {
            $applications->createdBetween(
                $request->get('from_app_date'),
                $request->get('to_app_date')
            );
        }

        if ($request->filled('from_disabled_date') || $request->filled('to_disabled_date')) {
            $applications->disabledBetween(
                $request->get('from_disabled_date'),
                $request->get('to_disabled_date')
            );
        }

        if ($request->has('regulation_entity')) {
            $applications->affiliateWebsite($request->get('regulation_entity'));
        }

        if ($request->has('referral_id')) {
            $applications->referralId($request->get('referral_id'));
        }

        if ($request->has('utm_source')) {
            $applications->whereHas('applicationUtmData', function ($q) use ($request) {
                $q->source($request->get('utm_source'));
            });
        }

        if ($request->has('utm_medium')) {
            $applications->whereHas('applicationUtmData', function ($q) use ($request) {
                $q->medium($request->get('utm_medium'));
            });
        }

        if ($request->has('utm_campaign')) {
            $applications->whereHas('applicationUtmData', function ($q) use ($request) {
                $q->campaign($request->get('utm_campaign'));
            });
        }

        if ($request->has('utm_term')) {
            $applications->whereHas('applicationUtmData', function ($q) use ($request) {
                $q->term($request->get('utm_term'));
            });
        }

        if ($request->has('is_test_user')) {
            $applications->whereHas('mainUser', function ($q) use ($request) {
                $q->isTest();
            });
        }

        if ($request->has('utm_content')) {
            $applications->whereHas('applicationUtmData', function ($q) use ($request) {
                $q->content($request->get('utm_content'));
            });
        }

        if ($request->has('app_available_group')) {
            $applications->appAvailableGroup($request->get('app_available_group'));
        }

        if ($request->has('has_more_5_trading')) {
            $applications->hasMoreThanFiveAccounts();
        }

        if ($request->has('has_mt4_account')) {
            $applications->hasMt4Accounts();
        }

        if ($request->has('has_mt5_account')) {
            $applications->hasMt5Accounts();
        }

        $app_types_selected = $request->get('app_type');
        if (!empty($app_types_selected)) {
            $applications->whereIn('app_type_id', (array) $app_types_selected);
        }

        if ($request->has('promotion_id')) {
            $promotion_id = $request->get('promotion_id');
            $applications->whereHas('applicationPromotion', function ($q) use ($promotion_id) {
                $q->where('promotion_id', $promotion_id);
            });
        }

        $app_role_selected = $request->get('app_role');
        if (!empty($app_role_selected)) {
            $applications->appRoles($app_role_selected);
        }

        if ($request->has('affiliate_website_id')) {
            $applications->where('affiliate_website_id', $request->get('affiliate_website_id'));
        }

        $app_status_selected = $request->get('app_status');
        if ($app_status_selected) {
            if (!empty($app_statuses_filter) && array_key_exists($app_status_selected, $app_statuses_filter)) {
                $filter = $app_statuses_filter[$app_status_selected];
                $applications->where($filter);
            }
        }

        if ($user->can('view-app_opportunity_option')) {
            $opportunityOptions = OpportunityOption::query()->translated()->get()->pluck('display_name', 'id');
            $opportunityOptions['not_contacted'] = trans('content.not_contacted');

            $app_rating_selected = $request->get('app_rating');
            if (!empty($app_rating_selected)) {
                if ($app_rating_selected == 'not_contacted') {
                    $applications->doesntHave('appOpportunityOption');
                } else {
                    $applications->whereHas('appOpportunityOption', function ($r) use ($app_rating_selected) {
                        $r->where('opportunity_option_id', $app_rating_selected);
                    });
                }
            }
        }

        $account_manager_selected = $request->get('account_manager');
        if (!empty($account_manager_selected)) {
            $applications->whereHas('appRelation', function ($c) use ($account_manager_selected) {
                $c->whereIn('parent_app_id', $account_manager_selected)
                    ->orWhereIn('follower_app_id', $account_manager_selected)
                    ->orWhereIn('closer_app_id', $account_manager_selected);
            });
        }

        $retention_manager_selected = $request->get('retention_manager');
        if (!empty($retention_manager_selected)) {
            $applications->whereHas('appRelation', function ($c) use ($retention_manager_selected) {
                $c->whereIn('follower_app_id', $retention_manager_selected);
            });
        }

        $acquisition_manager_selected = $request->get('acquisition_manager');
        if (!empty($acquisition_manager_selected)) {
            $applications->whereHas('appRelation', function ($c) use ($acquisition_manager_selected) {
                $c->whereIn('closer_app_id', $acquisition_manager_selected);
            });
        }

        if ($request->has('app_ids')) {
            $app_ids = $request->get('app_ids');
            $applications->identifierIds($app_ids);
        }

        if ($request->has('client_id')) {
            $client_id = $request->get('client_id');
            $applications->clientId($client_id);
        }

        if ($user->can('create-watch_list')) {
            $app_watch_lists = WatchList::query()->where('user_id', $user->id)->pluck('name', 'id')->toArray();

            $watch_list_id = $request->get('watch_list_id');
            if (!empty($watch_list_id)) {
                $user_watch_list_ids = array_keys($app_watch_lists);
                $applications->whereHas('watchListApplications', function ($l) use ($watch_list_id, $user_watch_list_ids) {
                    $l->where('watch_list_id', $watch_list_id)->whereIn('watch_list_id', $user_watch_list_ids);
                });
            }
        }

        if ($request->has('commission_system')) {
            $comm_v = $request->get('commission_system');
            if ($comm_v == '1') {
                $applications->whereHas('appAvailableOffer');
            } elseif ($comm_v == '-1') {
                $applications->whereDoesntHave('appAvailableOffer');
            }
        }

        if ($request->has('cellxpert_system')) {
            $cx_sys = $request->get('cellxpert_system');
            if ($cx_sys == '1') {
                $applications->whereHas('cellxpertApplication');
            } elseif ($cx_sys == '-1') {
                $applications->where(function ($c) {
                    $c->whereHas('appType', function ($t) {
                        $t->whereIn('name', AppType::$partnerAppTypes);
                    })->whereDoesntHave('cellxpertApplication');
                });
            }
        }

        if ($request->has('manaf_system')) {
            $manaf_sys = $request->get('manaf_system');
            if ($manaf_sys == '1') {
                $applications->whereHas('manafApplication');
            } elseif ($manaf_sys == '-1') {
                $applications->doesntHave('manafApplication');
            }
        }

        if ($request->has('referral_source')) {
            $applications->referralSource($request->get('referral_source'));
        }

        if ($request->has('name')) {
            $applications->name($request->get('name'));
        }

        if ($request->has('has_2fa_enabled')) {
            $applications->whereHas('mainUser.confirmedTwoFactorDevices');
        }

        if ($request->has('country')) {
            $applications->countryIds($request->get('country'));
        }

        if ($request->has('city')) {
            $applications->whereHas('user', function ($c) use ($request) {
                $c->city($request->get('city'));
            });
        }

        if ($request->has('address')) {
            $applications->whereHas('user', function ($c) use ($request) {
                $c->address($request->get('address'));
            });
        }

        if ($request->has('citizenship')) {
            $applications->citizenshipIds($request->get('citizenship'));
        }

        if ($request->has('financial_information')) {
            $applications->financialInfo($request->get('financial_information'));
        }

        if ($request->has('email')) {
            $applications->email($request->get('email'));
        }

        if ($request->has('phone')) {
            $applications->phone($request->get('phone'));
        }

        if ($request->has('cellxpert_id')) {
            $applications->cellxpertId($request->get('cellxpert_id'));
        }

        if ($request->has('mt_accounts')) {
            $applications->mtAccount($request->get('mt_accounts'));
        }

        if ($request->has('mobile_app_installed')) {
            $applications->mobileAppInstalled();
        }

        if ($request->has('doesnt_sign_docs')) {
            $applications->doesntSignLegalDocs();
        }

        if ($request->has('signed_pips_and_power_terms')) {
            $applications->signedPipsAndPowerTerms();
        }

        if ($request->has('signed_internal_event')) {
            $applications->singedInternalEvent($request->get('signed_internal_event'));
        }

        if ($request->has('device_token')) {
            $applications->whereHas('mainUser.mobileDevices', function ($u) use ($request) {
                $u->where('device_token', $request->get('device_token'));
            });
        }

        if ($request->has('assigned_to_disabled_manager')) {
            $applications->assignedToDisabledRelation();
        }

        if (!$request->hasAny(['email'])) {
            if ($request->has('application_status')) {
                $status = $request->get('application_status');
                if ($status == 'disabled') {
                    $applications->disabled();
                } elseif ($status == 'archived') {
                    $applications->archived();
                }
            }

            if ($request->has('duplicate')) {
                $applications->duplicated();
            }

            if ($request->has('suspended')) {
                $applications->whereHas('suspendedApplication');
            } else {
                $applications->whereDoesntHave('suspendedApplication');
            }

            if ($request->missing('application_status') || $request->get('application_status') == 'active') {
                $applications->whereDoesntHave('disabledApplication')->whereDoesntHave('archivedApplication');
            }
        }

        if ($request->has('not_assigned')) {
            $applications->doesntHave('appRelation');
        }

        if ($request->has('previously_rejected')) {
            $applications->previouslyRejected('previously_rejected');
        }

        if ($request->has('has_flagged')) {
            $applications->hasFlagged();
        }

        if ($request->has('has_comments')) {
            $applications->hasComments();
        }

        if ($request->has('min_deposit_amount')) {
            $applications->depositFrom($request->get('min_deposit_amount'));
        }

        if ($request->has('max_deposit_amount')) {
            $applications->depositTo($request->get('max_deposit_amount'));
        }

        if ($request->has('min_withdraw_amount')) {
            $applications->withdrawFrom($request->get('min_withdraw_amount'));
        }

        if ($request->has('max_withdraw_amount')) {
            $applications->withdrawTo($request->get('max_withdraw_amount'));
        }

        if ($request->has('has_not_deposited')) {
            $applications->hasNotDeposit();
        }

        if ($request->has('completed_application')) {
            $applications->completed();
        }

        if ($request->has('approved_application')) {
            $applications->approved();
        }

        if ($request->has('in_active_application') && $request->has('in_active_application_date')) {
            $applications->hasNotActive(date: $request->get('in_active_application_date'));
        }

        if ($request->has('referral')) {
            $applications->referral($request->get('referral'));
        }

        if ($request->has('has_withdrawal')) {
            $applications->hasWithdrawn();
        }

        if ($request->has('has_not_withdrawal')) {
            $applications->hasNotWithdrawn();
        }

        if ($request->has('has_demo')) {
            $applications->hasDemo();
        }

        if ($request->has('has_not_demo')) {
            $applications->hasNotDemo();
        }

        if ($request->has('has_trading_account')) {
            $applications->hasReal();
        }

        if ($request->has('has_not_real')) {
            $applications->hasNotReal();
        }

        if ($request->has('has_not_agent')) {
            $applications->hasNotAgent();
        }

        if ($request->has('has_mam_pamm')) {
            $applications->hasMamPamm();
        }

        if ($request->has('has_wallet_balance')) {
            $applications->hasWalletBalance();
        }

        if ($request->has('has_mt_wallet')) {
            $applications->hasMtWallet();
        }

        if ($request->has('has_e_wallet')) {
            $applications->hasWallet();
        }

        if ($request->has('has_not_wallet')) {
            $applications->where(function ($w) {
                $w->doesntHaveMtWallet()->doesntHaveWallet();
            });
        }

        if ($request->has('has_not_mt_wallet')) {
            $applications->where(function ($w) {
                $w->doesntHaveMtWallet();
            });
        }

        if ($request->has('has_not_wallet_balance')) {
            $applications->hasNotWalletBalance();
        }

        if ($request->has('payment_gateway')) {
            $applications->hasTransactionSource($request->get('payment_gateway'));
        }

        if ($request->has('has_traded')) {
            $applications->traded();
        }

        if ($request->has('has_relations')) {
            $applications->hasRelations();
        }

        if ($request->has('has_not_traded')) {
            $applications->notTraded();
        }

        if ($request->has('has_not_av_groups')) {
            $applications->noAvGroup();
        }

        if ($request->has('app_classification')) {
            $applications->appClassification($request->get('app_classification'));
        }

        if ($request->has('utm_data')) {
            $utm_data = $request->get('utm_data');
            if ($utm_data == 'yes') {
                $applications->hasUtmData();
            } elseif ($utm_data == 'no') {
                $applications->doesntHaveUtmData();
            }
        }

        if ($request->has('never_logged_in_for_thirty_days')) {
            $applications->neverLoggedInForDays(30);
        }

        if ($request->has('never_logged_in_for_seven_days')) {
            $applications->neverLoggedInForDays(7);
        }

        if ($request->has('id_card_number')) {
            $applications->idCardNumber($request->get('id_card_number'));
        }

        if ($request->has('id_national_number')) {
            $applications->idNationalNumber($request->get('id_national_number'));
        }

        if ($request->has('iban')) {
            $applications->iban($request->get('iban'));
        }

        if ($request->has('id_passport_number')) {
            $applications->idPassportNumber($request->get('id_passport_number'));
        }

        if ($request->has('jsc_stopout_confirm')) {
            $status = $request->get('jsc_stopout_confirm');
            $applications->annex3Ticked($status);
        }

        if ($request->has('temp_assign')) {
            $applications->isTempAssign();
        }

        if ($request->has('last_traded_on_before') && is_valid_date($request->get('last_traded_on_before'))) {
            $last_traded_on_before = $request->get('last_traded_on_before');
            $applications->lastTradeBefore($last_traded_on_before);
        }

        if (($this->user->can('access-account-manager-account') || $this->user->isAdmin()) && $request->hasAny(['date_of_reassignment_from', 'date_of_reassignment_to'])) {
            $fromReassignment = $request->date('date_of_reassignment_from')?->startOfDay();
            $toReassignment = $request->date('date_of_reassignment_to')?->endOfDay();

            if ($request->has('date_of_reassignment_from')) {
                $applications->whereHas('appRelation', function ($r) use ($account_manager_selected, $fromReassignment) {
                    $r->where(function ($query) use ($account_manager_selected, $fromReassignment) {
                        $query->when($account_manager_selected, function ($query) use ($account_manager_selected) {
                            $query->whereIn('follower_app_id', $account_manager_selected);
                        });
                        $query->where('follower_updated_at', '>=', $fromReassignment);
                    });

                    $r->orWhere(function ($query) use ($account_manager_selected, $fromReassignment) {
                        $query->when($account_manager_selected, function ($query) use ($account_manager_selected) {
                            $query->whereIn('closer_app_id', $account_manager_selected);
                        });
                        $query->where('closer_updated_at', '>=', $fromReassignment);
                    });
                });
            }

            if ($request->has('date_of_reassignment_to')) {
                $applications->whereHas('appRelation', function ($r) use ($account_manager_selected, $toReassignment) {
                    $r->where(function ($query) use ($account_manager_selected, $toReassignment) {
                        $query->when($account_manager_selected, function ($query) use ($account_manager_selected) {
                            $query->whereIn('follower_app_id', $account_manager_selected);
                        });
                        $query->where('follower_updated_at', '<=', $toReassignment);
                    });

                    $r->orWhere(function ($query) use ($account_manager_selected, $toReassignment) {
                        $query->when($account_manager_selected, function ($query) use ($account_manager_selected) {
                            $query->whereIn('closer_app_id', $account_manager_selected);
                        });
                        $query->where('closer_updated_at', '<=', $toReassignment);
                    });
                });
            }
        }

        if ($request->has('referral_hash')) {
            $applications->referralHash($request->get('referral_hash'));
        }

        if ($request->has('color')) {
            $applications->whereHas('lastFlagType', function ($a) use ($request) {
                $a->color($request->get('color'));
            });
        }

        if ($request->has('flag_text')) {
            $applications->whereHas('lastFlagType', function ($f) use ($request) {
                $f->content($request->get('flag_text'));
            });
        }

        if ($request->has('contact_verified')) {
            $applications->whereHas('mainUser', function ($q) use ($request) {
                $q->where('verified', $request->get('contact_verified'));
            });
        }

        if ($request->has('trading_platform')) {
            $applications->whereHas('mtAccount.mtGroup', function ($q) use ($request) {
                $q->where('trading_platform_id', $request->get('trading_platform'));
            });
        }

        if ($request->has('failed_cfd_failed_next')) {
            // failed cfd test and failed next test
            $applications->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('0', 0)");
            $applications->whereHas('userEligibilityTrial', function ($q) {
                $q->where('count', '>=', 1);
            });
        }

        if ($request->has('failed_first_cfd_no_second')) {
            // failed cfd test and failed next test
            $applications->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('0', 0)");
            $applications->whereHas('userEligibilityTrial', function ($q) {
                $q->where('count', 1);
            });
        }

        if ($request->has('failed_first_cfd_no_third')) {
            // failed cfd test and failed next test
            $applications->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('0', 0)");
            $applications->whereHas('userEligibilityTrial', function ($q) {
                $q->where('count', 2);
            });
        }

        if ($request->has('failed_first_cfd_no_fourth')) {
            // failed cfd test and failed next test
            $applications->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('0', 0)");
            $applications->whereHas('userEligibilityTrial', function ($q) {
                $q->where('count', 3);
            });
        }

        if ($request->has('pref_lang')) {
            $applications->userPreferredLanguage($request->get('pref_lang'));
        }

        if ($request->has('failed_cfd_success_next')) {
            // failed cfd test and failed next test
            $applications->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('1', 1)");
            $applications->whereHas('userEligibilityTrial', function ($q) {
                $q->where('count', 1);
            });
        }

        if ($request->has('failed_first_cfd_success_second')) {
            // failed cfd test and failed next test
            $applications->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('1', 1)");
            $applications->whereHas('userEligibilityTrial', function ($q) {
                $q->where('count', 2);
            });
        }

        if ($request->has('failed_first_cfd_success_third')) {
            // failed cfd test and failed next test
            $applications->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('1', 1)");
            $applications->whereHas('userEligibilityTrial', function ($q) {
                $q->where('count', 3);
            });
        }

        if ($request->has('passed_cfd_failed_tmd')) {
            // failed cfd test and failed next test
            $applications->whereRaw("JSON_EXTRACT(profile_strength, '$.client_eligibility') IN ('1', 1)");
            $applications->whereRaw("JSON_EXTRACT(profile_strength, '$.target_market_determination') IN ('0', 0)");
        }

        if ($request->has('passed_tmd_no_kyc')) {
            $applications->whereRaw("JSON_EXTRACT(profile_strength, '$.target_market_determination') IN ('1', 1)");
            $applications->whereRaw("JSON_EXTRACT(profile_strength, '$.questionnaire_for_client_risk') IN ('0', 0)");
        }

        if ($request->has('attempted_kyc_not_completed_docs')) {
            $applications->whereRaw("JSON_EXTRACT(profile_strength, '$.questionnaire_for_client_risk') IN ('1', 1)");
            $applications->whereDoesntHave('mainUser.userDocument');
        }

        if ($request->has('failed_tmd')) {
            // failed cfd test and failed next test
            $applications->whereRaw("JSON_EXTRACT(profile_strength, '$.target_market_determination') IN ('0', 0)");
            $applications->rejected();
        }

        $applications->with([
            'appType' => function ($t) {
                $t->select('id', 'name', 'display_name');
            },
            'referral' => function ($r) {
                $r->select('id', 'name');
            },
            'company.country',
            'mainUser.country.riskLevels',
            'mainUser.role',
            'mainUser.application.appType',
            'affiliateWebsite.regulationEntity',
            'appRelation.followerApplication.mainUser',
            'appRelation.closerApplication.mainUser',
            'appRelation.parentApplication.mainUser',
            'lastFlagType.commenter',
            'mainUser.userCitizenship' => function ($s) {
                $s->select('id', 'nationality', 'country_code');
            },
            'latestLogin' => function ($l) {
                $l->select('user_login_logs.id', 'user_login_logs.application_id', 'user_login_logs.created_at');
            },
            'oldestLogin' => function ($l) {
                $l->select('user_login_logs.id', 'user_login_logs.application_id', 'user_login_logs.ip_address');
            },
            'firstDeposit' => function ($d) {
                $d->select('transactions.id', 'transactions.application_id', 'transactions.created_at');
            },
            'appOpportunityOption' => function ($o) {
                $o->withAggregate('opportunityOption', 'display_name');
            },
            'applicationClassification' => function ($c) {
                $c->withAggregate('classificationOption', 'display_name');
            },
            'disabledApplication' => function ($disabled) {
                $disabled->select('id', 'application_id', 'comment', 'created_at');
            },
            'suspendedApplication' => function ($suspended) {
                $suspended->select('id', 'application_id', 'comment', 'created_at');
            },
            'archivedApplication' => function ($archived) {
                $archived->select('id', 'application_id', 'comment', 'created_at');
            },
            'applicationUtmData',
        ])->withDoNotContactFlag()
            ->latest('id');

        if ($export) {
            $applications->with([
                'mainUser.userExtra.professionalism' => function ($s) {
                    $s->select('id', 'name');
                },
                'mainUser.gender' => function ($s) {
                    $s->select('id', 'name');
                },
                'cellxpertApplication' => function ($c) {
                    $c->select('id', 'application_id', 'affiliate_id');
                },
            ]);

            if ($request->has('include_comments')) {
                $applications->with('comments');
            }

            return $applications;
        }

        $applications = $applications->with([
            'mainUser.confirmedTwoFactorDevices:id,user_id,type',
            'mainUser.latestPassword:id,user_passwords.user_id,created_at'
        ])
        ->paginate();

        $roles = Role::$account_manager_roles;

        $account_manager = Application::getAllAccountManagerApplications()->get();

        $retention_manager = $account_manager->filter(function ($a) {
            return in_array($a->role_name, Role::$retention_roles);
        })->pluck('full_name', 'application_id')->toArray();

        $acquisition_manager = $account_manager->filter(function ($a) {
            return in_array($a->role_name, Role::$acquisition_roles);
        })->pluck('full_name', 'application_id')->toArray();

        $account_manager = $account_manager->pluck('full_name', 'application_id')->toArray();

        $archive_reasons = ArchivedApplication::$reasons;

        $archive_retainable = ArchivedApplication::$retainable;

        $flag_type_colors = FlagType::COLORS;

        $classifications = ClassificationOption::query()->translated()->get()->pluck('display_name', 'id');

        $countries = resolve(CountryRepositoryInterface::class)->getAllCountriesPluckNameAndId();

        $payment_gateways = resolve(PaymentGatewayRepositoryInterface::class)->getAllActivePluckNameAndId();

        $regulation_entities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        $app_roles = resolve(RoleRepositoryInterface::class)->getAuthorizedRoleByUser($user);

        $trading_platforms = resolve(TradingPlatformRepositoryInterface::class)->getAllPluckNameAndId();

        $languages = Language::query()
            ->whereJsonLength('websites', '>', 0)
            ->whereJsonLength('country_ids', '>', 0)
            ->orderBy('name')
            ->pluck('name', 'id')
            ->toArray();

        $internalEvents = InternalEvent::query()
            ->select('event_name')
            ->distinct()
            ->pluck('event_name')
            ->toArray();

        return view(
            'templates.crm.admin.applications_management.index',
            compact(
                'applications',
                'request',
                'regulation_entities',
                'app_watch_lists',
                'app_types',
                'app_roles',
                'app_statuses_filter',
                'account_manager',
                'opportunityOptions',
                'payment_gateways',
                'archive_retainable',
                'archive_reasons',
                'classifications',
                'retention_manager',
                'acquisition_manager',
                'flag_type_colors',
                'countries',
                'trading_platforms',
                'languages',
                'internalEvents',
            )
        );
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'applications',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'User Applications'
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Throwable $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }

    public function assignedApplication(Request $request)
    {
        return view('templates.crm.admin.applications_management.assigned');
    }

    public function create()
    {
        $allowed_roles = [];

        $allowed_client_types_arr = [];

        $role_settings = Role::setting($this->user) ?? [];

        if ($role_settings && in_array('has_managed_roles', $role_settings)) {
            $allowed_client_types_arr[] = 'employee';
            $allowed_roles = Role::getManagedRoles();
        }

        $affiliate_websites = AffiliateWebsite::query()->whereNotNull('regulation_entity_id')->pluck('name', 'id')->toArray();

        $app_types = AppType::query()->whereIn('name', $allowed_client_types_arr)->pluck('display_name', 'id')->toArray();

        $countries = Country::query()->whereJsonLength('websites', '>', 0)->orderBy('name')->get();

        $company_types = CompanyType::getCompanyTypes();

        $currencies = Currency::getTranslatedContent(Currency::getData(new Currency(), [
            'where_arr' => ['is_walletable' => '1'],
            'with_relations' => ['translations'],
        ]), session('locale'));

        $referrals = Referral::query()
            ->whereIn('ref_code', Referral::$partnership_referrals)
            ->orderBy('name')
            ->get();

        return view(
            'templates.crm.admin.applications_management.create',
            compact(
                'app_types',
                'referrals',
                'countries',
                'currencies',
                'allowed_roles',
                'company_types',
                'affiliate_websites',
            )
        );
    }

    public function store(Request $request)
    {
        $allowed_role_ids = [];

        $allowed_reg_app_types = ['individual', 'joint', 'corporate', 'agent'];

        $role_settings = json_decode($this->user->role->settings, true) ?? [];
        if ($role_settings && in_array('has_managed_roles', $role_settings)) {
            $allowed_reg_app_types[] = 'employee';
            $allowed_role_ids = array_keys(Role::getManagedRoles() ?? []);
        }

        $allowed_reg_app_type_ids = AppType::query()->whereIn('name', $allowed_reg_app_types)->pluck('id')->toArray();
        $app_type = $request->get('app_type_id');
        $app_type_name = AppType::query()->where('id', $app_type)->value('name');

        $userPhone = convert_to_e164_with_hyphen($request->phone_0, $request->post_code_0);

        $rules = [
            'app_type_id' => [
                'required',
                'integer',
                'in:' . implode(',', (array) $allowed_reg_app_type_ids),
            ],
            'wallet_currency' => [
                'nullable',
                'integer',
            ],
            'referral_value' => [
                'nullable',
                'required_if:referral_id,' . implode(',', Referral::query()->whereIn('ref_code', ['other'])->pluck('id')->toArray()),
            ],
            'role_id' => [
                'nullable',
                'required_if:app_type_id,' . implode(',', AppType::query()->whereIn('name', ['employee'])->pluck('id')->toArray()),
                'in:' . implode(',', (array) $allowed_role_ids),
            ],
            'post_code_0' => 'required|string|max:5',
            'phone_0' => [
                'required',
                'string',
                'between:8,11',
                new UnsignedInteger(),
                new UniquePhone($userPhone),
            ],
            'referral_id' => [
                'nullable',
                'numeric'
            ],
            'first_name_0' => 'required|string|max:191',
            'last_name_0' => 'required|string|max:191',
            'email_0' => 'required|max:191|email:rfc,spoof,filter|unique:users,email,NULL,id,deleted_at,NULL',
            'password_0' => 'required|min:8',
            'country_0' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'affiliate_website_id' => [
                'required',
                'exists:affiliate_websites,id,deleted_at,NULL',
            ],
        ];

        if ($request->role_id) {
            $role_name = Role::query()->where('id', $request->role_id)->value('name');
            if ($role_name && in_array($role_name, ['sr-customer-service', 'jr-customer-service'])) {
                $rules['affiliate_website_id'] = 'nullable';
            }
        }

        $referral_id = $request->get('referral_id');

        $referrals_arr = Referral::query()->pluck('ref_code', 'id')->toArray();

        switch ($app_type_name) {
            case 'joint':
                foreach (range(0, 2) as $i) {
                    if ($i == 0 || $i == 1) {
                        $rule = 'required';
                    } else {
                        $fields = [
                            'first_name_' . $i,
                            'last_name_' . $i,
                            'email_' . $i,
                            'password_' . $i,
                            'post_code_' . $i,
                            'phone_' . $i,
                            'country_' . $i,
                        ];
                        $rule = 'nullable|required_with:' . implode(',', (array) $fields);
                    }

                    $rules['first_name_' . $i] = $rule . '|string|max:191';
                    $rules['last_name_' . $i] = $rule . '|string|max:191';
                    $rules['country_' . $i] = $rule . '|numeric';
                    $rules['email_' . $i] = $rule . '|max:191|email:rfc,spoof,filter|unique:users,email,NULL,id,deleted_at,NULL';
                    $rules['password_' . $i] = $rule . '|min:8|max:191';
                    $rules['post_code_' . $i] = $rule . '|min:5|numeric';
                    $rules['phone_' . $i] = $rule . '|min:12|numeric';
                }

                break;
            case 'corporate':
                $rules['company_name'] = 'required|string|max:191';
                $rules['company_type'] = 'nullable';
                $rules['company_type_id'] = 'required|exists:company_types,id,deleted_at,NULL';
                $rules['company_number'] = 'required|string|max:191';
                $rules['registered_address'] = 'required|string|max:191';
                $rules['country_id'] = 'required|numeric|exists:countries,id,deleted_at,NULL';
                // profile strength
                $default_forms['company_profile'] = 0.5;
                $default_forms['company_holders'] = 0;

                $this->validate(request(), $rules);

                $selected_company_type = CompanyType::find($request->get('company_type_id'));
                if ($selected_company_type->key == 'other') {
                    $rules['company_type'] .= '|required|string|max:191';
                }

                break;
            case 'agent':
                $default_forms['ib_offer'] = 0;

                break;
        }

        if ($referral_id && in_array($referrals_arr[$referral_id], Referral::$partnership_referrals)) {
            $rules['referral_value'] = array_merge($rules['referral_value'], [
                'numeric',
                'exists:applications,id,deleted_at,NULL',
            ]);
        }

        $valid_request = $this->validate(request(), $rules);

        // set not nullable data to "" if the request doesn't have them
        foreach ($rules as $input => $rule) {
            if (!array_key_exists($input, $valid_request)) {
                $valid_request[$input] = null;
            }
        }

        abort_if(!in_array($app_type_name, $allowed_reg_app_types), 403);

        $affiliate_website_id = $valid_request['affiliate_website_id'];

        if (!$affiliate_website_id) {
            $affiliate_website_id = AffiliateWebsite::query()->where('name', request()->getHost())->value('id');
        }

        $affiliate_website_name = AffiliateWebsite::query()->where('id', $affiliate_website_id)->value('name');

        $referral_value_id = $parent_app_id = null;

        if ($referral_id && in_array($referrals_arr[$referral_id], ['other'])) {
            $referral_value_id = $valid_request['referral_value'];
        } elseif ($referral_id && in_array($referrals_arr[$referral_id], Referral::$partnership_referrals)) {
            $parent_app_id = $valid_request['referral_value'];
        }

        $app_obj['app_type_id'] = $valid_request['app_type_id'];
        $app_obj['referral_id'] = $valid_request['referral_id'];
        $app_obj['referral_value_id'] = $referral_value_id;
        $app_obj['affiliate_website_id'] = $valid_request['affiliate_website_id'] ?? null;

        if ($app_type_name == 'employee') {
            $app_obj['referral_hash'] = generate_unique_token();
            $parent_app_id = auth()->user()->application_id;
        }

        $application = Application::query()->create($app_obj);
        $application_id = $application->id;

        if (($referral_id && in_array($referrals_arr[$referral_id], ['ib', 'referral'])) || $app_type_name == 'employee') {
            if (!empty($parent_app_id)) {
                $relation_data = [
                    'parent_app_id' => $parent_app_id,
                    'child_app_id' => $application_id,
                    'comment' => 'First created by ' . auth()->user()->full_name,
                ];

                if ($app_type_name != 'employee') {
                    $parent_user_obj = User::query()->where('application_id', $parent_app_id)->first();
                    if ($parent_user_obj) {
                        $closer_app_id = AppRelation::query()->where('child_app_id', $parent_app_id)->value('closer_app_id');
                        if ($closer_app_id) {
                            $relation_data['closer_app_id'] = $closer_app_id;
                        }
                    }
                }

                AppRelation::firstOrCreate($relation_data);
            }
        }

        $wallet_currency_exists = site_config('ingot_wallet', $affiliate_website_name);
        if ($wallet_currency_exists && $wallet_currency_exists == 'yes' && $valid_request['wallet_currency']) {
            // insert application wallets
            $wallet_obj['balance'] = 0;
            $wallet_obj['application_id'] = $application_id;
            $wallet_obj['currency_id'] = $valid_request['wallet_currency'];
            AppWallet::query()->create($wallet_obj);
        }

        // insert application company
        if ($app_type_name == 'corporate') {
            $company_obj['application_id'] = $application_id;
            $company_obj['company_name'] = $valid_request['company_name'];
            $company_obj['company_type_id'] = $valid_request['company_type_id'];
            $company_obj['company_type'] = $selected_company_type->key == 'other' ? $request->company_type : null;
            $company_obj['company_number'] = $valid_request['company_number'];
            $company_obj['registered_address'] = $valid_request['registered_address'];
            $company_obj['country_id'] = $valid_request['country_id'];
            Company::query()->create($company_obj);
        }

        // assign role
        $role_ids = Role::query()->where('registrable', 1)->pluck('id', 'name')->toArray();

        if ($app_type_name == 'agent') {
            $role_id = $role_ids['agent'];
        } elseif ($app_type_name == 'referral') {
            $role_id = $role_ids['referral'];
        } elseif ($app_type_name == 'hybrid') {
            $role_id = $role_ids['hybrid'];
        } elseif ($app_type_name == 'employee') {
            $role_id = $valid_request['role_id'];
        } else {
            $role_id = $role_ids['client'];
        }

        // assign App. Classification depends on role
        if (in_array($role_id, Role::getRegistrableRoles())) {
            // if the referral is agent
            if ($referral_id && in_array($referrals_arr[$referral_id], ['ib'])) {
                // get wholesale type from classification options
                $wholesale = ClassificationOption::query()->where('display_name', 'Wholesale')->first();
                // assign classification for application
                if ($wholesale) {
                    AppClassification::query()->create([
                        'application_id' => $application_id,
                        'classification_option_id' => $wholesale->id,
                    ]);
                }
            } else {
                $retail = ClassificationOption::query()->where('display_name', 'Retail')->first();
                // assign classification for application
                if ($retail) {
                    AppClassification::query()->create([
                        'application_id' => $application_id,
                        'classification_option_id' => $retail->id,
                    ]);
                }
            }
        }

        // insert user
        foreach (range(0, 3) as $i) {
            if (!empty($valid_request['email_' . $i])) {
                $password = $valid_request['password_' . $i];
                $hashedPassword = Hash::make($password);

                $user_obj = [
                    'email' => $valid_request['email_' . $i],
                    'first_name' => $valid_request['first_name_' . $i],
                    'last_name' => $valid_request['last_name_' . $i],
                    'password' => $hashedPassword,
                    'application_id' => $application_id,
                    'country_id' => $valid_request['country_' . $i],
                    'phone' => $valid_request['post_code_' . $i] . '-' . $valid_request['phone_' . $i],
                    'role_id' => $role_id,
                    'verified' => '1',
                ];

                $lang = 'en';
                $user = User::query()->create($user_obj);

                $user->passwords()->create([
                    'password' => $hashedPassword,
                ]);

                // send email to user
                if ($request['send_mail']) {
                    $locale_lang = app()->getLocale();

                    try {
                        Mail::to($user_obj['email'])->locale($locale_lang)->send(new MemberAddNewApplication($user, $password, $lang));
                    } catch (Throwable $e) {
                    }
                }
            }
        }

        $affiliate_website_iso = AffiliateWebsite::query()->where('id', $affiliate_website_id)->pluck('iso')->first();
        // update profile strength
        if ($affiliate_website_iso == 'au' && in_array($app_type_name, ['individual', 'joint', 'whitelabel', 'demo','corporate'])) {
            // add client eligibility for AU
            $this->insertClientEligibility($application);
        } elseif ($affiliate_website_iso == 'cyprus' && in_array($app_type_name, ['individual', 'demo'])) {
            $this->insertClientEligibilityCyprus($application);
        } else {
            // add client eligibility
            $user_questions = AsicQuestion::query()->where('type', AsicQuestion::KYC)->inRandomOrder()->take(5)->pluck('id')->toArray();
            $insert_rows = [];
            foreach ($user_questions as $user_question) {
                $question = [
                    'application_id' => $application->id,
                    'asic_question_id' => $user_question,
                ];
                $insert_rows[] = $question;
            }
            UserEligibility::insert($insert_rows);
        }

        $accType = $user->application?->appType;

        $profileStrengthAttributes = ApplicationEnum::getProfileStrengthAttributes();

        foreach ($profileStrengthAttributes[$affiliate_website_id][$accType->name] as $key => $value) {
            if (in_array($key, ['profile_information', 'documents'])) {
                $user_form_data[$user->id] = $profileStrengthAttributes[$affiliate_website_id][$accType->name][$key];
                $default_forms[$key] = $user_form_data;
            } else {
                $default_forms[$key] = $value;
            }
        }

        Application::query()->where('id', $application_id)->update([
            'profile_strength' => json_encode($default_forms)
        ]);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('manage-applications.index');
    }

    public function show($id, $tab = null)
    {
        $readonly = null;

        $application = Application::query()->with([
            'flagType',
            'mainUser.userVerification',
            'appOpportunityOption',
            'mainAppWallet.currency:id,code',
            'applicationClassification',
            'archivedApplication',
            'suspendedApplication',
            'cellxpertApplication',
            'appType',
        ])
        ->withDoNotContactFlag()
            ->findOrFail($id);

        PageView::createView($application);

        if (!$this->user->can('edit-manage_application') || !$application->canBeEditable()) {
            $readonly = 'disabled';
        }

        return $this->edit($application, $readonly, $tab);
    }

    public function edit(Application $application, $readonly = null, $tab = null)
    {
        if (request()->route()->getActionMethod() == 'edit') {
            return redirect()->route('manage-applications.show', $application->id);
        }

        $user = $this->user;

        abort_if(!Application::isMyApplication($application->id), 403);

        $application_id = $application->id;

        $header_request = request();

        $application_strength = Application::getAppProfileStrength($application);

        # application data
        $view_data['readonly'] = $readonly;

        $view_data['app_verification'] = $readonly == 'disabled' ? 0 : 1;

        $view_data['tab'] = $tab;

        $view_data['relation'] = AppRelation::query()->where('child_app_id', $application_id)->first();

        $view_data['referral'] = AppServiceProvider::getRefererUrl($header_request);

        $view_data['archive_reasons'] = ArchivedApplication::$reasons;

        $view_data['archive_retainable'] = ArchivedApplication::$retainable;

        $view_data['disable_tags'] = ApplicationStatusTag::whereIn('type', ['disabled', 'other'])->pluck('comment', 'id')->toArray();

        $view_data['application_strength'] = $application_strength;

        if ($user->can('save-contact-reminder-manage_application')) {
            $view_data['contact_app_ids'] = ContactReminder::query()
            ->where([
                'model' => 'Application',
                'model_id' => $application_id,
                'recipient_application_id' => $application_id,
            ])
            ->where('contact_time', '>=', date('Y-m-d H:i', strtotime('now')))->pluck('model_id')->toArray();
        }

        if ($user->can('create-watch_list')) {
            $view_data['app_watch_lists'] = WatchList::query()->where('user_id', $user->id)->pluck('name', 'id')->toArray();
        }

        $app_wallet = $application->mainAppWallet;
        if (isset($app_wallet)) {
            $view_data['wallet_details'] = [
                'balance' => $app_wallet->balance,
                'currency' => $app_wallet->currency->code,
                'id' => $app_wallet->id,
            ];
        }

        switch ($tab) {
            case 'financial':
                $application->loadMissing([
                    'appPaymentGateway.paymentGateway',
                    'appPaymentBank.paymentGateway',
                ]);
                $view_data['app_payment_gateways'] = $application->appPaymentGatewayOrder->merge($application->appPaymentGateway)->sortByDesc('created_at');
                $view_data['app_payment_banks'] = $application->appPaymentBankOrder->merge($application->appPaymentBank)->sortByDesc('created_at');

                break;

            case 'trading-accounts':
                # get all mt accounts
                $application->loadMissing([
                    'trashedMtAccounts.mtGroup.tradingPlatform',
                    'appAvailableOffer',
                    'appRelation.parentApplication.mtAccount',
                    'appRelation.parentApplication.referralLinksConfig',
                ]);

                $mt_accounts = $application->mtAccount()->with([
                    'mtGroup.tradingPlatform:id,name',
                    'mtGroup.currency:id,code',
                    'mtGroup.tradingServer:id,display_name',
                ])->get();

                rescue(function () use ($mt_accounts) {
                    $mt_accounts->load([
                        'metaTraderRealAccount',
                        'metaTraderDemoAccount',
                    ]);
                }, report: true);

                $view_data['user_accounts'] = $mt_accounts;

                $view_data['trashed_mt_accounts'] = $application->trashedMtAccounts()->with([
                    'mtGroup.tradingPlatform:id,name',
                    'mtGroup.currency:id,code',
                    'mtGroup.tradingServer:id,display_name',
                ])->get();

                $view_data['available_groups'] = $application->appAvailableGroups()->with([
                    'mtGroup' => function ($g) {
                        $g->with(['tradingPlatform:id,name'])->withTrashed();
                    }
                ])
                ->withTrashed()
                ->get();

                $view_data['available_offers'] = $application->appAvailableOffer;
                $view_data['agent_groups'] = false;

                $parent_app = $application->appRelation?->parentApplication;

                # If there is no app available groups and no app available offers and agent's referral link is single link then we get agent's shared groups
                if (!$view_data['available_offers'] && !count($view_data['available_groups']) && $parent_app && $parent_app->referralLinksConfig?->type) {
                    $mt_accounts = $parent_app->mtAccount()->pluck('id');
                    $view_data['agent_groups'] = true;
                    $view_data['available_groups'] = MtGroupShared::query()->whereIn('mt_account_id', $mt_accounts)->get();
                    $view_data['agent_mt_accounts'] = $parent_app->mtAccount()->activeAccount()
                    ->whereHas('mtGroup', function ($query) {
                        $query->where('account_type', 'agent');
                    })->with([
                        'mtGroup.tradingPlatform:id,name',
                        'mtGroup.currency:id,code',
                    ])->get();
                }

                break;

            case 'application-information':
                $application->loadMissing([
                    'user.userDocument',
                    'user.userDocumentReviews',
                    'company.companyHoldersOwners',
                ]);

                foreach ($application->user as $user_app) {
                    $view_data['user_info_data'][$user_app->id] = $user_app;
                    if ($user_app->can('access-corporate-account')) {
                        $view_data['user_documents'] = $user_app->userDocument()->pluck('path', 'type')->toArray();
                    }
                }

                break;

            case 'ib-offer':
                if (!in_array($application->appType->name, AppType::$partnerAppTypes)) {
                    abort(404);
                }

                $view_data['ib_offer'] = $application->ibOffer()->with([
                    'mtAccount.mtGroup.tradingPlatform',
                ])->latest('id')->get();

                $view_data['app_offers'] = $application->appOffers()->where('status', '!=', AppOffer::STATUS_INCOMPLETE)->latest('id')
                    ->with(['currency'])->get();

                $mt_accounts = $application->mtAccount()->pluck('id');

                $view_data['shared_groups'] = MtGroupShared::query()->whereIn('mt_account_id', $mt_accounts)->with([
                    'mtAccount:id,login',
                    'mtGroup:id,name',
                ])->get();

                break;

            case 'configuration':
                $view_data['referrals_arr'] = Referral::query()->pluck('name', 'id')->toArray();

                $view_data['app_types'] = AppType::query()->where(function ($t) use ($application) {
                    $t->whereIn('name', AppType::$registrable)->orWhere('name', $application->appType->name);
                })->pluck('display_name', 'id')->toArray();

                $view_data['referral_link_types'] = ReferralLinksConfig::$link_types;

                if ($application->appType->name == 'agent') {
                    $view_data['agent_roles'] = Role::query()->whereIn('name', ['agent'])->pluck('display_name', 'id')->toArray();
                }

                if (in_array($application->mainUser->role->name, Role::$account_manager_roles)) {
                    $sales_target = $application->targets;

                    $view_data['total_calls_config'] = $sales_target?->total_calls ?? SalesTarget::DEFAULT_TOTAL_CALLS_TARGET;
                    $view_data['total_deposits'] = $sales_target?->total_deposits ?? 0;
                }

                $view_data['preferences'] = user_preferences(
                    user: $application->mainUser
                );

                break;

            case 'security-preferences':
                if (auth()->user()->cannot('security-preferences-app-manage_application') || $application->mainUser->cannot('access-security-preferences')) {
                    abort(404);
                }

                $view_data['security_preferences'] = User2FADevice::query()->where('user_id', $application->mainUser->id)->get();

                break;

            case 'promotions':
                $appPromotions = $application->enabledPromotions()->get();

                $availablePromotions = Promotion::getAvailablePromotionsPerApp(withDisabled: true, user:$application->mainUser);

                $view_data['available_promotions'] = $availablePromotions;

                $view_data['app_promotions'] = $appPromotions;

                $view_data['app_enrolled_promotions'] = $application->userPromotions()
                    ->with([
                        'promotion' => function ($query) {
                            $query->withTrashed()->select('id', 'name');
                        },
                        'mtGroup' => function ($query) {
                            $query->withTrashed()->select('id', 'name');
                        },
                    ])
                    ->get();

                break;

            case 'utm-data':
                $application->loadMissing([
                    'applicationUtmData',
                ]);

                $view_data['utm_data'] = $application->applicationUtmData ?? [];

                break;
            case 'hierarchy':
                abort_if($application->mainUser->cannot('is-account-manager'), 403);

                $allRelations = AppRelation::query()
                    ->whereHas('childApplication', function ($query) {
                        $query->userApplications();
                        $query->whereHas('appType', function ($q) {
                            $q->where('name', 'employee');
                        });
                    })
                    ->whereHas('closerApplication', function ($query) {
                        $query->userApplications();
                        $query->whereHas('appType', function ($q) {
                            $q->where('name', 'employee');
                        });
                    })
                    ->with([
                        'closerApplication.mainUser',
                        'childApplication.mainUser',
                        'childApplication.disabledApplication'
                    ])
                    ->get()->map(function ($item) use ($application) {
                        $item->is_disabled = $item->childApplication->disabledApplication ? true : false;
                        $item->is_current = $item->child_app_id === $application->id;

                        return $item;
                    });

                $root = new AppRelation([
                    'child_app_id' => $application->id,
                    'closer_app_id' => $application->appRelation?->closer_app_id,
                ]);
                $root->setRelation('childApplication', $application);

                $allRelations->prepend($root);

                $treeModel = $allRelations->toTree()->first();

                $treeArray = $treeModel->toArray();

                $view_data['tree'] = $treeArray;

                break;
            default:
                // for for partners
                if (in_array($application->appType->name, AppType::$partnerAppTypes)) {
                    $view_data['referral_links'] = MtGroup::generateAffiliateLinks($application);
                    $view_data['referral_links_ib_offers'] = MtGroup::generateAffiliateLinksIbOffers($application);
                }

                $view_data['source'] = source_host($application->affiliateWebsite->name ?? request()->getHost());
                $view_data['timeline'] = $application->timeline();
                $view_data['comments'] = $application->comments();
                $view_data['display_summary'] = true;

                break;
        }

        $view_data['application'] = $application
            ->loadExists('manafApplication')
            ->loadAggregate('manafApplication', 'manaf_application_id');

        if (!in_array($application->appType->name, ['admin', 'employee'])) {
            // voip call history
            $users = [];
            foreach ($application->user as $c_user) {
                $users[] = $c_user->id;
            }

            $callHistoryArr = CallHistory::query()->whereIn('client_user_id', $users)->get() ?? [];
            $view_data['call_history'] = $callHistoryArr;
            $view_data['opportunity_options'] = OpportunityOption::getOpportunityOptionsWithCommentRequired();
            $view_data['classification_options'] = ClassificationOption::getActiveClassificationOptions();
            $view_data['flag_types'] = $application->flagType()->with(['commenter', 'flagTypeLogs']);
        }

        $view_data['walletes'] = PaymentGateway::$walletes;

        // get application signed legal documents urls grouped by date
        try {
            $dirPath = 'storage/signed-legal-forms/' . $application->id;
            $raw_files = Storage::files($dirPath);

            $groupedFiles = [];
            foreach ($raw_files as $i => $file) {
                $lastModified = Storage::lastModified($file);
                $dateKey = date('Y-m-d', $lastModified);
                $fileName = pathinfo($file, PATHINFO_FILENAME);

                if (preg_match('/^[A-Za-z0-9]{30,}$/', $fileName)) {
                    $fileName = 'Document ' . ($i + 1);
                }

                $groupedFiles[$dateKey]['date'] = date('Y-m-d', $lastModified);
                $groupedFiles[$dateKey]['docs'][] = [
                    'url' => asset($file),
                    'name' => $fileName,
                    'time' => date('h:i A', $lastModified),
                ];
            }

            krsort($groupedFiles);
            $view_data['signed_docs'] = $groupedFiles;
        } catch (Throwable $e) {
            $view_data['signed_docs'] = [];
        }

        return view('templates.crm.admin.applications_management.edit', $view_data);
    }

    public function syncManafApp(Request $request, $application_id)
    {
        $application = Application::query()->findOrFail($application_id);

        abort_if(!Application::isMyApplication($application_id), 403);

        if ($application->isEligibleForManaf()) {
            if ($application?->manafApplication) {
                $this->integrationWithManaf(
                    class: Customers::class,
                    object: $application,
                    method: 'update',
                    determine_by_method: true
                );
            } else {
                $this->integrationWithManaf(
                    class: Customers::class,
                    object: $application,
                    method: 'insert',
                    determine_by_method: true
                );
            }

            $request->session()->flash('success', trans('content.request_placed_successfully'));
        } else {
            $request->session()->flash('fail', trans('content.account_not_eligible'));
        }

        return redirect()->route('manage-applications.show', [$application_id, 'application-information']);
    }

    /* Sync signed legal documents manually */
    public function syncSignedDocuments(Request $request, $application_id)
    {
        $application = Application::query()->with([
            'mainUser.language:id,abbreviation',
            'appType:id,name'
        ])->findOrFail($application_id);

        abort_if(!Application::isMyApplication($application_id), 403);

        $userObj = $application->mainUser;

        $appType = $application->appType->name;

        $locale = $userObj->language->abbreviation ?? 'en';

        if (!empty($userObj->first_name) && !empty($userObj->last_name)) {
            $registrationMailer = new RegisterWelcome(
                user:$userObj,
                userLocale:$locale
            );

            dispatch(new RegisterWithLegalDocumentsJob(
                userObj:$userObj,
                mailer:$registrationMailer,
                appType:$appType
            ))->onQueue(config('queue.queues_names.web.notify'));
        }

        $request->session()->flash('success', trans('content.request_placed_successfully'));

        return redirect()->back();
    }

    public function activities(Request $request, $id)
    {
        $application = Application::query()->with([
            'mainUser',
        ])->findOrFail($id);

        abort_if(!Application::isMyApplication($id), 403);

        if (in_array($application->appType->name, ['admin', 'employee'])) {
            $application_logs = ActivityLog::query()
                ->where('causer_id', $application->mainUser->id)
                ->when($request->has('from_date'), function ($q) use ($request) {
                    $q->where('created_at', '>=', $request->from_date);
                })
                ->when($request->has('to_date'), function ($q) use ($request) {
                    $q->where('created_at', '<=', $request->to_date);
                })
                ->when($request->has('ip_address'), function ($q) use ($request) {
                    $q->where('ip_address', $request->ip_address);
                })
                ->when($request->has('subject_type') && $request->subject_type != '', function ($q) use ($request) {
                    $q->where('subject_type', $request->subject_type);
                })
                ->with(['causer'])
                ->latest('id')
                ->paginate();

            $subject_types = ActivityLog::query()
                ->where('causer_id', $application->mainUser->id)
                ->distinct()
                ->pluck('subject_type')
                ->filter()
                ->sort()
                ->values();
        } else {
            $application->loadMissing([
                'activities.causer',
                'mainUser.activities.causer',
            ]);

            $application_logs = $application->applicationActivity();

            $subject_types = collect($application_logs)
                ->pluck('subject_type')
                ->unique()
                ->filter()
                ->sort()
                ->values();
        }

        return view('templates.crm.admin.applications_management.activities', compact('application_logs', 'request', 'subject_types'));
    }

    public function update(Request $request, $model, $id)
    {
        switch ($model) {
            case 'user':
                $user = User::findOrFail($id);

                abort_if(!Application::isMyApplication($user->application_id), 403);

                $rules = [
                    'first_name' => 'required|string|alpha_spaces|max:50',
                    'last_name' => 'required|string|alpha_spaces|max:50',
                    'email' => 'required|unique:users,email,' . $id . ',id,deleted_at,NULL',
                    'phone_number' => 'required|numeric|min:12',
                    'gender' => 'nullable|exists:genders,id,deleted_at,NULL',
                    'birthdate' => ['nullable', 'date', 'date_format:Y-m-d'],
                    'post_code' => 'required|numeric',
                    'password' => [
                        'nullable',
                        'confirmed',
                        'min:8',
                        new StrongPassword($user)
                    ],
                    'city' => 'nullable|string|max:191',
                    'address' => 'nullable|string|max:191',
                    'country_id' => 'required|exists:countries,id,deleted_at,NULL',
                    'citizenship_id' => 'required|exists:countries,id,deleted_at,NULL',
                    'front_id' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                    'back_id' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                    'residence' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                ];

                $this->validate($request, $rules);

                if (trim($request->get('password')) != '') {
                    $user->password = Hash::make($request->get('password'));
                }

                $user->first_name = $request->get('first_name');
                $user->last_name = $request->get('last_name');
                $user->email = $request->get('email');
                $user->gender_id = $request->get('gender');
                $user->birthdate = $request->get('birthdate');
                $user->phone = $request->get('post_code') . '-' . $request->get('phone_number');
                $user->city = $request->get('city');
                $user->address = $request->get('address');
                $user->country_id = $request->get('country_id');
                $user->citizenship_id = $request->get('citizenship_id');
                $user->save();

                Application::updateApplicationStrength('profile_information->' . $user->id, $user);

                //update document
                if ($request->hasFile('front_id')) {
                    $file = $request->file('front_id');
                    $file_name = str_replace('/', '', Hash::make('front_id-' . microtime())) . '.' . $file->getClientOriginalExtension();
                    file_upload('/storage/user-documents/', $request->file('front_id'));
                    $front_id = UserDocument::query()->where('type', 'id_card_1')->firstOrNew(['user_id' => $user->id]);
                    $front_id->path = $file_name;
                    $front_id->user_id = $user->id;
                    $front_id->type = 'id_card_1';
                    $front_id->save();
                }

                if ($request->hasFile('back_id')) {
                    $file = $request->file('back_id');
                    $file_name = file_upload('/storage/user-documents', $file);
                    $back_id = UserDocument::query()->where('type', 'id_card_2')->firstOrNew(['user_id' => $user->id]);
                    $back_id->path = $file_name;
                    $back_id->user_id = $user->id;
                    $back_id->type = 'id_card_2';
                    $back_id->save();
                }

                if ($request->hasFile('residence')) {
                    $file = $request->file('residence');
                    $file_name = file_upload('/storage/user-documents', $file);

                    $residence = UserDocument::query()->where('type', 'utility_bill')->firstOrNew(['user_id' => $user->id]);
                    $residence->path = $file_name;
                    $residence->user_id = $user->id;
                    $residence->type = 'utility_bill';
                    $residence->save();
                }

                $documents = UserDocument::query()->where('user_id', $user->id)->get();
                if (count($documents) >= 3) {
                    Application::updateApplicationStrength('documents->' . $user->id, $user);
                }

                break;

            case 'company':
                $company = Company::findOrFail($id);

                abort_if(!Application::isMyApplication($company->application_id), 403);

                $rules = [
                    'company_name' => 'required|string|max:191',
                    'company_type_id' => 'required|exists:company_types,id,deleted_at,NULL',
                    'company_type' => 'nullable',
                    'company_number' => 'required|string|max:191',
                    'registered_address' => 'required|string|max:191',
                    'business_phone' => 'required|string|max:191',
                    'country_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
                    'lei_number' => 'nullable|alpha_num|size:20',
                ];

                $selected_company_type = CompanyType::find($request->get('company_type_id'));
                if ($selected_company_type->key == 'other') {
                    $rules['company_type'] .= '|required|string|max:191';
                }

                $this->validate(request(), $rules);

                $company->company_name = $request->get('company_name');
                $company->company_type_id = $request->get('company_type_id');
                $company->company_type = $selected_company_type->key == 'other' ? $request->company_type : null;
                $company->company_number = $request->get('company_number');
                $company->registered_address = $request->get('registered_address');
                $company->business_phone = $request->get('business_phone');
                $company->country_id = $request->get('country_id');
                $company->lei_number = $request->get('lei_number');
                $company->save();

                // update the profile strength
                $user = User::query()->where('application_id', $company->application_id)->first();

                Application::updateApplicationStrength('company_profile', $user);

                break;

            case 'referral':
                abort_if(!Application::isMyApplication($id), 403);

                $applicationObj = Application::query()->with([
                    'mainAppWallet',
                    'mainUser',
                    'affiliateWebsite:id,name,iso'
                ])->findOrFail($id);

                $allowed_agent_ids = Role::query()->whereIn('name', ['agent'])->pluck('id')->toArray();

                $rules = [
                    'app_type_id' => [
                        Rule::when(in_array($applicationObj->appType->name, ['joint', 'employee']), [
                            'nullable'
                        ], [
                            'required',
                            'numeric',
                            'exists:app_types,id,deleted_at,NULL'
                        ]),
                    ],
                    'type' => 'nullable|in:0,1',
                    'agent_type' => 'nullable|exists:roles,id,deleted_at,NULL|in:' . implode(',', (array) $allowed_agent_ids),
                    'sales' => 'nullable|array',
                    'total_calls_config' => 'nullable|integer',
                    'total_deposits' => 'nullable|integer',
                ];

                if (auth()->user()->isAdmin()) {
                    $rules += [
                        'referral_id' => 'nullable|numeric|exists:referrals,id,deleted_at,NULL',
                        'referral_value' => [
                            'nullable',
                            'string',
                            'max:191',
                            'required_if:referral_id,' . implode(',', Referral::query()->whereIn('ref_code', ['other', 'campaign'])->pluck('id')->toArray())
                        ],
                    ];
                }

                $origin_application_type = $applicationObj->app_type_id;
                $appWallet = $applicationObj->mainAppWallet;
                $affiliateWebsiteName = $applicationObj->affiliateWebsite?->name;

                $app_type_id = $request->get('app_type_id');
                $referrals_arr = Referral::query()->pluck('ref_code', 'id')->toArray();

                $valid_request = $this->validate(request(), $rules, [
                    'required_if' => 'The :attribute field is required.',
                ]);

                if (auth()->user()->isAdmin()) {
                    $referral_id = $request->get('referral_id');
                    if ($referral_id && in_array($referrals_arr[$referral_id], ['other', 'campaign'])) {
                        $applicationObj->referral_value_id = $valid_request['referral_value'];
                    } else {
                        $applicationObj->referral_value_id = null;
                    }
                    $applicationObj->referral_id = $referral_id;
                }

                // build the profile strength
                $app_types_list = AppType::query()->whereIn('name', AppType::$registrable)->pluck('id', 'name')->toArray();
                $new_type_name = array_search($app_type_id, $app_types_list);
                $profile_strength = Application::prepareProfileStrength($new_type_name, $applicationObj->mainUser);
                $applicationObj->profile_strength = json_encode($profile_strength);

                if (is_null($app_type_id)) {
                    $app_type_id = $origin_application_type;
                }

                if ($origin_application_type != $app_type_id) {
                    $roles_list = Role::query()->where('registrable', 1)->pluck('id', 'name')->toArray();

                    $agent_type_ids = [
                        $app_types_list['agent'],
                        $app_types_list['agent-corporate'],
                    ];
                    $corporate_type_ids = [
                        $app_types_list['corporate'],
                        $app_types_list['agent-corporate'],
                    ];
                    $affiliate_type_ids = [
                        $app_types_list['affiliate'],
                    ];
                    $hybrid_type_ids = [
                        $app_types_list['hybrid'],
                    ];
                    $demo_type_ids = [
                        $app_types_list['demo'],
                    ];

                    // delete the old data
                    if (in_array($origin_application_type, $agent_type_ids) && !in_array($app_type_id, $agent_type_ids)) {
                        $applicationObj->ibOffer()->delete();

                        User::query()->where('application_id', $id)->update([
                            'role_id' => $roles_list['client'],
                        ]);
                    }

                    if (in_array($origin_application_type, $corporate_type_ids) && !in_array($app_type_id, $corporate_type_ids)) {
                        // origin is corporate
                        foreach ($applicationObj->company()->get() as $company) {
                            $company->companyHoldersOwners()->delete();
                        }
                        $applicationObj->company()->delete();

                        if ($applicationObj->affiliateWebsite?->iso === 'au') {
                            $applicationObj->userEligibility()->delete();

                            $exists_type_client_el = $applicationObj->userEligibility()->whereHas('asicQuestion', function ($query) {
                                $query->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST);
                                $query->orWhere('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST);
                            })->exists();

                            if (!$exists_type_client_el) {
                                $q_type_1 = AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST;
                                $q_type_2 = AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST;
                                $q_count = 8;

                                $userQuestions = AsicQuestion::query()
                                    ->where('type', $q_type_1)
                                    ->inRandomOrder()
                                    ->take($q_count)
                                    ->select('id')
                                    ->union(
                                        AsicQuestion::query()->where('type', $q_type_2)->inRandomOrder()->take(2)->select('id')
                                    )
                                    ->inRandomOrder()
                                    ->pluck('id')
                                    ->toArray();

                                foreach ($userQuestions as $q) {
                                    UserEligibility::create([
                                        'application_id' => $applicationObj->id,
                                        'asic_question_id' => $q,
                                        'asic_answer_id' => null,
                                        'answer_text' => null
                                    ]);
                                }
                            }

                            $exists_type_risk = $applicationObj->userEligibility()->whereHas('asicQuestion', function ($query) {
                                $query->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK);
                            })->exists();

                            if (!$exists_type_risk) {
                                $question = AsicQuestion::query()
                                        ->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK)
                                        ->take(5)
                                        ->get();

                                foreach ($question as $q) {
                                    UserEligibility::create([
                                        'application_id' => $applicationObj->id,
                                        'asic_question_id' => $q->id,
                                        'asic_answer_id' => null,
                                        'answer_text' => null
                                    ]);
                                }
                            }

                            $exists_type_tmd = $applicationObj->userEligibility()->whereHas('asicQuestion', function ($query) {
                                $query->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION);
                            })->exists();

                            if (!$exists_type_tmd) {
                                $question = AsicQuestion::query()->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION)
                                    ->inRandomOrder()
                                    ->take(13)
                                    ->get();

                                foreach ($question as $q) {
                                    UserEligibility::create([
                                        'application_id' => $applicationObj->id,
                                        'asic_question_id' => $q->id,
                                        'asic_answer_id' => null,
                                        'answer_text' => null
                                    ]);
                                }
                            }
                        }
                    }

                    // update the role
                    $new_role = null;
                    if (in_array($app_type_id, $agent_type_ids)) {
                        $new_role = $roles_list['agent'];
                    } elseif (in_array($app_type_id, $affiliate_type_ids)) {
                        $new_role = $roles_list['affiliate'];
                    } elseif (in_array($app_type_id, $hybrid_type_ids)) {
                        $new_role = $roles_list['hybrid'];
                    } else {
                        $new_role = $roles_list['client'];
                    }

                    if ($new_role) {
                        User::query()->where('application_id', $id)->update([
                            'role_id' => $new_role,
                        ]);
                    }

                    $walletCurrencyExists = site_config('ingot_wallet', $affiliateWebsiteName);
                    // create a new E-wallet if the client doesn't have one and the new type is demo
                    if (in_array($origin_application_type, $demo_type_ids) && !$appWallet && ($walletCurrencyExists && $walletCurrencyExists == 'yes')) {
                        AppWallet::query()->create([
                            'balance' => '00.00',
                            'application_id' => $applicationObj->id,
                            'currency_id' => Currency::query()->where('code', 'USD')->value('id'),
                        ]);
                    }

                    // new is corporate
                    if (!in_array($origin_application_type, $corporate_type_ids) && in_array($app_type_id, $corporate_type_ids)) {
                        // create new corporate
                        Company::query()->create([
                            'company_name' => $applicationObj->mainUser->full_name ?? null,
                            'country_id' => $applicationObj->mainUser->country_id ?? null,
                            'application_id' => $id,
                        ]);

                        if ($applicationObj->affiliateWebsite?->iso === 'au') {
                            $applicationObj->userEligibility()->delete();

                            $exists_type_client_el = $applicationObj->userEligibility()->whereHas('asicQuestion', function ($query) {
                                $query->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST);
                            })->exists();

                            if (!$exists_type_client_el) {
                                $question = AsicQuestion::query()
                                        ->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST)
                                        ->take(6)
                                        ->get();

                                foreach ($question as $q) {
                                    UserEligibility::create([
                                        'application_id' => $applicationObj->id,
                                        'asic_question_id' => $q->id,
                                        'asic_answer_id' => null,
                                        'answer_text' => null
                                    ]);
                                }
                            }

                            $exists_type_risk = $applicationObj->userEligibility()->whereHas('asicQuestion', function ($query) {
                                $query->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK_CORPORATE);
                            })->exists();

                            if (!$exists_type_risk) {
                                $question = AsicQuestion::query()
                                        ->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK_CORPORATE)
                                        ->take(5)
                                        ->get();

                                foreach ($question as $q) {
                                    UserEligibility::create([
                                        'application_id' => $applicationObj->id,
                                        'asic_question_id' => $q->id,
                                        'asic_answer_id' => null,
                                        'answer_text' => null
                                    ]);
                                }
                            }

                            $exists_type_tmd = $applicationObj->userEligibility()->whereHas('asicQuestion', function ($query) {
                                $query->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION_CORPORATE);
                            })->exists();

                            if (!$exists_type_tmd) {
                                $question = AsicQuestion::query()->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION_CORPORATE)
                                    ->inRandomOrder()
                                    ->take(10)
                                    ->get();

                                foreach ($question as $q) {
                                    UserEligibility::create([
                                        'application_id' => $applicationObj->id,
                                        'asic_question_id' => $q->id,
                                        'asic_answer_id' => null,
                                        'answer_text' => null
                                    ]);
                                }
                            }
                        }
                    }

                    // change app type id
                    $applicationObj->app_type_id = $app_type_id;
                    $applicationObj->completed = ($applicationObj->completed == Application::COMPLETED) ? '1' : '0';
                    $applicationObj->approved = ($applicationObj->approved == Application::APPROVED) ? '1' : '0';

                    Order::query()->create([
                        'user_id' => $applicationObj->mainUser->id,
                        'role_id' => auth()->user()?->role_id,
                        'application_id' => $applicationObj->id,
                        'order_type_id' => OrderType::query()->where('key', 'change_application_type')->value('id'),
                        'status' => Order::STATUS_APPROVED,
                        'extra_data' => [
                            'old_app_type_id' => $origin_application_type,
                            'new_app_type_id' => $app_type_id,
                            'old_app_approved_status' => $applicationObj->getOriginal('approved'),
                            'old_app_completed_status' => $applicationObj->getOriginal('completed'),
                        ],
                        'executed_by' => auth()->user()?->id,
                        'ip_address' => ip_address(),
                    ]);
                }

                $applicationObj->save();

                if ($request->has('agent_type') && $valid_request['agent_type']) {
                    $applicationObj->mainUser->role_id = $valid_request['agent_type'];
                    $applicationObj->mainUser->save();
                }

                if ($this->user->can('change-app-general-settings')) {
                    if ($request->has('referral_links_config') && isset($request->referral_links_config)) {
                        ReferralLinksConfig::query()->updateOrCreate([
                            'application_id' => $applicationObj->id,
                        ], [
                            'type' => $request->referral_links_config,
                        ]);
                    }

                    if ($request->has('mt_account_limit')) {
                        if ($request->mt_account_limit) {
                            ApplicationMtAccountLimit::query()->updateOrCreate([
                                'application_id' => $applicationObj->id,
                            ], [
                                'mt_account_limit' => $request->mt_account_limit,
                            ]);
                        } else {
                            ApplicationMtAccountLimit::query()->where('application_id', $applicationObj->id)->delete();
                        }
                    }

                    if ($applicationObj->mainUser->can('access-account-manager-account')) {
                        $preferences['sales'] = $valid_request['sales'] ?? [];

                        resolve(UserPreferenceRepositoryInterface::class)->updateOrCreateByUser(
                            user: $applicationObj->mainUser,
                            data: $preferences
                        );
                    }
                }

                $total_calls = $request->total_calls_config;
                if ($total_calls) {
                    SalesTarget::query()->updateOrCreate(['application_id' => $id], ['total_calls' => $total_calls]);
                }

                $total_deposits = $request->total_deposits;
                if ($total_deposits) {
                    SalesTarget::query()->updateOrCreate(['application_id' => $id], ['total_deposits' => $total_deposits]);
                }

                break;
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        abort_if(!Application::isMyApplication($id), 403);

        if ($request->get('hard_delete')) {
            $application->forceDelete();
        } else {
            $application->delete();
        }

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function enableDisable(Request $request, $id)
    {
        $disabled_application = DisabledApplication::findOrFail($id);

        abort_if(!Application::isMyApplication($disabled_application->application_id), 403);

        $disabled_application?->delete();

        $request->session()->flash('success', trans('content.application_enabled_successfully'));
    }

    public function duplicate(Request $request, $id)
    {
        abort_if(!Application::isMyApplication($id), 403);

        $application_status_tag_id = ApplicationStatusTag::query()
            ->where('comment', 'like', '%duplicate%')
            ->value('id');

        DisabledApplication::query()->updateOrCreate([
            'application_id' => $id,
        ], [
            'application_status_tag_id' => $application_status_tag_id ?? null,
            'comment' => $application_status_tag_id ? null : 'duplicated app',
        ]);

        $request->session()->flash('success', trans('content.application_duplicated_successfully'));
    }

    public function saveContactReminder(Request $request)
    {
        $contact_reminder = $this->validate(request(), [
            'model_id' => 'required|exists:applications,id,deleted_at,NULL',
            'model' => 'required',
            'contact_time' => 'required|date_format:Y-m-d H:i|after:1 hour',
            'notes' => 'nullable|string',
            'recipient_application_id' => 'required|exists:applications,id,deleted_at,NULL',
        ]);
        $contact_reminder['admin_application_id'] = $this->user->application_id;

        $reminder = ContactReminder::query()
            ->where([
                'model' => $contact_reminder['model'],
                'admin_application_id' => $contact_reminder['admin_application_id'],
                'model_id' => $contact_reminder['model_id'],
                'recipient_application_id' => $contact_reminder['recipient_application_id'],
            ])
            ->where('contact_time', '>=', date('Y-m-d H:i', strtotime('now')))
            ->firstOrNew();

        $reminder->admin_application_id = $contact_reminder['admin_application_id'];
        $reminder->recipient_application_id = $contact_reminder['recipient_application_id'];
        $reminder->model_id = $contact_reminder['model_id'];
        $reminder->model = $contact_reminder['model'];
        $reminder->contact_time = $contact_reminder['contact_time'];
        $reminder->notes = $contact_reminder['notes'];
        $reminder->save();

        return response()->json(['success' => true, 'message' => trans('content.reminder_saved')]);
    }

    public function archive(Request $request, $id)
    {
        $archived_application = ArchivedApplication::findOrFail($id);

        if ($archived_application) {
            $archived_application->delete();
        }

        $request->session()->flash('success', trans('content.application_unarchived_successfully'));
    }

    public function suspend(Request $request, $id)
    {
        abort_if(!Application::isMyApplication($id), 403);

        $suspended_app = SuspendedApplication::query()->where('application_id', $id)->first();

        if ($suspended_app) {
            $suspended_app->delete();
            $request->session()->flash('success', trans('content.application_activated_successfully'));
        } else {
            SuspendedApplication::query()->create([
                'application_id' => $id,
                'application_status_tag_id' => null,
                'comment' => null,
            ]);

            $request->session()->flash('success', trans('content.application_suspended_successfully'));
        }
    }

    public function verify($id, Request $request)
    {
        $is_disabled = DisabledApplication::query()->where('application_id', $id)->first();
        if ($is_disabled) {
            $is_disabled->delete();
        }

        $request->session()->flash('success', trans('content.application_verified_successfully'));
    }

    public function exportPdf(PDF $pdf, $id)
    {
        $this->authorize('export-pdf-manage_application');

        $application = Application::query()->with(
            'mainUser.country',
            'mainUser.userExtra.jobPosition',
            'mainUser.userExtra.businessProvince',
            'mainUser.userExtra.businessCountry',
            'mainUser.userExtra.professionalism',
            'mainUser.userDocument',
            'appPaymentGateway.paymentGateway',
            'appPaymentBank.paymentGateway',
            'mtAccount.mtGroup.tradingPlatform',
            'appAvailableGroups.mtGroup.tradingPlatform',
            'company.companyHoldersOwners.country',
            'company.companyHoldersOwners.user',
            'affiliateWebsite',
        )->findOrFail($id);

        $source_of_fund_questions = [];
        $source_of_fund_answers = [];
        $source_of_fund_multi_answers = [];

        $source_of_fund = SourceOfFundQuestion::getTranslatedContent(SourceOfFundQuestion::query()->where('affiliate_website_id', $application->affiliate_website_id)->get(), session('locale'));
        foreach ($source_of_fund as $question) {
            $question->answers = $question->getTranslatedAnswers(session('locale'))->toArray();
            $source_of_fund_questions[] = $question->toArray();
        }

        $user_answers = UserSourceOfFundAnswer::with(['sourceOfFundQuestion'])
            ->where('user_id', $application->mainUser->id)
            ->get()
            ->groupBy('source_of_fund_question_id');

        if ($user_answers) {
            foreach ($user_answers as $question_id => $answers) {
                if (count($answers) == 1 && $answers[0]->sourceOfFundQuestion?->type != 'checkbox') {
                    $key = ($answers[0]['answer_text'] ? 'answer_text' : 'source_of_fund_answer_id');
                    $source_of_fund_answers[$key . '-' . $question_id] = $answers[0][$key];
                } else {
                    foreach ($answers as $answer) {
                        $source_of_fund_multi_answers[$question_id][] = (string) $answer['source_of_fund_answer_id'];
                    }
                }
            }
        }

        $view = get_blade_based_on_entity_iso('exports.pdf.user_application_details', $application?->affiliateWebsite?->iso);
        $user = $application->mainUser;
        $userExtra = $user->userExtra;
        $fileName = implode('-', array_filter([$application->appIdentifierId(), $user->first_name, $user->last_name]));

        $trading_on_behalf = $userExtra?->trading_on_behalf;
        $show_beneficiary_name = $userExtra?->trading_on_behalf ? true : false;
        $real_beneficiary_name = $userExtra?->real_beneficiary_name;
        $show_political_position_name = $userExtra?->politically_person == '1' ? true : false;
        $show_political_position_confirm = isset($userExtra?->politically_person) && $userExtra?->politically_person == '0' ? true : false;
        $politically_person = $userExtra?->politically_person;
        $political_position = $userExtra?->political_position;
        $citizenship_confirmed_at = $userExtra?->citizenship_confirmed_at;

        // getting company details
        $company = $application->company;
        $companyAllHolders = $company?->companyHoldersOwners;
        $isHolder = $companyAllHolders?->where('user_id', $user?->id)?->first() ?? false;

        $holderData = new stdClass();
        if ($isHolder) {
            $isHolder->load('companyHoldersOwnersExtra');
            $holderData->isHolder = true;
            $holderData->percentage_shareholding = $isHolder->percentage_shareholding;
            $holderData->extra = $isHolder?->companyHoldersOwnersExtra ?? null;
        }

        $user_eligibility = [];
        $eligibility_question = $user->application->userEligibility()->with('asicQuestion.asicAnswer')->get();
        $eligibility_answers = $eligibility_question->whereNotNull('asic_answer_id')->pluck('asic_answer_id', 'asic_question_id')->toArray();

        foreach ($eligibility_question as $question) {
            foreach ($question->getTranslatedAsicQuestion(session('locale')) as $translated_question) {
                $user_eligibility[$question->asic_question_id]['question'] = $translated_question->question;
                $choice = $eligibility_answers[$question->asic_question_id];
                foreach ($translated_question->getTranslatedAsicAnswer(session('locale')) as $answer) {
                    if ($answer->id == $choice) {
                        $user_eligibility[$question->asic_question_id]['answer'] = $answer->question_answer;
                    }
                }
            }
        }

        $companyManagers = $company?->companyManagers()->with(['country'])->get();
        $companySignatories = $company?->companySignatories()->get();
        $companyIndividuals = $company?->companyIndividuals()->get();

        $politically_person_answer = $user->userPoliticallyPersonAnswers()->with(['politicallyPersonQuestion', 'politicallyPersonAnswer'])->get();
        $politically_person_qa = [];
        foreach ($politically_person_answer as $answer) {
            $question_name = $answer->politicallyPersonQuestion->translationObject(session('locale'))->name;
            $politically_person_qa[$question_name][] = $answer->politicallyPersonAnswer ? $answer->politicallyPersonAnswer->translationObject(session('locale'))->name : $answer->answer_text;
        }

        return $pdf->setView($view)->setFileName($fileName)->setData([
            'application' => $application,
            'source_of_fund_questions' => $source_of_fund_questions ?? [],
            'source_of_fund_answers' => $source_of_fund_answers ?? [],
            'source_of_fund_multi_answers' => $source_of_fund_multi_answers ?? [],
            'trading_on_behalf' => $trading_on_behalf,
            'show_beneficiary_name' => $show_beneficiary_name,
            'real_beneficiary_name' => $real_beneficiary_name,
            'show_political_position_name' => $show_political_position_name,
            'show_political_position_confirm' => $show_political_position_confirm,
            'politically_person' => $politically_person,
            'political_position' => $political_position,
            'citizenship_confirmed_at' => $citizenship_confirmed_at,
            'company' => $company,
            'holderData' => $holderData,
            'companyAllHolders' => $companyAllHolders,
            'user_eligibility' => $user_eligibility,
            'isCorporate' => strpos($application->appType->name, 'corporate') !== false,
            'companyManagers' => $companyManagers,
            'companySignatories' => $companySignatories,
            'companyIndividuals' => $companyIndividuals,
            'politically_person_qa' => $politically_person_qa,
            'isKRA' => array_key_exists('kra', $user->userDocument?->pluck('type')->toArray()),
        ])->render();
    }

    public function uploadDocumentsVerification($application_id)
    {
        $application = Application::query()->findOrFail($application_id);

        abort_if(!Application::isMyApplication($application_id), 403);

        return view('templates.crm.partials.id_wise_documents', compact('application'));
    }

    public function appSecurityPreferences($user_id, $device_id)
    {
        $devices = User2FADevice::query()->where('user_id', $user_id)->get();

        $device = $devices->where('id', $device_id)->first();

        if ($devices->count() > 1) {
            $new_primary_device = $devices->where('id', '!=', $device_id)->where('confirmed', 1)->first();
            if ($device->is_primary && $new_primary_device) {
                $new_primary_device->is_primary = 1;
                $new_primary_device->save();
            }
        }

        if ($device) {
            $device->delete();
        }

        return response()->json(['success' => true, 'message']);
    }

    private function insertClientEligibility($application)
    {
        // add Eligibility Assessment Test
        $user_questions = AsicQuestion::query()
                ->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST)
                ->inRandomOrder()
                ->take(8)
                ->select('id')
                ->union(
                    AsicQuestion::query()
                        ->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST)
                        ->inRandomOrder()
                        ->take(2)
                        ->select('id')
                )
                ->inRandomOrder()
                ->pluck('id')
                ->toArray();

        $insert_rows = [];
        foreach ($user_questions as $user_question) {
            $question = [
                'application_id' => $application->id,
                'asic_question_id' => $user_question,
            ];
            $insert_rows[] = $question;
        }
        UserEligibility::insert($insert_rows);

        // add Target Market Determination
        $userQuestions = AsicQuestion::query()->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION)->pluck('id')->toArray();
        $questionRows = [];
        foreach ($userQuestions as $userQuestion) {
            $question = [
                'application_id' => $application->id,
                'asic_question_id' => $userQuestion,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $questionRows[] = $question;
        }
        UserEligibility::insert($questionRows);

        // add Questionnaire for Client Risk
        $userQuestions = AsicQuestion::query()->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK)->pluck('id')->toArray();
        $questionRows = [];
        foreach ($userQuestions as $userQuestion) {
            $question = [
                'application_id' => $application->id,
                'asic_question_id' => $userQuestion,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $questionRows[] = $question;
        }
        UserEligibility::insert($questionRows);
    }

    private function insertClientEligibilityCyprus($application)
    {
        // TRADING_EXPERIENCE
        $userQuestions = AsicQuestion::query()->where('type', AsicQuestion::TRADING_EXPERIENCE)->pluck('id')->toArray();
        $questionRows = [];
        foreach ($userQuestions as $userQuestion) {
            $question = [
                'application_id' => $application->id,
                'asic_question_id' => $userQuestion,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $questionRows[] = $question;
        }
        UserEligibility::insert($questionRows);

        // INVESTMENT_KNOWLEDGE
        $userQuestions = AsicQuestion::query()->where('type', AsicQuestion::INVESTMENT_KNOWLEDGE)->pluck('id')->toArray();
        $questionRows = [];
        foreach ($userQuestions as $userQuestion) {
            $question = [
                'application_id' => $application->id,
                'asic_question_id' => $userQuestion,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $questionRows[] = $question;
        }
        UserEligibility::insert($questionRows);

        // ABILITY_TO_BEAR_LOSSES
        $userQuestions = AsicQuestion::query()->where('type', AsicQuestion::ABILITY_TO_BEAR_LOSSES)->pluck('id')->toArray();
        $questionRows = [];
        foreach ($userQuestions as $userQuestion) {
            $question = [
                'application_id' => $application->id,
                'asic_question_id' => $userQuestion,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $questionRows[] = $question;
        }
        UserEligibility::insert($questionRows);
    }

    public function getSimilarApplications($applicationId)
    {
        $user = User::query()
            ->where('application_id', $applicationId)
            ->with([
                'userLoginLog:id,user_id,ip_address',
            ])
        ->first();

        // Fetch similar applications
        $similarApplications = User::query()->isNotAnonymous()
            ->where(function ($query) use ($user) {
                $query->where([
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                ])->orWhereHas('userLoginLog', function ($subQuery) use ($user) {
                    $subQuery->whereIn('ip_address', $user->userLoginLog->pluck('ip_address'));
                });
            })

            ->whereHas('role', function ($query) {
                $query->whereIn('name', Role::$client_roles);
            })
            ->whereHas('application', function ($query) {
                $query->userApplications();
            })
            ->where('application_id', '!=', $applicationId)
            ->pluck('application_id')
            ->toArray() ?? [];

        return response()->json(['success' => true, 'apps' => $similarApplications]);
    }
}
