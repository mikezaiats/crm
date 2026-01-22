<?php

namespace App\Services\HedgingAutomation\Rules\Common;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class WithdrawalLimitRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'hedging';

    private const WITHDRAWAL_LIMIT_USD = 25000;

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        if ($amount > self::WITHDRAWAL_LIMIT_USD) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Withdrawal amount exceeds $25,000 USD');
        }

        return false;
    }
}
