<?php

namespace App\Services\HedgingAutomation\Rules\Common;

use App\Models\AppType;
use App\Models\CommissionTransaction;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class MatchExpectedBalanceRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'jr-payment-analyst';

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $application = $user->application;
        $applicationId = $application->id;

        $appWallet = $application->mainAppWallet;
        if (!$appWallet) {
            return $this->pass(self::ASSIGNEE_ROLE, 'No wallet found, skipping expected balance check.');
        }

        $walletBalance = (float) $appWallet->balance;

        $negativeTypeIds = TransactionType::query()->where('direction', 'out')->where('key', '!=', 'commission')->pluck('id')->toArray();
        $positiveTypeIds = TransactionType::query()->where('direction', 'in')->where('key', '!=', 'commission')->pluck('id')->toArray();

        $totals = Transaction::query()
            ->selectRaw('
                sum(case when transaction_type_id IN (' . implode(',', (array) $negativeTypeIds) . ') then req_amount else 0 end) as total_out,
                sum(case when transaction_type_id IN (' . implode(',', (array) $positiveTypeIds) . ') then rec_amount else 0 end) as total_in
            ')
            ->where('application_id', $applicationId)
            ->where('status', Transaction::STATUS_APPROVED)
            ->groupBy('application_id')
            ->first();

        $totalOut = $totals ? (float) $totals->total_out : 0;
        $totalIn = $totals ? (float) $totals->total_in : 0;

        // Commissions only apply to partner/agent app types
        $totalCommissions = 0;
        if (in_array($application->appType->name, AppType::$partnerAppTypes)) {
            $cxCommissions = (float) $application->transaction()->whereHas('transactionType', function ($type) {
                $type->whereIn('name', ['commission']);
            })
            ->where('status', Transaction::STATUS_APPROVED)
            ->sum('req_amount');


            $totalCommissions = $application->commissionTransactions
                ->where('paid', CommissionTransaction::COMMISSION_PAID)
                ->sum('commission');
            $totalCommissions += $cxCommissions;
        }

        $heldAmount = $application->transaction()->whereHas('transactionType', function ($type) {
            $type->whereIn('key', ['held']);
        })->sum('req_amount');

        $unheldAmount = $application->transaction()->whereHas('transactionType', function ($type) {
            $type->whereIn('key', ['unheld']);
        })->sum('rec_amount');

        $totalOfHeld = $heldAmount - $unheldAmount;

        $pendingWithdrawals = (float) $application->transaction()->whereHas('transactionType', function ($type) {
            $type->whereIn('key', ['withdrawal', 'withdrawal_correction']);
        })->whereIn('status', [Transaction::STATUS_PENDING,Transaction::STATUS_PROCESSING])->sum('req_amount');

        $expectedBalance = ($totalIn + $totalCommissions + $totalOfHeld) - $totalOut - $pendingWithdrawals;

        if (abs($expectedBalance - $walletBalance) > 0.01) {
            return $this->fail(
                self::ASSIGNEE_ROLE,
                'Expected balance (' . number_format($expectedBalance, 2) . ') does not match wallet balance (' . number_format($walletBalance, 2) . ').'
            );
        }

        return $this->pass(self::ASSIGNEE_ROLE, 'Checks have been completed successfully.');
    }
}
