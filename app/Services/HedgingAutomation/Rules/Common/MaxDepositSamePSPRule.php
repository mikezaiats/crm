<?php

namespace App\Services\HedgingAutomation\Rules\Common;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class MaxDepositSamePSPRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'jr-payment-analyst';

    private const MAX_AMOUNT_PERCENTAGE = 0.25;

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $totalDeposits = Transaction::where('application_id', $user->application_id)
            ->where('source', $transaction->source)
            ->whereHas('transactionType', function ($query) {
                $query->where('name', Transaction::DEPOSIT);
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->sum('usd_amount');

        $allowedAmount = $totalDeposits * self::MAX_AMOUNT_PERCENTAGE;

        if ($amount > $allowedAmount) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Withdrawal amount exceeds allowed limit (Total deposits + 25%) for the same PSP');
        }

        return $this->pass(self::ASSIGNEE_ROLE, 'Checks have been completed successfully.');
    }
}
