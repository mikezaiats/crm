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
        $lastTransactionAmount = Transaction::where('application_id', $user->application_id)
            ->where('source', $transaction->source)
            ->whereHas('transactionType', function ($query) {
                $query->where('name', Transaction::DEPOSIT);
            })
            ->latest()
            ->value('amount') ?? 0;

        if ($lastTransactionAmount > 0 && $amount > $lastTransactionAmount * self::MAX_AMOUNT_PERCENTAGE) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Deposit amount exceeds 25% of the last deposit amount for the same PSP');
        }

        return $this->pass(self::ASSIGNEE_ROLE, 'Checks have been completed successfully.');
    }
}
