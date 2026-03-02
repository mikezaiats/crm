<?php

namespace App\Services\HedgingAutomation\Rules\Common;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class SeventhWithdrawalRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'hedging';

    private const SEVENTH_WITHDRAWAL_THRESHOLD_USD = 5000;

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        if ($transactionType === 'internal_transfer') {
            $applicationId = $transaction->senderMtAccount->application_id;
        } else {
            $applicationId = $transaction->application_id;
        }

        $query = Transaction::query()
            ->where('application_id', $applicationId)
            ->whereHas('transactionType', fn ($t) => $t->whereIn('key', (array) $transactionType))
            ->where('created_at', '>=', now()->subDays(30))
            ->where('status', Transaction::STATUS_APPROVED);

        if ($query->count() < 6) {
            return false;
        }

        $cumulativeTotal = $query->sum('rec_amount') + $amount;

        if ($cumulativeTotal > self::SEVENTH_WITHDRAWAL_THRESHOLD_USD) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Seventh withdrawal with cumulative total exceeding $5,000.');
        }

        return false;
    }
}
