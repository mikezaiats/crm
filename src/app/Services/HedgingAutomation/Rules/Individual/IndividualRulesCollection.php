<?php

namespace App\Services\HedgingAutomation\Rules\Individual;

use App\Services\HedgingAutomation\Rules\Common\HasRedFlagRule;
use App\Services\HedgingAutomation\Rules\Common\InactiveAccountRule;
use App\Services\HedgingAutomation\Rules\Common\LargeNegativeBalanceRule;
use App\Services\HedgingAutomation\Rules\Common\MaxProfitRule;
use App\Services\HedgingAutomation\Rules\Common\NegativeEquityRule;
use App\Services\HedgingAutomation\Rules\Common\SeventhWithdrawalRule;
use App\Services\HedgingAutomation\Rules\Common\WithdrawalLimitRule;

class IndividualRulesCollection
{
    public static function all(): array
    {
        return [
            new HasRedFlagRule(),
            new WithdrawalLimitRule(),
            new ThirdWithdrawal24hRule(),
            new SeventhWithdrawalRule(),
            new ProfitWithdrawalThresholdRule(),
            new MaxProfitRule(),
            new InactiveAccountRule(),
            new HighVolumePerDepositRule(),
            new ExcessiveScalpingRule(),
            new NegativeEquityRule(),
            new LargeNegativeBalanceRule(),
        ];
    }
}
