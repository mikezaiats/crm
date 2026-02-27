<?php

namespace App\Models\Scopes;

use App\Enums\MtGroupEnum;

trait MtGroupScopes
{
    public function scopeTestingClassification($query, $isTestingUser)
    {
        return $query->when($isTestingUser, function ($query) {
            $query->where('classification', 'testing');
        }, function ($query) {
            $query->where('classification', '!=', 'testing');
        });
    }

    public function scopeIbCode($query, $ib_code)
    {
        return $query->where('ib_code', $ib_code);
    }

    public function scopeHasTractionReport($query)
    {
        return $query->where('report_to_traction', true);
    }

    public function scopeEnabledFor($query, $enabled_for)
    {
        return $query->where('enabled_for', (int) $enabled_for);
    }

    public function scopeDisplayName($query, $name)
    {
        return $query->where('display_name', 'like', '%' . $name . '%');
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeActive($query)
    {
        return $query->where('status', MtGroupEnum::Active->value);
    }

    public function scopeHasIbCode($query)
    {
        return $query->whereNotNull('ib_code');
    }

    public function scopeGroupIds($query, $group)
    {
        return $query->whereIn('id', $group);
    }

    public function scopeGroupId($query, $id)
    {
        return $query->where('id', $id);
    }

    public function scopeEntity($query, $entity_id)
    {
        if ($entity_id === 'others') {
            $entity_id = null;
        }

        return $query->where('affiliate_website_id', $entity_id);
    }

    public function scopeName($query, ?string $name)
    {
        $escaped = addcslashes($name, '\\%_');

        return $query->where('name', 'like', '%' . $escaped . '%');
    }

    public function scopeClassification($query, $classification)
    {
        return $query->where('classification', $classification);
    }

    public function scopeType($query, $account_type)
    {
        return $query->where('account_type', $account_type);
    }

    public function scopeTradingPlatform($query, $id)
    {
        return $query->where('trading_platform_id', $id);
    }

    public function scopeCurrencyId($query, $id)
    {
        return $query->where('currency_id', $id);
    }

    public function scopeFirstFreeTrader($query, $value = null)
    {
        if ($value === null) {
            return $query; // don't filter
        }

        return $query->where('first_free_trader', $value);
    }

    public function scopeGroupAllocation($query)
    {
        return $query->where('mt_group_allocation_id', null);
    }

    public function scopeAllowChangeLeverage($query, $value)
    {
        return $query->where('allow_change_leverage', $value);
    }

    public function scopeAllowSelectLeverageOnReg($query, $value)
    {
        return $query->where('allow_leverage_on_reg', $value);
    }

    public function scopeHasCashback($query, $value)
    {
        return $query->where('cashback', $value);
    }

    public function scopeExecutionType($query, $value)
    {
        return $query->where('execution_type', $value);
    }

    public function scopeNotifyMarginCall($query, $value)
    {
        return $query->where('notify_margin_call', (int) $value);
    }

    public function scopeStopOutLevel($query, $value)
    {
        return $query->where('margin_level', '>=', $value);
    }

    public function scopeAllowSwapFreeRequest($query, $value)
    {
        return $query->where('allow_swap_free_request', $value);
    }

    public function scopeDefaultOnRegister($query, $value)
    {
        return $query->where('default_on_register', $value);
    }

    public function scopeHasNoAccounts($query)
    {
        return $query->whereDoesntHave('mtAccounts');
    }

    public function scopeHasNoAvailableGroups($query)
    {
        return $query->whereDoesntHave('appAvailableGroups');
    }

    public function scopeIsRealAccount($query)
    {
        return $query->where('account_type', 'not like', '%' . 'demo' . '%');
    }

    public function scopeIncentive($query, $value)
    {
        return $query->where('incentive', $value);
    }
}
