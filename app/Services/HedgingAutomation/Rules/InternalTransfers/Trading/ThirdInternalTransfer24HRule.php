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
        $applicationId = $transaction->senderMtAccount->application_id;

        $query = Transaction::query()
            ->where('application_id', $applicationId)
            ->whereHas('transactionType', fn ($t) => $t->whereIn('key', (array) $transactionType))
            ->where('created_at', '>=', now()->subDays(1))
            ->where('status', Transaction::STATUS_APPROVED);

        if ($query->count() < 2) {
            return false;
        }

        $totalValue = $query->sum('usd_amount') + $amount;

        if ($totalValue >= self::THIRD_WITHDRAWAL_24H_THRESHOLD_USD) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Third internal transfer within 24 hours with total value exceeding $1,000.');
        }

        return false;
    }
}
