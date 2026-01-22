<?php

namespace App\Helpers;

use App\Models\PaymentGatewayWithdrawalLimit;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class WithdrawalLimitHelper
{
    public static function checkWithdrawalLimit($paymentGatewayId, $userId, $withdrawalAmount, $currencyId): array
    {
        $user = User::query()->find($userId);

        $withdrawalAmountUSD = ExchangeRateHelper::convertToUSD($withdrawalAmount, $currencyId);

        if ($withdrawalAmountUSD === null) {
            return [
                'allowed' => false,
                'error' => true,
                'message' => 'Unable to process withdrawal limit check. Currency conversion failed.',
            ];
        }

        // Get active withdrawal limits for this payment method
        $limits = PaymentGatewayWithdrawalLimit::query()
            ->enabled()
            ->forUser($user)
            ->forPaymentGateway($paymentGatewayId)
            ->get();

        if ($limits->isEmpty()) {
            return [
                'allowed' => true,
                'message' => null,
            ];
        }

        $withdrawalTransactionType = TransactionType::query()->where('key', 'withdrawal')->first();

        if (!$withdrawalTransactionType) {
            return [
                'allowed' => true,
                'message' => null,
            ];
        }

        foreach ($limits as $limit) {
            // Calculate time range based on interval
            $startDate = self::getStartDate($limit->limit_interval);

            // Get existing withdrawals in this period (both pending and approved)
            $existingWithdrawals = Transaction::query()
                ->where('user_id', $userId)
                ->where('source', $paymentGatewayId)
                ->where('transaction_type_id', $withdrawalTransactionType->id)
                ->whereIn('status', [Transaction::STATUS_PENDING, Transaction::STATUS_APPROVED])
                ->where(function (Builder $query) use ($startDate) {
                    $query->where('executed_at', '>=', $startDate)->orWhereNull('executed_at');
                })
                ->get();

            // Calculate current usage
            if ($limit->limit_type === 'amount') {
                // Convert each existing withdrawal to USD for accurate comparison
                $currentUsageUSD = 0;
                foreach ($existingWithdrawals as $withdrawal) {
                    if ($withdrawal->status == Transaction::STATUS_APPROVED && $withdrawal->usd_amount) {
                        $currentUsageUSD += $withdrawal->usd_amount;
                    } else {
                        $currentUsageUSD += (float) ExchangeRateHelper::convertToUSD($withdrawal->req_amount, $withdrawal->req_currency);
                    }
                }

                $newTotal = $currentUsageUSD + $withdrawalAmountUSD;

                if ($newTotal > $limit->limit_value) {
                    return [
                        'allowed' => false,
                        'error' => false,
                        'message' => self::getLimitExceededMessage($limit, $currentUsageUSD, $withdrawalAmountUSD),
                        'limit' => $limit,
                        'current_usage' => $currentUsageUSD,
                        'notify_on_limit_reached' => $limit->notify_on_limit_reached,
                    ];
                }
            } elseif ($limit->limit_type === 'count') {
                $currentCount = $existingWithdrawals->count();
                $newCount = $currentCount + 1;

                if ($newCount > $limit->limit_value) {
                    return [
                        'allowed' => false,
                        'error' => false,
                        'message' => self::getLimitExceededMessage($limit, $currentCount, 1),
                        'limit' => $limit,
                        'current_usage' => $currentCount,
                        'notify_on_limit_reached' => $limit->notify_on_limit_reached,
                    ];
                }
            }
        }

        return [
            'allowed' => true,
            'message' => null,
        ];
    }

    public static function getUserWithdrawalLimits($paymentGatewayId, $userId)
    {
        $user = User::query()->find($userId);

        return PaymentGatewayWithdrawalLimit::query()
            ->enabled()
            ->forUser($user)
            ->forPaymentGateway($paymentGatewayId)
            ->get();
    }

    protected static function getStartDate(string $interval): Carbon
    {
        return match ($interval) {
            'daily' => Carbon::now()->startOfDay(),
            'weekly' => Carbon::now()->startOfWeek(),
            'monthly' => Carbon::now()->startOfMonth(),
            default => Carbon::now()->startOfDay(),
        };
    }

    protected static function getLimitExceededMessage(PaymentGatewayWithdrawalLimit $limit, $currentUsage, $requestedAmount): string
    {
        $intervalText = strtolower($limit->limit_interval);

        if ($limit->limit_type === 'amount') {
            return "You have already withdrawn {$currentUsage} this {$intervalText}. The {$intervalText} limit is {$limit->limit_value}.";
        } else {
            return "You have already made {$currentUsage} withdrawal(s) this {$intervalText}. The {$intervalText} limit is {$limit->limit_value} transaction(s).";
        }
    }
}
