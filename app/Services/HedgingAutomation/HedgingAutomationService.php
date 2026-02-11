<?php

namespace App\Services\HedgingAutomation;

use App\Helpers\ExchangeRateHelper;
use App\Models\Comment;
use App\Models\Currency;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\DTO\RulePass;
use App\Services\HedgingAutomation\DTO\RuleViolation;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;
use App\Services\HedgingAutomation\Rules\IB\IBRulesCollection;
use App\Services\HedgingAutomation\Rules\Individual\IndividualRulesCollection;
use App\Services\HedgingAutomation\Rules\InternalTransfers\Cash\CashRulesCollection;
use App\Services\HedgingAutomation\Rules\InternalTransfers\Trading\TradingRulesCollection;
use Illuminate\Support\Facades\Log;

class HedgingAutomationService
{
    private $transaction;

    public function evaluate(Transaction $transaction, float|int|null $amount, $currencyId = null): bool
    {
        $this->transaction = $transaction;

        $user = $transaction->user;
        $amountInUsd = $this->convertAmountToUsd($currencyId, $amount);
        $rules = $this->rulesFor($transaction, $user);

        if (empty($rules) || !$amountInUsd) {
            $comment = 'No applicable hedging rules or failed to convert amount to USD.';
            $this->addComment($comment);

            return false;
        }

        $transactionType = $transaction->transactionType->key;
        $violation = null;
        $passedRules = null;

        foreach ($rules as $rule) {
            if ($rule->matches($user, $amountInUsd, $transactionType, $transaction)) {
                // if a rule matches with violation details, get the violation details and break, else if it matches with pass continue to next rule
                if ($rule->violation()) {
                    $violation = $rule->violation();

                    break;
                } else {
                    // keep overwriting passedRules with the latest matched rule that has passInfo, so that if there are no violations, we can forward to the role from the last matched rule with passInfo
                    $passedRules = $rule->passInfo();
                }
            }
        }

        if ($violation) {
            $this->handleViolation($transaction, $violation, $user);

            return true;
        }

        $this->forwardToDefaultAssignee($transaction, $passedRules);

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
        $roleId = Role::query()->where('name', $violation->role)->value('id');

        if (!$roleId) {
            $comment = "Automation: No valid role found for assignment to {$violation->role}.";
            $this->addComment($comment);

            return;
        }

        // Atomic update - only updates if status is still pending/processing.
        // PROCESSING transactions are reverted to PENDING when a violation is found,
        // as they require manual review by the assigned team.
        $affectedRow = Transaction::query()
            ->where('id', $transaction->id)
            ->whereIn('status', [Transaction::STATUS_PENDING, Transaction::STATUS_PROCESSING])
            ->first();

        if (!$affectedRow) {
            $comment = 'Automation: transaction status changed before processing.';
            $this->addComment($comment);

            return;
        }

        $affectedRow->role_id = $roleId;
        $affectedRow->status = Transaction::STATUS_PENDING;

        if ($affectedRow->isDirty()) {
            $affectedRow->save();
        }

        $comment = "Automation: {$violation->reason}.";
        $this->addComment($comment);
    }

    /**
     * Forward the transaction to the default assignee when no violations are found.
     */
    private function forwardToDefaultAssignee(Transaction $transaction, RulePass $passedRules): void
    {
        $assigneeRole = $transaction->role->name;
        if ($transaction->transactionType->key != 'internal_transfer' && empty($passedRules)) {
            $assigneeRole = 'jr-payment-analyst';
        }

        $roleId = Role::query()->where('name', $assigneeRole)->value('id');
        $assigneeRoleFromPassInfo = $passedRules->role ?? $assigneeRole;
        $assigneeRoleId = Role::query()->where('name', $assigneeRoleFromPassInfo)->value('id') ?? $roleId;

        if (!$roleId) {
            $comment = "Automation: No valid assignee role found for forwarding to {$assigneeRole}.";
            $this->addComment($comment);

            return;
        }

        // Atomic update - only updates if status is still pending and role changed
        $affectedRow = Transaction::query()
            ->where('id', $transaction->id)
            ->where('status', Transaction::STATUS_PENDING)
            ->where('role_id', '!=', $roleId)
            ->first();

        if (!$affectedRow) {
            $comment = 'Automation: transaction not pending or already assigned to another role.';
            $this->addComment($comment);

            return;
        }

        $affectedRow->role_id = $assigneeRoleId;

        if ($affectedRow->isDirty()) {
            $affectedRow->save();
        }

        $comment = 'Automation: Transaction moved automatically to ' . $assigneeRole;
        $this->addComment($comment);
    }

    /**
     * Convert the amount to USD using exchange rates.
     */
    private function convertAmountToUsd(int|string|null $currencyId, float|int|null $amount): ?float
    {
        if (!$currencyId || !$amount) {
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

    private function addComment(string $comment): void
    {
        Log::channel('tx_automation')->notice("Transaction {$this->transaction->id} failed: $comment");

        Comment::query()->create([
            'comment' => $comment,
            'model_id' => $this->transaction->id,
            'model_type' => Transaction::class,
            'admin_user_id' => $this->transaction->user_id,
            'action_type' => Comment::ACTION_TYPE_COMMENT,
        ]);
    }
}
