<?php

namespace App\Services\HedgingAutomation\Rules\IB;

use App\Services\HedgingAutomation\Rules\Common\FruadIndicatorRule;
use App\Services\HedgingAutomation\Rules\Common\HasFlagRuleByHedging;
use App\Services\HedgingAutomation\Rules\Common\HasRedFlagRuleByPayment;
use App\Services\HedgingAutomation\Rules\Common\HeldBalanceRule;
use App\Services\HedgingAutomation\Rules\Common\MatchExpectedBalanceRule;
use App\Services\HedgingAutomation\Rules\Common\CardholderMatchRule;
use App\Services\HedgingAutomation\Rules\Common\MaxDepositSamePSPRule;
use App\Services\HedgingAutomation\Rules\Common\ThirdWithdrawalOrMaxAmount24hRule;

class IBRulesCollection
{
    public static function all(): array
    {
        return [
            new HasFlagRuleByHedging(),
            new IBCommission24HRule(),
            new IBCommission7DRule(),
            new WithdrawalLimitIBRule(),
            new IBRebateToNetDepositRule(),
            new IBRebate30DaysLimitRule(),
            new IBScalpingVolumeRule(),
            new IBScalpingTradesRule(),
            new IBQuickWithdrawalRule(),
            new ThirdWithdrawalOrMaxAmount24hRule(),
            new MaxDepositSamePSPRule(),
            new HasRedFlagRuleByPayment(),
            new CardholderMatchRule(),
            new HeldBalanceRule(),
            new FruadIndicatorRule(),
            new MatchExpectedBalanceRule(),
        ];
    }
}
