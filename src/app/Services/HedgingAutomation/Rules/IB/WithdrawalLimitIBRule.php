<?php

namespace App\Services\HedgingAutomation\Rules\IB;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class WithdrawalLimitIBRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'hedging';

    private const LIMIT_USD = 25000;

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        if ($amount > self::LIMIT_USD) {
            return $this->fail(self::ASSIGNEE_ROLE, 'IB withdrawal amount exceeds $25,000 USD');
        }

        return false;
    }
}
