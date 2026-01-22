<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MtAgentRestriction extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $table = 'mt_agent_settings';

    public const RESTRICTION = 'restrictions';

    public const PERMISSION = 'permissions';

    public const CLIENT_RESTRICTIONS = [
        'deposit',
        'withdraw',
        'fund_transfer',
        'open_trading_account',
    ];

    public const CLIENT_PERMISSIONS = [
        'fund_transfer_to_agent_wallet',
    ];

    public const IB_RESTRICTIONS = [
        'fund_transfer',
    ];

    public const IB_PERMISSIONS = [
        // transfer funds from agent to client account
        'fund_transfer_from_agent_to_client_mt',
        // transfer funds from agent wallet to client wallet
        'fund_transfer_from_agent_to_client_wallet',
        // transfer funds from and to mam
        'fund_transfer_from_and_to_mam',
    ];

    public const WALLET_RESTRICTIONS = [
        'deposit',
        'withdraw',
        'fund_transfer_to_agent_wallet',
        'fund_transfer_from_agent_to_client_wallet',
    ];

    public const MT_RESTRICTIONS = [
        'fund_transfer',
        'open_trading_account',
        'fund_transfer_from_agent_to_client_mt',
        'fund_transfer_from_and_to_mam'
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'restrictions' => 'array',
        'permissions' => 'array',
        'ib_restrictions' => 'array',
        'ib_permissions' => 'array',
        'exception_app_ids' => 'array',
        'exception_group_ids' => 'array',
    ];

    public static function isAuthorized($permission, $user = null, $data = []): array
    {
        // set default permissions
        if (in_array($permission, [...self::CLIENT_PERMISSIONS, ...self::IB_PERMISSIONS])) {
            $authorized = false;
        } else {
            $authorized = true;
        }

        $exceptionAppIds = $exceptionGroupIds = [];

        if (!$user) {
            $user = auth()->user();
        }
        $user_role = $user->role->name;

        $applicationId = $user->application_id;

        // it just implemented on the clients under the IB
        if ($user->isUnderAgent($user->application) && in_array($user_role, Role::$client_roles)) {
            // get parent of this application
            $parentApp = $user->application->appRelation->parentApplication;

            // get parent settings
            $mtAgentRestriction = $parentApp->mtAgentRestriction;

            if ($mtAgentRestriction) {
                $clientRestrictionList = $mtAgentRestriction->restrictions ?? [];
                $clientPermissionList = $mtAgentRestriction->permissions ?? [];
                $exceptionAppIds = $mtAgentRestriction->exception_app_ids ?? [];
                $exceptionGroupIds = $mtAgentRestriction->exception_group_ids ?? [];

                if (in_array($permission, [...self::CLIENT_RESTRICTIONS, ...self::IB_RESTRICTIONS])) {
                    $authorized = !in_array($permission, $clientRestrictionList);
                } elseif (in_array($permission, [...self::CLIENT_PERMISSIONS, ...self::IB_PERMISSIONS])) {
                    $authorized = in_array($permission, $clientPermissionList);
                }

                // if application id in exception Ids return true and restrictions in wallet restriction
                if (in_array($applicationId, $exceptionAppIds) && in_array($permission, self::WALLET_RESTRICTIONS)) {
                    // if I check restriction and app id in excepted ids => means he is excepted from this restriction
                    if (in_array($permission, self::CLIENT_RESTRICTIONS)) {
                        $authorized = true;

                        // if I check permissions and app id in excepted ids => means he is excepted from this permissions
                    } elseif (in_array($permission, self::CLIENT_PERMISSIONS)) {
                        $authorized = false;
                    }
                }

                $app_available_groups = $user->application->appAvailableGroups()->pluck('mt_group_id')->toArray();
                // if application has mt group and this group in exception group ids and key in mt restriction
                if (!empty(array_intersect($app_available_groups, $exceptionGroupIds)) && (in_array($permission, self::MT_RESTRICTIONS))) {
                    // if I check restriction and app group id in excepted groups => means he is excepted from this restriction
                    if (in_array($permission, self::CLIENT_RESTRICTIONS)) {
                        $authorized = true;

                        // if I check permissions and app group id in excepted groups => means he is excepted from this permission
                    } elseif (in_array($permission, self::CLIENT_PERMISSIONS)) {
                        $authorized = false;
                    }
                }
            }
        }

        // if user is agent
        if ($user_role == 'agent') {
            $mtAgentRestriction = self::where('application_id', $user->application_id)->first();

            if ($mtAgentRestriction) {
                $ibPermissionList = $mtAgentRestriction?->ib_permissions ?? [];
                $ibRestrictionList = $mtAgentRestriction?->ib_restrictions ?? [];

                if (in_array($permission, self::IB_RESTRICTIONS)) {
                    $authorized = !in_array($permission, $ibRestrictionList);
                } elseif (in_array($permission, self::IB_PERMISSIONS)) {
                    $authorized = in_array($permission, $ibPermissionList);
                }
            }
        }

        return [
            'authorized' => $authorized,
            'exception_mt_groups' => $exceptionGroupIds,
            'excepted_applications' => $exceptionAppIds,
            'ib_restrictions' => $mtAgentRestriction->ib_restrictions ?? [],
            'ib_permissions' => $mtAgentRestriction->ib_permissions ?? [],
        ];
    }

    public static function getAgentExceptedAppIds($application_id)
    {
        return self::query()->where('application_id', $application_id)->pluck('exception_app_ids')->first();
    }

    public static function getAgentExceptedGroupIds($application_id)
    {
        return self::query()->where('application_id', $application_id)->pluck('exception_group_ids')->first();
    }

    public function mtAccount(): BelongsTo
    {
        return $this->belongsTo(MtAccount::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function getRestrictionsAttribute($value)
    {
        return json_decode($value, true);
    }

    public function getClientCanDepositAttribute()
    {
        return in_array('deposit', (array) $this->restrictions);
    }

    public function getClientCanWithdrawAttribute()
    {
        return in_array('withdraw', (array) $this->restrictions);
    }

    public function getClientCanFundTransferAttribute()
    {
        return in_array('fund_transfer', (array) $this->restrictions);
    }

    public function getClientCanOpenTradingAccountAttribute()
    {
        return in_array('open_trading_account', $this->restrictions);
    }

    public function getClientCanFundTransferToAgentWalletAttribute()
    {
        return in_array('fund_transfer_to_agent_wallet', (array) $this->permissions);
    }

    public function getIbCanFundTransferAttribute()
    {
        return in_array('fund_transfer', (array) $this->ib_restrictions);
    }

    public function getIbCanFundTransferFromAgentToClientMtAttribute()
    {
        return in_array('fund_transfer_from_agent_to_client_mt', (array) $this->ib_permissions);
    }

    public function getIbCanFundTransferFromMamToClientMtAttribute()
    {
        return in_array('fund_transfer_from_and_to_mam', (array) $this->ib_permissions);
    }

    public function getIbCanFundTransferToClientWalletAttribute()
    {
        return in_array('fund_transfer_from_agent_to_client_wallet', (array) $this->ib_permissions);
    }
}
