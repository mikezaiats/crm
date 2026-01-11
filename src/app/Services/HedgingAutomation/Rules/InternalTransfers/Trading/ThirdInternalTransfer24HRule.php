<?php

namespace App\Services\HedgingAutomation\Rules\InternalTransfers\Trading;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class ThirdInternalTransfer24HRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'hedging';

    private const THIRD_WITHDRAWAL_24H_THRESHOLD_USD = 1000;

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $transactions = Transaction::clientLastTransactions($user->application_id, 1, $transactionType);

        if ($transactions->count() < 2) {
            return false;
        }

        $totalValue = $transactions->sum('rec_amount') + $amount;

        if ($transactions->count() >= 2 && $totalValue >= self::THIRD_WITHDRAWAL_24H_THRESHOLD_USD) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Third internal transfer within 24 hours with total value exceeding $1,000.');
        }

        return false;
    }
}
