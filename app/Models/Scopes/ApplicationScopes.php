<?php

namespace App\Models\Scopes;

use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\AppParentRelation;
use App\Models\AppType;
use App\Models\InternalEvent;
use App\Models\MtAccount;
use App\Models\MtGroup;
use App\Models\MTSync\Real\MTRealAccount;
use App\Models\OpportunityOption;
use App\Models\Referral;
use App\Models\Role;
use App\Models\TemporaryAssignedLead;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

trait ApplicationScopes
{
    public function scopeReferralId($query, $referral_id)
    {
        return $query->whereHas('referral', function ($r) use ($referral_id) {
            $r->where('id', (int) $referral_id);
        });
    }

    public function scopeUserPreferredLanguage($query, $language_id)
    {
        return $query->whereHas('user', function ($u) use ($language_id) {
            $u->where('pref_lang', (int) $language_id);
        });
    }

    public function scopeAppRoles($query, $role_ids)
    {
        return $query->whereHas('user', function ($u) use ($role_ids) {
            $u->whereIntegerInRaw('role_id', (array) $role_ids);
        });
    }

    public function scopeAffiliateWebsite($query, $aff_web)
    {
        return $query->whereHas('affiliateWebsite.regulationEntity', function ($s) use ($aff_web) {
            $s->where('id', (int) $aff_web);
        });
    }

    public function scopeReferral($query, $referral_selected)
    {
        return $query->where(function ($q) use ($referral_selected) {
            $q->whereHas('appRelation', function ($relation) use ($referral_selected) {
                $relation->whereHas('parentApplication', function ($parent) use ($referral_selected) {
                    $parent->whereHas('user', function ($user) use ($referral_selected) {
                        $user->name($referral_selected);
                    })->orWhereHas('company', function ($company) use ($referral_selected) {
                        $company->name($referral_selected);
                    });
                });
            })->orWhere('referral_value_id', 'like', '%' . trim($referral_selected) . '%');
        });
    }

    public function scopeCurrency($query, $currency)
    {
        return $query->whereHas('appWallet.currency', function ($c) use ($currency) {
            $c->name($currency);
        });
    }

