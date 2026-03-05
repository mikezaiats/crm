<?php

namespace App\Services\HedgingAutomation\Rules\Common;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class ThirdWithdrawalOrMaxAmount24hRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'jr-payment-analyst';

    private const THIRD_WITHDRAWAL_24H_THRESHOLD_USD = 300;

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $transactions = Transaction::clientLastTransactions($user->application_id, 1, $transactionType);

        $totalValue = $transactions->sum('rec_amount') + $amount;

        if ($transactions->count() >= 2 || $totalValue > self::THIRD_WITHDRAWAL_24H_THRESHOLD_USD) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Client has made 2 or more withdrawals in the last 24 hours OR the total withdrawal amount exceeds $300 in the last 24 hours');
        }

        return $this->pass(self::ASSIGNEE_ROLE, 'Checks have been completed successfully.');
    }
}
