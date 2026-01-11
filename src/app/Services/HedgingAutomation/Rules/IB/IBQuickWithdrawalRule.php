<?php

namespace App\Services\HedgingAutomation\Rules\IB;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Helpers\QueryHelper;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class IBQuickWithdrawalRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'partnership-product';

    private const CLIENT_DEPOSIT_WITHDRAW_WINDOW_HOURS = 24;

    private QueryHelper $queryHelper;

    public function __construct()
    {
        $this->queryHelper = new QueryHelper();
    }

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $applicationId = $user->application_id;
        $referredClientIds = $this->queryHelper->getReferredClientApplicationIds($applicationId);

        if (empty($referredClientIds)) {
            return false;
        }

        foreach ($referredClientIds as $clientId) {
            $recentDeposits = Transaction::query()
                ->where('application_id', $clientId)
                ->whereHas('transactionType', fn ($q) => $q->where('key', strtolower(Transaction::DEPOSIT)))
                ->where('created_at', '>=', now()->subDays(7))
                ->where('status', Transaction::STATUS_APPROVED)
                ->get();

            foreach ($recentDeposits as $deposit) {
                $hasQuickWithdrawal = Transaction::query()
                    ->where('application_id', $clientId)
                    ->whereHas('transactionType', fn ($q) => $q->where('key', strtolower(Transaction::WITHDRAW)))
                    ->whereBetween('created_at', [$deposit->created_at, $deposit->created_at->addHours(self::CLIENT_DEPOSIT_WITHDRAW_WINDOW_HOURS)])
                    ->where('status', Transaction::STATUS_APPROVED)
                    ->exists();

                if ($hasQuickWithdrawal) {
                    return $this->fail(self::ASSIGNEE_ROLE, 'Referred clients withdrew within 24 hours after deposit (potential bonus abuse)');
                }
            }
        }

        return false;
    }
}
