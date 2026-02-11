<?php

namespace App\Services\HedgingAutomation\Rules\InternalTransfers\Cash;

use App\Services\HedgingAutomation\Rules\Common\FruadIndicatorRule;
use App\Services\HedgingAutomation\Rules\Common\HeldBalanceRule;
use App\Services\HedgingAutomation\Rules\Common\MatchExpectedBalanceRule;
use App\Services\HedgingAutomation\Rules\Common\MaxDepositSamePSPRule;
use App\Services\HedgingAutomation\Rules\Common\ThirdWithdrawalOrMaxAmount24hRule;

class CashRulesCollection
{
    public static function all(): array
    {
        return [
            new WithdrawalEqualsFreeMarginRule(),
            new ThirdWithdrawalOrMaxAmount24hRule(),
            new MaxDepositSamePSPRule(),
            new FruadIndicatorRule(),
            new MatchExpectedBalanceRule(),
            new HeldBalanceRule()
        ];
    }
}
