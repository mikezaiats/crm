<?php

namespace App\Services\HedgingAutomation\Rules\InternalTransfers\Cash;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class HighWithdrawalRule extends BaseHedgingRule
{
    private const CASH_ACCOUNT_HIGH_WITHDRAWAL_THRESHOLD = 100000;

    private const ASSIGNEE_ROLE = 'hedging';

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        if ($amount >= self::CASH_ACCOUNT_HIGH_WITHDRAWAL_THRESHOLD) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Cash account withdrawal exceeds $100,000 USD');
        }

        return false;
    }
}
