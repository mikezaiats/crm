<?php

namespace App\Services\HedgingAutomation\Rules\Individual;

use App\Services\HedgingAutomation\Rules\Common\FruadIndicatorRule;
use App\Services\HedgingAutomation\Rules\Common\HasFlagRuleByHedging;
use App\Services\HedgingAutomation\Rules\Common\HasRedFlagRuleByPayment;
use App\Services\HedgingAutomation\Rules\Common\HeldBalanceRule;
use App\Services\HedgingAutomation\Rules\Common\InactiveAccountRule;
use App\Services\HedgingAutomation\Rules\Common\LargeNegativeBalanceRule;
use App\Services\HedgingAutomation\Rules\Common\MatchExpectedBalanceRule;
use App\Services\HedgingAutomation\Rules\Common\CardholderMatchRule;
use App\Services\HedgingAutomation\Rules\Common\MaxDepositSamePSPRule;
use App\Services\HedgingAutomation\Rules\Common\MaxProfitRule;
use App\Services\HedgingAutomation\Rules\Common\NegativeEquityRule;
use App\Services\HedgingAutomation\Rules\Common\SeventhWithdrawalRule;
use App\Services\HedgingAutomation\Rules\Common\ThirdWithdrawalOrMaxAmount24hRule;
use App\Services\HedgingAutomation\Rules\Common\WithdrawalLimitRule;

class IndividualRulesCollection
{
    public static function all(): array
    {
        return [
            new HasFlagRuleByHedging(),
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
