<?php

namespace App\Services\HedgingAutomation\Rules\IB;

use App\Services\HedgingAutomation\Rules\Common\HasRedFlagRule;

class IBRulesCollection
{
    public static function all(): array
    {
        return [
            new HasRedFlagRule(),
            new IBCommission24HRule(),
            new IBCommission7DRule(),
            new WithdrawalLimitIBRule(),
            new IBRebateToNetDepositRule(),
            new IBRebate30DaysLimitRule(),
            new IBScalpingVolumeRule(),
            new IBScalpingTradesRule(),
            new IBQuickWithdrawalRule(),
        ];
    }
}
