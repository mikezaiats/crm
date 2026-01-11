<?php

namespace App\Services\HedgingAutomation\Rules\InternalTransfers\Cash;

class CashRulesCollection
{
    public static function all(): array
    {
        return [
            new WithdrawalEqualsFreeMarginRule(),
            new HighWithdrawalRule(),
        ];
    }
}