    public function scopeDepositFrom($query, $min_amount)
    {
        return $query->whereHas('transaction', function ($u) use ($min_amount) {
            $u->whereHas('transactionType', function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            })->where('status', Transaction::STATUS_APPROVED)
                ->select('user_id', DB::raw('sum(rec_amount) AS total'))
                ->having('total', '>=', $min_amount)
                ->groupBy('user_id');
        });
    }

    public function scopeDepositTo($query, $max_amount)
    {
        return $query->whereHas('transaction', function ($u) use ($max_amount) {
            $u->whereHas('transactionType', function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            })->where('status', Transaction::STATUS_APPROVED)
                ->select('user_id', DB::raw('sum(rec_amount) AS total'))
                ->having('total', '<=', $max_amount)
                ->groupBy('user_id');
        });
    }

    public function scopeWithdrawFrom($query, $min_amount)
    {
        return $query->whereHas('transaction', function ($u) use ($min_amount) {
            $u->whereHas('transactionType', function ($t) {
                $t->keys(['withdrawal', 'withdrawal_correction']);
            })->where('status', Transaction::STATUS_APPROVED)->select('user_id', DB::raw('sum(rec_amount) AS total'))
                ->having('total', '>=', $min_amount)
                ->groupBy('user_id');
        });
    }

    public function scopeWithdrawTo($query, $max_amount)
    {
        return $query->whereHas('transaction', function ($u) use ($max_amount) {
            $u->whereHas('transactionType', function ($t) {
                $t->keys(['withdrawal', 'withdrawal_correction']);
            })->where('status', Transaction::STATUS_APPROVED)->select('user_id', DB::raw('sum(rec_amount) AS total'))
                ->having('total', '<=', $max_amount)
                ->groupBy('user_id');
        });
    }

    public function scopeIdNationalNumber($query, $number)
    {
        return $query->whereHas('user.userExtra', function ($u) use ($number) {
            $u->where('id_number', $number);
        });
    }

    public function scopeIdPassportNumber($query, $number)
    {
        return $query->whereHas('user.userExtra', function ($u) use ($number) {
            $u->where('passport_id', $number);
        });
    }

    public function scopeHasTransactionSource($query, $payment)
    {
        return $query->whereHas('transaction', function ($t) use ($payment) {
            $t->source($payment);
        });
    }

    public function scopeIdentifierId($query, $id)
    {
        return $query->where('id', (int) preg_replace('/[^0-9.]+/', '', $id));
    }

    public function scopeIdentifierIds($query, $ids)
    {
        $ids = array_map('trim', explode(',', $ids));

        return $query->whereIntegerInRaw('id', $ids);
    }

    public function scopeAppClassification($query, $id)
    {
        return $query->whereHas('applicationClassification', function ($c) use ($id) {
            $c->where('classification_option_id', $id);
        });
    }

    public function scopeConfirmLicense($query, $status)
    {
        return $query->where(function ($q) use ($status) {
            $q->whereHas('user', function ($u) use ($status) {
                if ($status === '1') {
                    $u->whereHas('newLicenseConfirmation');
                } elseif ($status === '-1') {
                    $u->whereDoesntHave('newLicenseConfirmation');
                }
            })->whereHas('affiliateWebsite', function ($a) {
                $a->whereHas('regulationEntity', function ($r) {
                    $r->where('name', 'like', '%global%');
                });
            });
        });
    }

    public function scopeAnnex3Ticked($query, $status)
    {
        $status = $status === '1' ? 'approved' : 'rejected';

        return $query->where(function ($q) use ($status) {
            $q->whereHas('stopOutEvent', function ($u) use ($status) {
                $u->where('status', $status);
            });
        });
    }

    public function scopeReferralHash($query, $referral_hash)
    {
        $app_id = $this->getApplicationIdByReferralHash($referral_hash);

        return $query->where('id', $app_id);
    }

    public function scopeName($query, $name)
    {
        return $query->where(function ($a) use ($name) {
            $a->whereHas('user', function ($u) use ($name) {
                $u->name($name);
            })->orWhereHas('company', function ($c) use ($name) {
                $c->name($name);
            });
        });
    }

    public function scopeReferralSource($query, ?string $referral = null)
    {
        if ($referral === null || $referral === '') {
            return $query;
        }

        return $query->where(function ($query) use ($referral): void {
            if ($referral === '1') {
                // No appRelation OR appRelation without parentApplication
                $query->where(function ($q) {
                    $q->whereDoesntHave('referral')->orWhereHas('referral', function ($r): void {
                        $r->where('ref_code', 'organic');
                    });
                })->where(function ($q) {
                    $q->whereDoesntHave('appRelation')->orWhereDoesntHave('appRelation.parentApplication');
                });

                return;
            }

            // Map referral types to their allowed ref_code sets
            $sets = [
                '2' => Referral::$marketing_referrals,
                '3' => Referral::$partnership_referrals,
                '4' => Referral::$mobile_referrals,
                '5' => Referral::$expo_dubai,
            ];

            if (isset($sets[$referral])) {
                $query->whereHas('referral', function ($q) use ($sets, $referral): void {
                    $q->whereIn('ref_code', $sets[$referral]);
                });
            }
        });
    }

    public function scopeAppRole($query, $role)
    {
        return $query->whereHas('user', function ($u) use ($role) {
            $u->where('role_id', (int) $role);
        });
    }

    public function scopeClientId($query, $id)
    {
        return $query->whereHas('user', function ($u) use ($id) {
            $u->where('id', (int) preg_replace('/[^0-9.]+/', '', $id));
        });
    }

    public function scopeConfirmAgentOnSv($query, $status)
    {
        return $query->where(function ($q) use ($status) {
            $q->whereHas('user', function ($u) use ($status) {
                if ($status === '1') {
                    $u->whereHas('userTermConfirmation');
                } elseif ($status === '-1') {
                    $u->whereDoesntHave('userTermConfirmation');
                }
            })->whereHas('affiliateWebsite', function ($a) {
                $a->whereHas('regulationEntity', function ($r) {
                    $r->where('name', 'like', '%global%');
                });
            })->whereHas('appType', function ($t) use ($status) {
                if ($status === '-1') {
                    $t->where('name', 'like', '%agent%');
                }
            });
        });
    }

    public function scopeHasDeposit($query, $time = null)
    {
        $builder = $query->whereHas('transaction', function ($u) {
            $u->whereHas('transactionType', function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            })->where('status', Transaction::STATUS_APPROVED);
        });

        if ($time) {
            $builder->where('created_at', '>', $time);
        }

        return $builder;
    }

    public function scopeHasNotDeposit($query, $time = null)
    {
        $builder = $query->whereDoesntHave('transaction', function ($u) {
            $u->whereHas('transactionType', function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            })->where('status', Transaction::STATUS_APPROVED);
        });

        if ($time) {
            $builder->where('created_at', '>', $time);
        }

        return $builder;
    }

    public function scopeHasWithdrawn($query)
    {
        return $query->whereHas('transaction', function ($a) {
            $a->where('status', Transaction::STATUS_APPROVED)
                ->whereHas('transactionType', function ($t) {
                    $t->keys(['withdrawal', 'withdrawal_correction']);
                });
        });
    }

    public function scopeHasNotWithdrawn($query)
    {
        return $query->whereDoesntHave('transaction', function ($u) {
            $u->where('status', Transaction::STATUS_APPROVED)
                ->whereHas('transactionType', function ($t) {
                    $t->keys(['withdrawal', 'withdrawal_correction']);
                });
        });
    }

    public function scopeLastDepositBeforeDate($query, $date = null)
    {
        if ($date === null) {
            return $query->hasDeposit();
        }

        return $query->whereHas('transaction', function ($u) use ($date) {
            $u->whereHas('transactionType', function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            })->where('status', Transaction::STATUS_APPROVED)->where('created_at', '>=', $date);
        });
    }

    public function scopeLastWithdrawnBeforeDate($query, $date = null)
    {
        if ($date === null) {
            return $query->hasWithdrawn();
        }

        return $query->whereHas('transaction', function ($u) use ($date) {
            $u->whereHas('transactionType', function ($t) {
                $t->keys(['withdrawal', 'withdrawal_correction']);
            })->where('status', Transaction::STATUS_APPROVED)->where('created_at', '>=', $date);
        });
    }

    public function scopeRelationshipChangedCount($query)
    {
        return $query->has('relationLogCount', '>', 1);
    }

    public function scopeHasDepositBeforeDate($query, $date = null)
    {
        if ($date === null) {
            return $query->hasDeposit();
        }

        return $query->whereHas('transaction', function ($u) use ($date) {
            $u->whereHas('transactionType', function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            })->where('status', Transaction::STATUS_APPROVED)->where('created_at', '<=', $date);
        });
    }

    public function scopeHasNotDemo($query)
    {
        return $query->whereDoesntHave('mtAccount', function ($m) {
            $m->activeAccount()->whereHas('mtGroup', function ($g) {
                $g->where('account_type', 'demo');
            });
        });
    }

    public function scopeHasReal($query)
    {
        return $query->whereHas('mtAccount', function ($m) {
            $m->activeAccount()->whereHas('mtGroup', function ($g) {
                $g->where('account_type', 'real');
            });
        });
    }

    public function scopeHasRealOrAgent($query)
    {
        return $query->whereHas('mtAccount', function ($m) {
            $m->activeAccount()->whereHas('mtGroup', function ($g) {
                $g->whereIn('account_type', MtGroup::TRANSACTIONAL_ACCOUNT_TYPES);
            });
        });
    }

    public function scopeHasNotReal($query)
    {
        return $query->whereDoesntHave('mtAccount', function ($m) {
            $m->activeAccount()->whereHas('mtGroup', function ($g) {
                $g->where('account_type', 'real');
            });
        });
    }

    public function scopeHasNotAgent($query)
    {
        return $query->whereDoesntHave('mtAccount', function ($m) {
            $m->activeAccount()->whereHas('mtGroup', function ($g) {
                $g->where('account_type', 'agent');
            });
        });
    }

    public function scopeHasMtWallet($query)
    {
        return $query->whereHas('appMtWallet');
    }

    public function scopeDoesntHaveMtWallet($query)
    {
        return $query->whereDoesntHave('appMtWallet');
    }

    public function scopeHasWallet($query)
    {
        return $query->whereHas('appWallet');
    }

    public function scopeDoesntHaveWallet($query)
    {
        return $query->whereDoesntHave('appWallet');
    }

    public function scopeHasDemo($query)
    {
        return $query->whereHas('mtAccount', function ($m) {
            $m->activeAccount()->whereHas('mtGroup', function ($g) {
                $g->where('account_type', 'demo');
            });
        });
    }

    public function scopeHasMamPamm($query)
    {
        return $query->whereHas('mtAccount', function ($m) {
            $m->activeAccount()->whereHas('mtGroup', function ($g) {
                $g->whereIn('account_type', ['mam', 'pamm']);
            });
        });
    }

    public function scopeHasWalletBalance($query)
    {
        return $query->whereHas('appWallet', function ($m) {
            $m->where('balance', '>', 0);
        });
    }

    public function scopeHasNotWalletBalance($query)
    {
        return $query->whereHas('appWallet', function ($m) {
            $m->where('balance', 0);
        });
    }

    public function scopeMtAccount($query, $mt_account)
    {
        return $query->whereHas('mtAccount', function ($m) use ($mt_account) {
            $mt_account = array_map('trim', explode(',', $mt_account));
            $m->whereIntegerInRaw('login', $mt_account);
        });
    }

    public function scopePhone($query, $phone)
    {
        return $query->whereHas('user', function ($u) use ($phone) {
            $u->phone($phone);
        });
    }

    public function scopeEmail($query, $email)
    {
        return $query->whereHas('user', function ($u) use ($email) {
            $u->where('email', 'like', '%' . $email . '%');
        });
    }

    public function scopeFinancialInfo($query, $info)
    {
        return $query->where(function ($f) use ($info) {
            $f->whereHas('appPaymentBank', function ($b) use ($info) {
                $b->where('account_number', $info);
            })->orWhereHas('appPaymentGateway', function ($g) use ($info) {
                $g->where('account_number', $info);
            });
        });
    }

    public function scopeCountry($query, $country)
    {
        return $query->whereHas('user', function ($u) use ($country) {
            $u->whereHas('country', function ($c) use ($country) {
                $c->where('name', $country);
            });
        });
    }

    public function scopeCountryIds($query, $ids)
    {
        return $query->whereHas('user', function ($u) use ($ids) {
            $u->whereIn('country_id', (array) $ids);
        });
    }

    public function scopeCitizenshipIds($query, $ids)
    {
        return $query->whereHas('user', function ($u) use ($ids) {
            $u->whereIntegerInRaw('citizenship_id', (array) $ids);
        });
    }

    public function scopeCitizenship($query, $country)
    {
        return $query->whereHas('user.userCitizenship', function ($u) use ($country) {
            $u->where('nationality', $country);
        });
    }

    public function scopeIdCardNumber($query, $number)
    {
        return $query->whereHas('user.userExtra', function ($u) use ($number) {
            $u->where('document_number', $number);
        });
    }

    public function scopeIban($query, $iban)
    {
        return $query->whereHas('appPaymentBank', function ($u) use ($iban) {
            $u->where('iban', (string) $iban);
        });
    }

    public function scopeTypeId($query, $id)
    {
        return $query->where('app_type_id', $id);
    }

    public function scopeApproved($query, $approved = null)
    {
        if (!$approved) {
            $approved = Application::APPROVED;
        }

        return $query->where('approved', $approved);
    }

    public function scopeVerified($query, $verified)
    {
        return $query->where('verified', $verified);
    }

    public function scopeDisabled($query)
    {
        return $query->whereHas('disabledApplication');
    }

    public function scopeArchived($query)
    {
        return $query->whereHas('archivedApplication');
    }

    public function scopeSuspended($query)
    {
        return $query->whereHas('suspendedApplication');
    }

    public function scopeActive($query)
    {
        return $query
            ->whereDoesntHave('disabledApplication')
            ->whereDoesntHave('archivedApplication')
            ->whereDoesntHave('suspendedApplication');
    }

    public function scopeDuplicated($query)
    {
        return $query->whereHas('disabledApplication', function ($q) {
            $q->where('comment', 'like', '%duplicate%');
            $q->orWhereHas('statusApplication', function ($s) {
                $s->where('comment', 'like', '%duplicate%');
            });
        });
    }

    public function scopeInActive($query)
    {
        return $query->where(function ($q) {
            $q->whereHas('disabledApplication')
                ->orWhereHas('archivedApplication')
                ->orWhereHas('suspendedApplication');
        });
    }

    public function scopeNotTraded($query)
    {
        return $query->where(function ($m) {
            $m->whereHas('mtAccount', function ($m) {
                $m->notTraded();
            })->orWhereDoesntHave('mtAccount');
        });
    }

    public function scopeNoAvGroup($query)
    {
        return $query->whereDoesntHave('appAvailableGroups');
    }

    public function scopeCompleted($query)
    {
        return $query->where('completed', Application::COMPLETED);
    }

    public function scopeRejected($query)
    {
        return $query->where('approved', Application::REJECTED);
    }

    public function scopeNotRejected($query)
    {
        return $query->where('approved', '!=', Application::REJECTED);
    }

    public function scopeLastTradeBetween($query, $year_sub_three_months, $month_sub_three_months, $year, $month)
    {
        $from = Carbon::createFromFormat('Y-n', "$year_sub_three_months-$month_sub_three_months")->startOfMonth()->toDateTimeString();
        $to = Carbon::createFromFormat('Y-n', "$year-$month")->startOfMonth()->toDateTimeString();

        $mt_real_accounts = MTRealAccount::query()
            ->select(['id', 'mt_account_id'])
            ->whereNotNull('mt_account_id')
            ->where(function ($q) use ($from, $to) {
                $q->whereHas('mt5Deals', function ($q) use ($from, $to) {
                    $q->select('account_id', 'symbol', 'time')
                        ->whereNot('symbol', '')
                        ->whereBetween('time', [$from, $to]);
                })->orWhereHas('mt4Trades', function ($q) use ($from, $to) {
                    $q->select('account_id', 'symbol', 'open_time')
                        ->whereNot('symbol', '')
                        ->whereBetween('open_time', [$from, $to]);
                });
            })
            ->toBase()
            ->pluck('mt_account_id')
            ->toArray();

        return $query->whereHas('mtAccount', function ($m) use ($mt_real_accounts) {
            $m->whereIntegerInRaw('id', $mt_real_accounts);
        });
    }

    public function scopeNeverLoggedInForDays($query, $days = 30)
    {
        return $query->whereHas('latestLogin', function ($l) use ($days) {
            $l->whereDate('created_at', '<=', Carbon::now()->subDays($days)->toDateString());
        });
    }

    public function scopePreviouslyRejected($query)
    {
        return $query->whereHas('orders', function ($o) {
            $o->where('status', '-1')->whereHas('orderType', function ($q) {
                $q->whereIn('key', ['application_verification']);
            });
        });
    }

    public function scopeHasFlagged($query)
    {
        return $query->whereHas('flagType');
    }

    public function scopeHasComments($query)
    {
        return $query->whereHas('comments');
    }

    public function scopeHasActive($query)
    {
        return $query->hasDeposit(now()->subMonth())->traded();
    }

    public function scopeTraded($query)
    {
        return $query->whereHas('mtAccount', function ($m) {
            $m->traded();
        });
    }

    public function scopeLastTradeBefore($query, $date, $application_id = null)
    {
        $mt_account_ids = [];
        if ($application_id) {
            $mt_account_ids = MtAccount::query()
                ->activeAccount()
                ->realAccounts()
                ->where('application_id', $application_id)
                ->pluck('id')
                ->toArray();
        }

        $mt_real_accounts = MTRealAccount::query()
            ->whereHas('mt5Deals', function ($q) use ($date) {
                $q->whereNot('symbol', '')->whereDate('time', '>=', $date);
            })
            ->orWhereHas('mt4Trades', function ($q) use ($date) {
                $q->whereNot('symbol', '')->whereDate('open_time', '>=', $date);
            })
            ->when(!empty($mt_account_ids), function ($q) use ($mt_account_ids) {
                $q->whereIn('mt_account_id', $mt_account_ids);
            })
            ->pluck('mt_account_id')
            ->toArray();

        return $query->whereHas('mtAccount', function ($m) use ($mt_real_accounts) {
            $m->whereIntegerInRaw('id', $mt_real_accounts);
        });
    }

    public function scopeHasNotActive($query, $date = null)
    {
        if (!$date) {
            $date = now()->subMonth();
        }

        return $query->hasNotDeposit($date)->notTraded();
    }

    public function scopeHasRelations($query)
    {
        return $query->where(function ($query) {
            $query->whereHas('parentDealAppRelation')
                ->orWhereHas('followDealAppRelation')
                ->orWhereHas('closeDealAppRelation');
        });
    }

    public function scopeAssignedToDisabledRelation($query)
    {
        return $query->whereHas('appRelation', function ($q) {
            $q->whereHas('closerApplication', function ($p) {
                $p->disabled();
            })->orWhereHas('followerApplication', function ($p) {
                $p->disabled();
            });
        });
    }

    public function scopeHasMoreThanFiveAccounts($query)
    {
        return $query->has('realMtAccount', '>', 5);
    }

    public function scopeUserApplications($query, $user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        // get roles and settings
        $role = $user->role;
        $application_id = $user->application_id;

        return $query->whereHas('user')->where(function ($app) use ($application_id, $role, $user) {
            $role_settings = json_decode($role->settings, true) ?? [];
            $authorized_regions = json_decode($role->authorized_regions, true) ?? [];
            $authorized_roles = json_decode($role->authorized_roles, true) ?? [];
            $managed_websites = $role->website_ids ?? [];

            // if the user has a specific authorized regions
            if (in_array('has_authorized_regions', $role_settings) && !in_array('all', $authorized_regions) || !in_array('has_authorized_regions', $role_settings)) {
                $app->where(function ($r) use ($authorized_regions, $role_settings, $application_id, $role) {
                    $authorized_ams = $role->authorized_ams ?? [];

                    if (!in_array('all', $authorized_regions) && !empty($authorized_regions)) {
                        $r->whereHas('user', function ($user) use ($authorized_regions, $role_settings) {
                            $user->whereIntegerInRaw('country_id', (array) $authorized_regions ?? []);
                            if ($role_settings && !in_array('has_country_scope_only', $role_settings)) {
                                $user->orWhereIntegerInRaw('citizenship_id', (array) $authorized_regions);
                            }
                        });

                        // if the user has country access, they will access users for who doesn't not have a relation
                        if (in_array($role->name, Role::$account_manager_roles)) {
                            $r->doesntHave('appRelation');
                        }
                    }

                    // if the user has assigned children
                    // this case will cover all of my clients and all of the clients under me
                    if ($role_settings && in_array('has_assigned_childrens', $role_settings)) {
                        $r->orWhere(function ($childs) use ($application_id) {
                            $account_app_ids = AppParentRelation::getChildAccounts($application_id);
                            if ($account_app_ids) {
                                $childs->whereIntegerInRaw('applications.id', array_unique((array) $account_app_ids) ?? []);
                            }
                        });
                        $r->orWhere('applications.id', $application_id);
                    }

                    if ($role_settings && in_array('has_assigned_view_ams', $role_settings)) {
                        $r->orWhere(function ($viewer) use ($authorized_ams) {
                            $account_app_ids = AppParentRelation::fetchChildAppIds($authorized_ams);
                            if ($account_app_ids) {
                                $viewer->whereIntegerInRaw('applications.id', array_unique((array) $account_app_ids) ?? []);
                            }
                        });
                    }
                });
            }

            // if the user has access to view some roles
            if ($authorized_roles && !in_array('all', $authorized_roles)) {
                $app->whereHas('user', function ($role) use ($authorized_roles) {
                    $role->whereIntegerInRaw('role_id', (array) $authorized_roles);
                });
            }

            // if the user has access to view clients from a specific websites
            $cross_domain_enabled = config('domain.cross_domain.status')
                && config('domain.cross_domain.url')
                && $user->application->appType->name === AppType::EMPLOYEE;

            if (!in_array('all', $managed_websites) || $cross_domain_enabled) {
                $website_ids = ($cross_domain_enabled && host_name() != config('domain.cross_domain.url'))
                    ? (array) site_current()?->id
                    : $managed_websites;

                if (!in_array('all', $website_ids)) {
                    $app->where(function ($site) use ($website_ids) {
                        $site->whereIntegerInRaw('affiliate_website_id', (array) $website_ids);
                    });
                }
            }

            if (!$role_settings && !$authorized_regions && !$authorized_roles) {
                $app->where('applications.id', $application_id);
            }
        })->orWhere('applications.id', $application_id);
    }

    public function scopeReferredApplications($query, $user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        return $query->when(in_array($user->role->name, Role::$agent_roles), function ($q) {
            return $q->active()->userApplications();
        }, function ($q) use ($user) {
            return $q->active()->whereHas('appRelation', function ($r) use ($user) {
                $r->where('parent_app_id', $user?->application_id);
            });
        });
    }

    public function scopeAppAvailableGroup($query, $name)
    {
        return $query->whereHas('appAvailableGroups.mtGroup', function ($q) use ($name) {
            $q->where('name', $name);
        });
    }

    public function scopeHasWalletOrMtWallet($query)
    {
        return $query->where(function ($r) {
            $r->whereHas('mainAppWallet')->orWhereHas('appMtWallet');
        });
    }

    public function scopeCreatedBetween($query, $from = null, $to = null)
    {
        if ($from) {
            $from = Carbon::parse($from)->startOfDay();
        }

        if ($to) {
            $to = Carbon::parse($to)->endOfDay();
        }

        return $query->when($from || $to, function ($q) use ($from, $to) {
            if ($from && $to) {
                $q->whereBetween('created_at', [$from, $to]);
            } elseif ($from) {
                $q->where('created_at', '>=', $from);
            } elseif ($to) {
                $q->where('created_at', '<=', $to);
            }
        });
    }

    public function scopeDisabledBetween($query, $from = null, $to = null)
    {
        if ($from) {
            $from = Carbon::parse($from)->startOfDay();
        }

        if ($to) {
            $to = Carbon::parse($to)->endOfDay();
        }

        return $query->whereHas('disabledApplication', function ($q) use ($from, $to) {
            if ($from && $to) {
                $q->whereBetween('created_at', [$from, $to]);
            } elseif ($from) {
                $q->where('created_at', '>=', $from);
            } elseif ($to) {
                $q->where('created_at', '<=', $to);
            }
        });
    }

    public function scopeHasFirstDepositBetween($query, $from = null, $to = null)
    {
        if ($from) {
            $from = Carbon::parse($from)->startOfDay();
        }

        if ($to) {
            $to = Carbon::parse($to)->endOfDay();
        }

        return $query->whereIn('id', function ($sub) use ($from, $to) {
            $sub->from('transactions')
                ->select('application_id')
                ->join('transaction_types', 'transactions.transaction_type_id', '=', 'transaction_types.id')
                ->whereIn('transaction_types.key', ['deposit', 'deposit_correction'])
                ->where('transactions.status', Transaction::STATUS_APPROVED)
                ->groupBy('application_id')
                ->when($from, function ($q) use ($from) {
                    $q->havingRaw('MIN(transactions.created_at) >= ?', [$from]);
                })
                ->when($to, function ($q) use ($to) {
                    $q->havingRaw('MIN(transactions.created_at) <= ?', [$to]);
                });
        });
    }

    public function scopeMobileAppInstalled($query)
    {
        return $query->whereHas('mainUser', function ($q) {
            $q->whereHas('mobileDevices');
        });
    }

    public function scopeIsCloserOrFollower($query)
    {
        return $query->active()
            ->where(function ($q) {
                $q->whereHas('closeDealAppRelation')->orWhereHas('followDealAppRelation');
            });
    }

    public function scopeDoesntSignLegalDocs($query)
    {
        return $query->where(function ($l) {
            $l->whereHas('mainUser', function ($u) {
                $u->isNotAnonymous();
                $u->where(function ($u) {
                    $u->whereHas('userExtra', function ($e) {
                        $e->whereNull('legal_docs_signed_at');
                    })
                    ->orWhereDoesntHave('userExtra');
                });
            });
        });
    }

    public function scopeSignedPipsAndPowerTerms($query)
    {
        return $query->whereHas('internalEvents', function ($q) {
            $q->where('event_name', InternalEvent::OPEN_KENYA_SEMINAR)->where('status', 'approved');
        });
    }

    public function scopeSingedInternalEvent($query, $eventName)
    {
        return $query->whereHas('internalEvents', function ($q) use ($eventName) {
            $q->where('event_name', $eventName)
                ->where('status', 'approved');
        });
    }

    public function scopeHasAccountManagerRelation($query)
    {
        return $query->whereHas('user.role', function ($r) {
            $r->whereIn('name', array_merge(Role::$account_manager_roles, Role::$customer_services));
        });
    }

    public function scopeHasReferralRelation($query)
    {
        return $query->where(function ($q) {
            $q->whereHas('user.role', function ($r) {
                $r->whereIn('name', array_merge(Role::$account_manager_roles, Role::$customer_services, Role::$agent_roles));
            })->orWhereHas('appType', function ($t) {
                $t->where('name', 'employee');
            });
        });
    }

    public function scopeUpdateProfileStrength($query, $value)
    {
        $query->update([
            'profile_strength' => $value,
        ]);
    }

    public function scopeDisabledWithdraw($query)
    {
        return $query->whereHas('disableApplicationFeature.disableType', function ($q) {
            $q->where('key', 'disable_withdraw');
        });
    }

    public function scopeHasUtmData($query)
    {
        return $query->whereHas('applicationUtmData');
    }

    public function scopeDoesntHaveUtmData($query)
    {
        return $query->whereDoesntHave('applicationUtmData');
    }

    public function scopeDisabledAutomation($query)
    {
        return $query->whereHas('disableApplicationFeature.disableType', function ($q) {
            $q->where('key', 'disable_automation');
        });
    }

    public function scopeCellxpertId($query, $id)
    {
        return $query->whereHas('cellxpertApplication', function ($c) use ($id) {
            $c->where('affiliate_id', $id);
        });
    }

    public function scopeEligibleNotSyncedManaf($query)
    {
        return $query->hasDeposit()
            ->hasReal()
            ->approved()
            ->completed()
            ->doesntHave('manafApplication')
            ->whereHas('affiliateWebsite', function ($q) {
                $q->where('iso', 'jo');
            });
    }

    public function scopeTotalTransactionsGreaterThan($query, int $amount, array|string $types)
    {
        return $query->whereHas('transaction', function ($u) use ($amount, $types) {
            $u->whereHas('transactionType', function ($t) use ($types) {
                $t->keys($types);
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->select('user_id', DB::raw('sum(usd_amount) AS total'))
            ->having('total', '>=', $amount)->groupBy('user_id');
        });
    }

    public function scopeIsTempAssign($query)
    {
        $from_ids = TemporaryAssignedLead::activeVacation()->pluck('from_id')->toArray();

        $apps = DB::table('app_parent_relations')
            ->whereIntegerInRaw('parent_app_id', $from_ids)
            ->whereNull('deleted_at')
            ->pluck('child_app_ids')
            ->collect()
            ->map(fn ($lead) => json_decode($lead))
            ->flatten()
            ->all();

        return $query->whereIntegerInRaw('id', $apps);
    }

    public function scopeSwitchedToAgent($query, $from = null, $to = null)
    {
        return $query->whereRelation('appType', 'name', AppType::AGENT)
            ->where(function (Builder $subQuery) use ($from, $to) {
                $activities = ActivityLog::query()
                    ->where('subject_type', static::class)
                    ->where('description', 'updated')
                    ->whereJsonLength('properties->old->app_type_id', '>', 0)
                    ->whereJsonLength('properties->attributes->app_type_id', '>', 0)
                    ->whereJsonContains('properties->attributes->app_type_id', 6)
                    ->when($from && $to, function ($q) use ($from, $to) {
                        $q->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to);
                    })->when($from && !$to, function ($q) use ($from) {
                        $q->whereDate('created_at', '>=', $from);
                    })->when(!$from && $to, function ($q) use ($to) {
                        $q->whereDate('created_at', '<=', $to);
                    })
                    ->pluck('subject_id');

                $subQuery->whereIntegerInRaw('id', $activities);
            });
    }

    public function scopeHasMt4Accounts($query)
    {
        return $query->whereHas('mtAccount', function ($m) {
            $m->activeAccount()->whereHas('mtGroup.tradingPlatform', function ($p) {
                $p->where('name', 'mt4');
            });
        });
    }

    public function scopeHasMt5Accounts($query)
    {
        return $query->whereHas('mtAccount', function ($m) {
            $m->activeAccount()->whereHas('mtGroup.tradingPlatform', function ($p) {
                $p->where('name', 'mt5');
            });
        });
    }

    public function scopeWithDoNotContactFlag($query)
    {
        return $query->withExists([
            'appOpportunityOption as is_do_not_contact' => function ($q) {
                $q->whereRelation('opportunityOption', 'name', OpportunityOption::DO_NOT_CONTACT);
            }
        ]);
    }

    public function scopeEligibleForIngotAe($query)
    {
        return $query
            // Must be a client under the global website, created on/after 2025-02-28
            ->whereDate('created_at', '>=', '2025-02-28')
            ->whereHas('user.role', fn ($q) => $q->whereIn('name', Role::$client_roles))
            ->whereHas('affiliateWebsite', fn ($q) => $q->where('iso', 'global'))
            // AND (referred by Ingot AE OR application linked to an AE)
            ->where(function ($q) {
                $q->whereHas('referral', fn ($r) => $r->whereIn('ref_code', Referral::$ingot_ae_referrals))
                ->orWhereHas('appRelation.parentApplication.mainUser.role', function ($relation) {
                    $relation->where('display_name', 'like', '%AE%');
                })
                ->orWhereHas('appRelation.closerApplication.mainUser.role', function ($relation) {
                    $relation->where('display_name', 'like', '%AE%');
                });
            });
    }
}
