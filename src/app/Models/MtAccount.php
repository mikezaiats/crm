<?php

namespace App\Models;

use App\Models\Scopes\MtAccountScopes;

use Exception;
use Throwable;
use App\Jobs\MailingJob;
use App\Traits\ActivityLog;
use App\Helpers\CacheHelper;
use App\Traits\TimezoneAware;
use App\MetaTrader\MetaTrader4;
use App\MetaTrader\MetaTrader5;
use App\Models\Views\MtDetails;
use App\Mail\IbCodeChangeReminder;
use App\Traits\MetaTraderRelations;
use Illuminate\Database\Eloquent\Model;
use App\Models\MTSync\Demo\MTDemoAccount;
use App\Models\MTSync\Real\MTRealAccount;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Casts\ConfidentialMaskCast;

class MtAccount extends Model
{
    use SoftDeletes;
    use MtAccountScopes;
    use TimezoneAware;
    use ActivityLog;
    use MetaTraderRelations;

    public const MAX_NUM_ACCOUNTS = 5;

    public const MAX_LIMIT_DYNAMIC_LEVERAGE = 500;

    public const TYPES = [
        'agent' => 'Agent Accounts',
        'real' => 'Real Accounts',
        'demo' => 'Demo Accounts',
        'wallet' => 'Wallet Accounts',
        'mam' => 'MAM Accounts',
        'cash' => 'Cash Accounts',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'login' => ConfidentialMaskCast::class,
    ];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($mt_account) {
            $mt_account->ibOffer()->delete();
            $mt_account->watchListMtAccounts()->delete();
            $mt_account->mtAccountMarginCall()->delete();
            $mt_account->mtAccountMamAttachs()->delete();
            $mt_account->mtAccountAccountAttach()->delete();
            $mt_account->mtGroupShareds()->delete();
            $mt_account->tempFundRecMtAccount()->delete();
            $mt_account->tempFundSenderMtAccount()->delete();

            if ($mt_account->mtGroup?->account_type == 'demo') {
                $sync = new MTDemoAccount();
            } else {
                $sync = new MTRealAccount();
            }

            $sync::query()->where('mt_account_id', $mt_account->id)->update(['mt_account_id' => null]);

            MtGroup::query()->where('mt_account_id', $mt_account->id)->update(['mt_account_id' => null]);
        });
    }

    public static function getAccountType($login)
    {
        $mt_account = self::query()->where('login', $login)->firstOrFail();
        if ($mt_account) {
            $account_type = $mt_account->mtGroup?->account_type;

            return $account_type;
        }
    }

    public function coveringMtAccounts(): BelongsToMany
    {
        return $this->belongsToMany(
            MtAccount::class,
            'covering_mt_accounts',
            'covering_mt_account_id',
            'covered_mt_account_id'
        )->using(CoveringMtAccount::class);
    }

    public function coveredMtAccounts(): BelongsToMany
    {
        return $this->belongsToMany(
            MtAccount::class,
            'covering_mt_accounts',
            'covered_mt_account_id',
            'covering_mt_account_id'
        )->using(CoveringMtAccount::class);
    }

    public static function getUserMtAccounts(User $user)
    {
        $user_mt_accounts = [];
        if (!empty($user->application) && !empty($user->application->mtAccount)) {
            $user_mt_accounts = $user->application->mtAccount;
        }

        return $user_mt_accounts;
    }

    public static function getUserRealMtAccounts($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        $user_mt_accounts = [];

        if (!empty($user->application) && !empty($user->application->mtAccount)) {
            $user_mt_accounts = $user->application->mtAccount()->activeAccount()->whereHas('mtGroup', function ($g) {
                $g->isRealAccount();
            })->get();
        }

        return $user_mt_accounts;
    }

    public static function getUserMtWalletAccount($user = null)
    {
        $accounts = [];

        if (!$user) {
            $user = auth()->user();
        }

        $accounts = $user->application->mtAccount()
            ->activeAccount()
            ->whereHas('mtGroup', function ($g) {
                $g->where('account_type', 'wallet');
            })
            ->with('mtGroup.currency')->get()->map(function ($f) {
                if ($f->mtGroup->account_type == 'wallet') {
                    $f->login = Transaction::E_WALLET;
                }

                return $f;
            });

        if ($accounts->isEmpty()) {
            $accounts = self::getUserRealMtAccounts($user);
        }

        return $accounts;
    }

    public static function getUserTransactionalAccounts($user = null)
    {
        $user ??= auth()->user();

        $accounts = $user->application
            ->mtAccount()
            ->activeAccount()
            ->whereHas('mtGroup', function ($query) {
                $query->whereIn('account_type', MtGroup::TRANSACTIONAL_ACCOUNT_TYPES);
            })
            ->withAggregate('mtGroup', 'account_type')
            ->get()
            ->mapWithKeys(function ($account) {
                $isWalletAccount = $account->mt_group_account_type === 'wallet';

                return [
                    $account->id => $isWalletAccount ? Transaction::E_WALLET : $account->login,
                ];
            })
            ->toArray();

        if ($user->application->mainAppWallet && !in_array(Transaction::E_WALLET, $accounts, true)) {
            $accounts = ['wallet' => Transaction::E_WALLET] + $accounts;
        }

        arsort($accounts);

        return $accounts;
    }

    public static function getMtAvailableMargin($mt_account_id)
    {
        $free_margin = 0;

        $mtAccount = MtAccount::query()->where('id', $mt_account_id)->with([
            'mtGroup.tradingPlatform',
        ])->first();

        if ($mtAccount) {
            if ($mtAccount->mtGroup->tradingPlatform->name == 'mt4') {
                $mt4 = new MetaTrader4();
                $result = $mt4->getAccountDetails($mtAccount->login, $mtAccount->mtGroup);
                $result = json_decode((string) $result, true);
                if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                    $free_margin = $result['data']['freemargin'];
                }
            } else {
                $mt5 = new MetaTrader5();
                $result = $mt5->getAccountInformation($mtAccount->login, $mtAccount->mtGroup);
                $result = json_decode((string) $result, true);
                if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                    $free_margin = $result['data']['MarginFree'];
                }
            }
        }

        return $free_margin;
    }

    public static function getMtAvailableEquityWithCurrency($mt_account_id)
    {
        $mtAccount = MtAccount::query()
            ->where('id', $mt_account_id)->with([
                'mtGroup.tradingPlatform',
            ])->first();

        if ($mtAccount) {
            if ($mtAccount->mtGroup->tradingPlatform->name == 'mt4') {
                $mt4 = new MetaTrader4();
                $result = $mt4->getAccountDetails($mtAccount->login, $mtAccount->mtGroup);
                $result = json_decode((string) $result, true);
                if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                    $balance = $result['data']['equity'] ?? 0;
                }
            } else {
                $mt5 = new MetaTrader5();
                $result = $mt5->getAccountInformation($mtAccount->login, $mtAccount->mtGroup);
                $result = json_decode((string) $result, true);
                if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                    $balance = $result['data']['Equity'] ?? 0;
                }
            }
        }

        return [
            'balance' => $balance ?? null,
            'currency' => $mtAccount ? $mtAccount->mtGroup->currency_id : null,
        ];
    }

    public static function getMtAvailableLeverage($mtAccount)
    {
        return resolve(CacheHelper::class)->remember(
            key: "mt_accounts:{$mtAccount->id}:leverage",
            callback: function () use ($mtAccount) {
                if ($mtAccount) {
                    if ($mtAccount->mtGroup->tradingPlatform->name == 'mt4') {
                        $mt4 = new MetaTrader4();
                        $result = $mt4->getAccountDetails($mtAccount->login, $mtAccount->mtGroup);
                        $result = json_decode((string) $result, true);
                        if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                            $leverage = $result['data']['leverage'];
                        }
                    } else {
                        $mt5 = new MetaTrader5();
                        $result = $mt5->getClientInformation($mtAccount->login, $mtAccount->mtGroup);
                        $result = json_decode((string) $result, true);
                        if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                            $leverage = $result['data']['Leverage'];
                        }
                    }
                }

                return $leverage ?? null;
            },
            tags: ["{$mtAccount->application_id}:mt_accounts_leverages"],
            ttl: now()->addDay()
        );
    }

    public static function getInternalTransferMtRecipients($transfer_from)
    {
        $user = User::query()->with('application.mainAppWallet')->findOrFail(auth()->id());

        $fundTransferRestriction = MtAgentRestriction::isAuthorized('fund_transfer', $user);
        abort_if(!$fundTransferRestriction['authorized'], 403);

        $isFundTransferRestricted = in_array('fund_transfer', $fundTransferRestriction['ib_restrictions']);

        $restrictedMamTransfer = MtAgentRestriction::isAuthorized('fund_transfer_from_and_to_mam', $user)['authorized'];

        $applicationId = $user->application_id;

        if (!$transfer_from) {
            return [];
        }

        $recipients = [];

        // if the transfer from e-wallet
        if ($transfer_from === 'wallet') {
            $recipients = MtAccount::where('application_id', $applicationId)
                ->activeAccount()
                ->when($fundTransferRestriction['exception_mt_groups'], function ($query) use ($fundTransferRestriction) {
                    return $query->whereIn('mt_group_id', $fundTransferRestriction['exception_mt_groups']);
                })
                ->whereHas('mtGroup', function ($g) use ($restrictedMamTransfer) {
                    $g->where('account_type', 'not like', '%demo%');
                    $g->when(!$restrictedMamTransfer, function ($t) {
                        $t->whereNotIn('account_type', MtGroup::MAM_ACCOUNT_TYPES);
                    });
                })
                ->whereHas('application', fn ($q) => $q->hasWalletOrMtWallet())
                ->with([
                    'mtGroup'
                ])
                ->get()
                ->mapWithKeys(function ($account) {
                    if ($account->mtGroup->account_type == 'wallet') {
                        $account->login = Transaction::E_WALLET;
                    }

                    return [$account->id => $account->login];
                })
                ->toArray();

            if (self::canShowWallets($user, $isFundTransferRestricted)) {
                $recipients += self::getWalletOptions($user);
            }
        } else {
            // if the transfer from mt account
            $mtAccount = MtAccount::query()
                ->where('id', $transfer_from)
                ->where('application_id', $applicationId)
                ->activeAccount()
                ->with('mtGroup')
                ->first();

            if ($mtAccount) {
                $appWallet = $user->application->mainAppWallet;
                $accountType = $mtAccount->mtGroup?->account_type;
                $tradingPlatformId = $mtAccount->mtGroup->trading_platform_id;
                $isAgentAccount = in_array($accountType, MtGroup::AGENT_ACCOUNT_TYPES);
                $isWalletAccount = in_array($accountType, MtGroup::WALLET_ACCOUNT_TYPES);

                $assignedAppIds = [$applicationId];
                if ($isAgentAccount && in_array('fund_transfer_from_agent_to_client_mt', $fundTransferRestriction['ib_permissions'])) {
                    $assignedAppIds = AppRelation::query()
                        ->where('parent_app_id', $applicationId)
                        ->pluck('child_app_id')
                        ->toArray();
                }

                if ($isAgentAccount || !$appWallet) {
                    $recipients = MtAccount::query()
                        ->whereIntegerInRaw('application_id', $assignedAppIds)
                        ->activeAccount()
                        ->where('id', '!=', $mtAccount->id)
                        ->whereHas('mtGroup', function ($g) use ($tradingPlatformId, $isAgentAccount, $isWalletAccount, $restrictedMamTransfer) {
                            $g->where('trading_platform_id', $tradingPlatformId);
                            if ($isAgentAccount || $isWalletAccount) {
                                $g->where('account_type', 'not like', '%demo%');
                            } else {
                                $g->where('account_type', 'wallet');
                            }

                            $g->when(!$restrictedMamTransfer, function ($t) {
                                $t->whereNotIn('account_type', MtGroup::MAM_ACCOUNT_TYPES);
                            });
                        })
                        ->with('mtGroup')
                        ->get()
                        ->mapWithKeys(function ($account) use ($user) {
                            if ($account->application_id == $user->application_id && $account->mtGroup->account_type == 'wallet') {
                                $account->login = Transaction::E_WALLET;
                            }

                            return [$account->id => $account->login];
                        })
                        ->toArray();
                }

                if ($appWallet) {
                    $recipients += ['wallet' => trans('content.my_wallet')];
                }
            }
        }

        return $recipients;
    }

    private static function canShowWallets($user, $isFundTransferRestriction)
    {
        return !$user->can('access-africa-regulation')
            && $user->can('is-under-agent')
            && $user->can('access-app-wallet')
            && !$isFundTransferRestriction;
    }

    private static function getWalletOptions($user)
    {
        $recipients = [];

        if ($user->application->appType->name == 'agent') {
            $show_client_wallet = MtAgentRestriction::isAuthorized('fund_transfer_from_agent_to_client_wallet', $user)['authorized'];
            if ($show_client_wallet) {
                $recipients['client_wallet'] = trans('content.client_wallet');
            }
        }

        if ($user->application->appType->name != 'agent'
        || ($user->application->appType->name == 'agent' && $user->isUnderAgent($user->application))) {
            $show_agent_wallet = $user->application->approved == 2 && MtAgentRestriction::isAuthorized('fund_transfer_to_agent_wallet', $user)['authorized'];
            if ($show_agent_wallet) {
                $recipients['agent_wallet'] = trans('content.my_agent_wallet');
            }
        }

        return $recipients;
    }

    public static function getInternalTransferUserRecipients($transfer_to)
    {
        $recipients = [];
        $auth_user = auth()->user();

        if ($transfer_to === 'client_wallet' && $auth_user->application->appType->name === 'agent') {
            $currency_id = $auth_user->application->mainAppWallet?->currency_id;
            $auth_application_id = $auth_user->application_id;

            $recipients = Application::getAllActiveApplications()
                // not me
                ->where('application_id', '!=', $auth_application_id)
                // same entity
                ->where('affiliate_website_id', $auth_user->application->affiliate_website_id)
                // same wallet currency
                ->where(function ($query) use ($currency_id) {
                    $query->whereHas('mainAppWallet', function ($walletQuery) use ($currency_id) {
                        if ($currency_id) {
                            $walletQuery->where('currency_id', $currency_id);
                        }
                    })
                    ->orWhereHas('appMtWallet');
                })
                ->get()
                ->toArray();
        }

        return $recipients;
    }

    // get attached metatrader accounts with mam for a specific user
    public static function getUserRealMtAccountsInAttach($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        $user_mt_accounts = [];

        if (!empty($user->application) && !empty($user->application->mtAccount)) {
            $user_mt_accounts = $user->application->mtAccount()->activeAccount()->whereHas('mtGroup', function ($g) {
                $g->isRealAccount();
            })->whereHas('mtAccountAccountAttach', function ($m) {
                $m->where('status', '1');
            })->get();
        }

        return $user_mt_accounts;
    }

    public static function getUserRealMtAccountsNotInAttach($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        $user_mt_accounts = [];

        if (!empty($user->application) && !empty($user->application->mtAccount)) {
            $user_mt_accounts = $user->application->mtAccount()->activeAccount()->whereHas('mtGroup', function ($g) {
                $g->where('account_type', 'real');
            })->whereDoesntHave('mtAccountAccountAttach')->get();
        }

        return $user_mt_accounts;
    }

    // get attached parent mam accounts for a specific user
    public static function getParentMamMtAccountsInAttach($user = null)
    {
        $mam_accounts = [];

        if (!$user) {
            $user = auth()->user();
        }

        $trading_platforms = TradingPlatform::getUserAvailablePlatforms();
        $account_referral = User::getAccountReferral($user->application_id);
        if ($account_referral) {
            $parent_app_id = $account_referral->application_id;
            $mam_accounts = MtAccount::query()
                ->activeAccount()
                ->where('application_id', $parent_app_id)
                ->whereHas('mtGroup', function ($g) use ($trading_platforms) {
                    $g->whereIn('account_type', ['mam', 'pamm', 'lamm'])
                        ->whereIn('trading_platform_id', array_keys($trading_platforms));
                })->whereHas('mtAccountMamAttachs')->get();
        }

        return $mam_accounts;
    }

    // get available parent mam accounts for a specific user
    public static function getAvailableParentMamMtAccounts($user = null)
    {
        $mam_accounts = new Collection();

        if (!$user) {
            $user = auth()->user();
        }

        $trading_platforms = TradingPlatform::getUserAvailablePlatforms();
        $account_referral = User::getAccountReferral($user->application_id);
        if ($account_referral) {
            $parent_app_id = $account_referral->application_id;

            $mam_accounts = MtAccount::query()
                ->activeAccount()
                ->where('application_id', $parent_app_id)
                ->whereHas('mtGroup', function ($g) use ($trading_platforms) {
                    $g->whereIn('account_type', ['mam', 'pamm', 'lamm'])
                        ->whereIn('trading_platform_id', array_keys($trading_platforms));
                })
                ->whereDoesntHave('mtAccountMamAttachs', function ($m) {
                    $m->where('status', '1');
                })
                ->get();
        }

        return $mam_accounts;
    }

    public static function createUserMtAccount(
        $userObj,
        $groupObj,
        $master_password = null,
        $mt_login = null,
        $restrict_agent_group = false,
        $rights = null
    ) {
        $account_details = [];

        $platform_name = $groupObj->tradingPlatform->name;

        $agentLogin = $groupObj->mtAccount->login ?? null;

        $hasCashBack = $groupObj->cashback == '1' ? true : false;

        // generate a login
        $create_wallet = false;
        if ($groupObj->account_type == 'wallet') {
            // store logs in wallet_tracking log file
            $create_wallet = true;
        }

        $logins_details = [
            'platform' => $platform_name,
            'user' => $userObj,
        ];

        if ($restrict_agent_group) {
            $logins_details['agent'] = $groupObj->mtAccount->login ?? null;
        }

        $login = MtAccount::generateNewMetatraderLogin($logins_details, $create_wallet, $mt_login, trading_serve_name: $groupObj?->tradingServer?->name);

        if (!$master_password) {
            $master_password = random_password();
        }

        $inv_password = random_password();
        $phone_password = random_password();

        $account_data = [
            'application_id' => $userObj->application_id,
            'name' => $userObj->getEnglishUserName(),
            'phone' => $userObj->getUserPhone(),
            'address' => $userObj->getUserAddress() ?? '',
            'city' => $userObj->getUserCity() ?? '',
            'country' => $userObj->getUserCountry(),
            'email' => $userObj->email,
            'agent' => $hasCashBack ? $login : $agentLogin,
            'group' => $groupObj->name,
            'metatrader_password' => $master_password,
            'phone_password' => $phone_password,
            'investor_password' => $inv_password,
            'leverage' => $groupObj->default_leverage,
            'ip_address' => ip_address() ?? '',
            'remote_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'send_reports' => 1,
            'deposit_amount' => 0,
            'state' => '',
            'zip' => '',
            'status' => '',
            'comment' => '',
            'language' => '',
            'company' => $userObj->application->company?->lei_number ?? '',
            'lead_source' => $userObj->application->getLeadSource(),
            'login' => $login,
        ];

        if ($rights) {
            $account_data['rights'] = $rights;
        }

        $meta_trader = match (strtoupper($platform_name)) {
            'MT4' => new MetaTrader4(),
            'MT5' => new MetaTrader5(),
        };

        $real_acc = $meta_trader->createRealAccount($account_data, $groupObj);
        $real_acc = json_decode((string) $real_acc, true);
        if ($real_acc['status'] == 'success') {
            $account_details = [
                'status' => true,
                'data' => [
                    'login' => $real_acc['data']['Login'],
                    'master_password' => $master_password,
                    'inv_password' => $inv_password,
                ],
            ];
        } else {
            $account_details = [
                'status' => false,
                'message' => $real_acc['message'] ?? null,
            ];
        }

        return json_encode($account_details);
    }

    public static function generateNewMetatraderLogin(
        $login_details,
        $create_wallet = false,
        $mt_login = null,
        $prefix = null,
        $trading_serve_name = null
    ) {
        $new_login = $agent = null;

        if (array_key_exists('platform', $login_details)) {
            if (array_key_exists('user', $login_details)) {
                $auth_user = $login_details['user'];
            } else {
                $auth_user = User::query()->where('id', auth()->id())->first();
            }

            $accounts_limit = 999;
            $min_limit = 0;
            $max_limit = +$accounts_limit;

            $platform = strtolower($login_details['platform']);

            if (!$prefix) {
                $prefix = (int) filter_var($platform, FILTER_SANITIZE_NUMBER_INT);
            }

            // get numbering for agent
            if (array_key_exists('agent', $login_details) && !empty($login_details['agent'])) {
                $agent = $login_details['agent'];
                if (array_key_exists('num_code', $login_details) && !empty($login_details['num_code'])) {
                    $num_code = (int) $login_details['num_code'];
                } else {
                    $num_code = $agent;
                }

                $accounts_limit = IbOffer::query()->whereHas('mtAccount', function ($m) use ($agent) {
                    $m->where('login', $agent);
                })->pluck('accounts_limit')->first() ?? $accounts_limit;

                $min_limit = $num_code + 1;
                $max_limit = $num_code + $accounts_limit;
            } else {
                // get entity numbering limit
                $auth_user?->loadMissing('application.affiliateWebsite.regulationEntity.tradingPlatformNumbering');

                $aff_website_entity = $auth_user?->application?->affiliateWebsite?->regulationEntity;
                if ($aff_website_entity) {
                    $platform_numbering = $aff_website_entity->tradingPlatformNumbering;
                    if ($platform_numbering) {
                        $min_limit = $prefix . $platform_numbering->minimum;
                        $max_limit = $prefix . $platform_numbering->maximum;
                    }
                }
            }

            // remove 0 from middle index of the string $mt_account->login substr_replace
            // if under agent, we will remove the 5th position, retail we will remove 4th one
            if ($create_wallet) {
                $position = ($agent ? 5 : 4);
                $new_login = substr_replace($mt_login, '', $position, 1);
            }

            if (is_null($new_login) && $trading_serve_name) {
                // Combine existing and archived logins into a single query for efficiency
                $exists_logins = MtAccount::query()
                    ->whereBetween('login', [$min_limit, $max_limit])
                    ->whereHas('mtGroup.tradingServer', function ($s) use ($trading_serve_name) {
                        $s->where('name', $trading_serve_name);
                    })
                    ->withTrashed()
                    ->pluck('login')
                    ->toArray();

                $archived_logins = ArchivedMtAccount::query()
                    ->whereHas('tradingServer', function ($s) use ($trading_serve_name) {
                        $s->where('name', $trading_serve_name);
                    })
                    ->pluck('login')
                    ->toArray();

                // send a notification email if the usage limit is reached
                $used_count = count($exists_logins);
                $exists_logins = array_flip(array_merge($exists_logins, $archived_logins));
                $total_available = $max_limit - $min_limit + 1;
                $threshold = ceil($total_available * 0.95); // 95% threshold
                if ($used_count >= $threshold) {
                    $cs_email = site_config('site_support_email');
                    dispatch(new MailingJob($cs_email, new IbCodeChangeReminder($agent, $used_count, $max_limit, $auth_user)))
                    ->onQueue(config('queue.connections.database.queue_notify'));
                }

                // Iterate through range and find the first unused login
                for ($l = $min_limit; $l <= $max_limit; $l++) {
                    if (!isset($exists_logins[$l])) {
                        $new_login = $l;

                        break;
                    }
                }
            }
        }

        return $new_login;
    }

    public static function generateNewIbCode($login_details)
    {
        $new_login = null;

        if (array_key_exists('platform', $login_details)) {
            if (array_key_exists('user', $login_details)) {
                $auth_user = $login_details['user'];
            } else {
                $auth_user = auth()->user();
            }

            $accounts_limit = IbCode::MAX_CLIENTS_UNDER_IB;
            $min_limit = 0;
            $max_limit = +$accounts_limit;
            $platform = strtolower($login_details['platform']);
            $platform_prefix = (int) filter_var($platform, FILTER_SANITIZE_NUMBER_INT);

            # get entity numbering limit
            $aff_website_entity = $auth_user->application->affiliateWebsite?->regulationEntity;
            if ($aff_website_entity) {
                $platform_numbering = $aff_website_entity->tradingPlatformNumbering;
                $min_limit = $platform_prefix . $platform_numbering->minimum + 2001000;
                $max_limit = $platform_prefix . $platform_numbering->maximum + 2000000;
                $min_limit = intval($min_limit / 1000) * 1000;
                $max_limit = intval($max_limit / 1000) * 1000;
            }

            $existing_logins = MTRealAccount::query()->whereNotNull('mt_account_id')->whereBetween('login', [$min_limit, $max_limit])->pluck('login', 'login');

            $ib_logins = [];
            foreach ($existing_logins as $login) {
                $code = intval($login / 1000) * 1000;
                $ib_logins[$code] = $code;
            }

            for ($l = $min_limit; $l <= $max_limit; $l = $l + 1000) {
                $ib_code = IbCode::query()->where('code', $l)->exists();
                if (!array_key_exists($l, $ib_logins) && !$ib_code) {
                    $new_login = $l;

                    break;
                }
            }
        }

        return $new_login;
    }

    public static function getRetentionAccountsByPlatform($platform)
    {
        return MtAccount::query()
            ->activeAccount()
            ->whereHas('mtGroup.tradingPlatform', function ($q) use ($platform) {
                $q->where('name', $platform);
            })->whereHas('application', function ($a) {
                $a->active()
                ->whereHas('appRelation.followerApplication.mainUser.role', function ($r) {
                    $r->whereIn('name', Role::$retention_assigned_roles);
                });
            })
            ->pluck('login')->toArray();
    }

    public static function getMaxRealAccounts($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        return ($user->application?->mtAccountLimit?->mt_account_limit
        ?? $user->application?->AppRelation?->parentApplication?->mtAccountLimit?->mt_account_limit)
        ?? self::MAX_NUM_ACCOUNTS;
    }

    public static function getMtRealAccountsPlatformBased($user = null)
    {
        $mt_accounts = [];

        if (!$user) {
            $user = auth()->user();
        }

        $accounts = MtAccount::query()
            ->activeAccount()
            ->where('application_id', $user->application_id)
            ->whereHas('mtGroup', function ($g) {
                $g->where('account_type', 'real');
            })
            ->with('mtGroup.tradingPlatform')->get();

        foreach ($accounts as $account) {
            $mt_accounts[$account->mtGroup->tradingPlatform->name][] = $account->login;
        }

        return $mt_accounts;
    }

    public static function getByLogin($login)
    {
        return self::query()->where('login', $login)->first();
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }

    public function manafActivityLogs()
    {
        return $this->morphMany(ManafActivityLog::class, 'model');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function mtGroupShareds()
    {
        return $this->hasMany(MtGroupShared::class);
    }

    public function mtAccountMarginCall()
    {
        return $this->hasMany(MtAccountMarginCall::class);
    }

    public function transactionSenderMtAccount()
    {
        return $this->hasOne(Transaction::class, 'sender_mt_account_id');
    }

    public function coveringSymbols()
    {
        return $this->hasOne(CoveringSymbol::class, 'covering_mt_account_id');
    }

    public function mtDetails()
    {
        return $this->hasOne(MtDetails::class, 'login', 'login');
    }

    public function profit()
    {
        return $this->mtDetails?->total_profit;
    }

    public function tradedVolumes()
    {
        return $this->mtDetails?->total_volumes;
    }

    public function lastTradedAt()
    {
        return $this->mtDetails?->last_trade_at;
    }

    public function transactionRecMtAccount()
    {
        return $this->hasOne(Transaction::class, 'rec_mt_account_id');
    }

    public function transactionLogSenderMtAccount()
    {
        return $this->hasOne(TransactionLog::class, 'sender_mt_account_id');
    }

    public function tempFundRecMtAccount()
    {
        return $this->hasMany(TemporaryFund::class, 'rec_mt_account_id');
    }

    public function tempFundSenderMtAccount()
    {
        return $this->hasMany(TemporaryFund::class, 'sender_mt_account_id');
    }

    public function transactionLogRecMtAccount()
    {
        return $this->hasOne(TransactionLog::class, 'rec_mt_account_id');
    }

    public function mtGroup()
    {
        return $this->belongsTo(MtGroup::class)->withTrashed();
    }

    public function agentMtGroup()
    {
        return $this->hasOne(MtGroup::class, 'mt_account_id', 'id');
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function ibOffer()
    {
        return $this->hasOne(IbOffer::class);
    }

    public function watchListMtAccounts()
    {
        return $this->hasMany(WatchListMtAccount::class);
    }

    public function mtAccountMamAttachs()
    {
        return $this->hasMany(MtAccountMamAttached::class, 'mam_account_id');
    }

    public function mtAccountAccountAttach()
    {
        return $this->hasOne(MtAccountMamAttached::class);
    }

    public function isMetaWallet()
    {
        $this->loadMissing('mtGroup');

        return $this->mtGroup->account_type === 'wallet';
    }

    public function mtAccountsRealCount($application_id = null)
    {
        return $this->where('application_id', $application_id)
        ->whereHas('mtGroup', function ($query) {
            $query->where('account_type', 'real');
        })
        ->count();
    }

    public function manafApplication()
    {
        return $this->belongsTo(ManafApplication::class, 'application_id', 'application_id');
    }

    public static function insertNewMtAccount($type, $mt_details)
    {
        $login = $mt_details['login'];
        $application_id = $mt_details['application_id'];
        $mt_group_id = $mt_details['mt_group_id'];
        $send_reports = $mt_details['send_reports'] ?? 0;

        $mtGroup = MtGroup::find($mt_group_id);

        if ($mtGroup) {
            // delete the old account if its exists
            MtAccount::query()
                ->where('login', $login)
                ->whereHas('mtGroup', function ($query) use ($type, $mtGroup) {
                    $query->where('account_type', (string) $type)
                        ->where('trading_platform_id', $mtGroup->trading_platform_id)
                        ->where('trading_server_id', $mtGroup->trading_server_id);
                })
                ->delete();

            // add the new trading account
            $new_account = new MtAccount();
            $new_account->login = $login;
            $new_account->application_id = $application_id;
            $new_account->mt_group_id = $mt_group_id;
            $new_account->send_reports = $send_reports;
            $new_account->save();

            return $new_account;
        }

        return;
    }

    public static function updateMtAccountInfo($data, Application $application)
    {
        if (is_local_env()) {
            return;
        }

        $application->loadMissing([
            'realWithWalletMtAccounts.mtGroup.tradingPlatform:id,name'
        ]);

        $mt_accounts = $application->realWithWalletMtAccounts->mapToGroups(function ($item, $key) {
            return [$item->mtGroup->tradingPlatform->name => $item];
        });

        $mt4 = new MetaTrader4();
        $mt5 = new MetaTrader5();

        $name = null;

        if (array_key_exists('name', $data)) {
            $name = $data['name'];
        } else {
            if (isset($data['first_name'])) {
                $name = $data['first_name'];
            }

            if (isset($data['last_name'])) {
                $name = $name . ' ' . $data['last_name'];
            }
        }

        $prepared_array = [
            'name' => $name,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'country' => isset($data['country_id']) ? Country::query()->where('id', $data['country_id'])->value('name') : null,
            'city' => $data['city'] ?? null,
            'address' => $data['address'] ?? null,
            'company' => $data['company'] ?? null,
        ];

        # update each mt account info mt4 & mt5
        foreach ($mt_accounts as $platform => $accounts) {
            foreach ($accounts as $account) {
                try {
                    $prepared_array['login'] = $account->login;

                    if ($platform == 'mt5') {
                        $mt5->updateAccountInformation($prepared_array, $account->mtGroup);
                    }

                    if ($platform == 'mt4') {
                        $mt4->updateAccountInformation($prepared_array, $account->mtGroup);
                    }
                } catch (Throwable $th) {
                }
            }
        }
    }

    public function isLeverageChangedToMax(): bool
    {
        try {
            $this->loadMissing('mtGroup.tradingPlatform');

            $accountLeverage = MtAccount::getMtAvailableLeverage($this) ?? null;

            if (!$accountLeverage) {
                return false;
            }

            return $accountLeverage >= self::MAX_LIMIT_DYNAMIC_LEVERAGE;
        } catch (Exception $exception) {
            return false;
        }
    }
}
