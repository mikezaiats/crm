<?php

namespace App\Services\HedgingAutomation;

use App\Helpers\ExchangeRateHelper;
use App\Models\Comment;
use App\Models\Currency;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\DTO\RuleViolation;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;
use App\Services\HedgingAutomation\Rules\IB\IBRulesCollection;
use App\Services\HedgingAutomation\Rules\Individual\IndividualRulesCollection;
use App\Services\HedgingAutomation\Rules\InternalTransfers\Cash\CashRulesCollection;
use App\Services\HedgingAutomation\Rules\InternalTransfers\Trading\TradingRulesCollection;

class HedgingAutomationService
{
    public function evaluate(Transaction $transaction, float|int|null $amount, int|string $currencyId = null): bool
    {
        $user = $transaction->user;
        $amountInUsd = $this->convertAmountToUsd($currencyId, $amount);
        $rules = $this->rulesFor($transaction, $user);

        if (empty($rules) || !$amountInUsd) {
            return false;
        }

        $transactionType = $transaction->transactionType->key;
        $violation = null;

        foreach ($rules as $rule) {
            if ($rule->matches($user, $amountInUsd, $transactionType, $transaction)) {
                $violation = $rule->violation();

                break;
            }
        }

        if ($violation) {
            $this->handleViolation($transaction, $violation, $user);

            return true;
        }

        $this->forwardToDefaultAssignee($transaction, $user);

        return false;
    }

    /**
     * @return BaseHedgingRule[]
     */
    private function rulesFor(Transaction $transaction, User $user): array
    {
        $type = $transaction->transactionType->name;

        return match ($type) {
            Transaction::WITHDRAW => $user->can('access-agent-account')
                ? IBRulesCollection::all()
                : IndividualRulesCollection::all(),

            Transaction::INTERNAL_TRANSFER => $transaction->isSenderCashAccount()
                ? CashRulesCollection::all()
                : TradingRulesCollection::all(),

            default => []
        };
    }

    /**
     * Handle a rule violation by assigning to the specified role.
     */
    private function handleViolation(Transaction $transaction, RuleViolation $violation, User $user): void
    {
        $comment = "Hedging Automation: {$violation->reason}. Assigned to {$violation->role}";

        $roleId = Role::query()
            ->where('name', $violation->role)
            ->value('id');

        $transaction->update([
            'role_id' => $roleId,
            'status' => Transaction::STATUS_PENDING,
        ]);

        Comment::query()->create([
            'comment' => $comment,
            'model_id' => $transaction->id,
            'model_type' => Transaction::class,
            'admin_user_id' => $user->id,
            'action_type' => Comment::ACTION_TYPE_COMMENT,
        ]);
    }

    /**
     * Forward the transaction to the default assignee when no violations are found.
     */
    private function forwardToDefaultAssignee(Transaction $transaction, User $user): void
    {
        $assigneeRole = $transaction->role->name;
        if ($transaction->transactionType->key != 'internal_transfer') {
            $assigneeRole = 'jr-payment-analyst';
        }

        $roleId = Role::query()->where('name', $assigneeRole)->value('id');

        if ($transaction->role_id === $roleId) {
            // it will not change anything, so skip
            return;
        }

        $transaction->update([
            'role_id' => $roleId,
        ]);

        $comment = 'Hedging Automation: Transaction moved automatically to ' . $assigneeRole;
        Comment::query()->create([
            'comment' => $comment,
            'model_id' => $transaction->id,
            'model_type' => Transaction::class,
            'admin_user_id' => $user->id,
            'action_type' => Comment::ACTION_TYPE_COMMENT,
        ]);
    }

    /**
     * Convert the amount to USD using exchange rates.
     */
    private function convertAmountToUsd(int|string|null $currencyId, float|int|null $amount): ?float
    {
        if (! $currencyId || !$amount) {
            return $amount;
        }

        $currencyCode = Currency::query()
            ->where('id', $currencyId)
            ->value('code');

        $exchangeRateResult = ExchangeRateHelper::getExchangeRate([
            'transfer_amount' => $amount,
            'from_currency' => $currencyCode,
            'to_currency' => 'USD',
        ]);

        if ($exchangeRateResult['status'] !== 'success') {
            return null;
        }

        return $exchangeRateResult['data']['net_amount'];
    }
}
