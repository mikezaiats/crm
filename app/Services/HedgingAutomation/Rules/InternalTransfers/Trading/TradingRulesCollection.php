<?php

namespace App\Services\HedgingAutomation\Rules\InternalTransfers\Trading;

use App\Services\HedgingAutomation\Rules\Common\HasFlagRuleByHedging;
use App\Services\HedgingAutomation\Rules\Common\InactiveAccountRule;
use App\Services\HedgingAutomation\Rules\Common\LargeNegativeBalanceRule;
use App\Services\HedgingAutomation\Rules\Common\MaxProfitRule;
use App\Services\HedgingAutomation\Rules\Common\NegativeEquityRule;
use App\Services\HedgingAutomation\Rules\Common\SeventhWithdrawalRule;
use App\Services\HedgingAutomation\Rules\Common\WithdrawalLimitRule;

class TradingRulesCollection
{
    public static function all(): array
    {
        return [
            new HasFlagRuleByHedging(),
            new WithdrawalLimitRule(),
            new ThirdInternalTransfer24HRule(),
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
