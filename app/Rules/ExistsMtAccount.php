<?php

namespace App\Rules;

use App\Models\MtAccount;
use Illuminate\Contracts\Validation\Rule;

class ExistsMtAccount implements Rule
{
    protected $trading_platform;

    public function __construct($trading_platform)
    {
        $this->trading_platform = $trading_platform;
    }

    public function passes($attribute, $value)
    {
        return MtAccount::query()
            ->login($value)
            ->activeAccount()
            ->whereExists(function ($query) {
                $query->selectRaw(1)
                    ->from('mt_groups')
                    ->whereColumn('mt_groups.id', 'mt_accounts.mt_group_id')
                    ->where('mt_groups.trading_platform_id', $this->trading_platform);
            })
            ->exists();
    }

    public function message()
    {
        return 'The selected account is invalid.';
    }
}
