<?php

namespace App\Services;

use App\Models\Application;
use App\Models\AppPaymentGateway;
use App\Models\MtAccount;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\Transaction;
use App\Models\TransactionHashAttempt;
use App\Models\TransactionType;
use App\Models\UserLoginLog;

class FraudScoreService
{
    /**
     * Calculate fraud score and indicators for a given application.
     *
     * @return array{fraudScore: int, fraudIndicators: array}
     */
    public function calculate(int $applicationId): array
    {
        $fraudIndicators = [
            [
                'name' => 'Account is not verified',
                'effect' => 0,
                'fraud_score' => 3,
            ],
            [
                'name' => 'Pay in & Pay out wallet mismatch',
                'effect' => 0,
                'fraud_score' => 3,
            ],
            [
                'name' => 'Total Deposit does not match total withdrawal volumes',
                'effect' => 0,
                'fraud_score' => 2,
            ],
            [
                'name' => 'Multiple consecutive rejections',
                'effect' => 0,
                'fraud_score' => 4,
            ],
            [
                'name' => 'Card name mismatch',
                'effect' => 0,
                'fraud_score' => 4,
            ],
            [
                'name' => 'Same day deposits and withdrawals',
                'effect' => 0,
                'fraud_score' => 3,
            ],
            [
                'name' => 'Multiple locations for login',
                'effect' => 0,
                'fraud_score' => 1,
            ],
            [
                'name' => 'Card deposits from multiple countries',
                'effect' => 0,
                'fraud_score' => 5,
            ],
            [
                'name' => 'Low trading activity',
                'effect' => 0,
                'fraud_score' => 2,
            ],
            [
                'name' => 'Credit card / Wallet unverified',
                'effect' => 0,
                'fraud_score' => 2,
            ],
            [
                'name' => 'Wallet used by other clients',
                'effect' => 0,
                'fraud_score' => 2,
            ],
            [
                'name' => 'Client inputted company own restrictions',
                'effect' => 0,
                'fraud_score' => 6,
            ],
            [
                'name' => 'Recorded use of other beneficiary TX',
                'effect' => 0,
                'fraud_score' => 6,
            ],
            [
                'name' => 'Client used multiple credit cards',
                'effect' => 0,
                'fraud_score' => 3,
            ],
        ];

        $depositTypeId = TransactionType::query()->where('name', Transaction::DEPOSIT)->value('id');
        $withdrawalTypeId = TransactionType::query()->where('name', Transaction::WITHDRAW)->value('id');
        $mepsPaymentGatewayId = PaymentGateway::query()->where('slug', 'mepspay')->value('id');

        // Account is not verified
        $application = Application::find($applicationId);
        if ($application->approved < 2) {
            $fraudIndicators[0]['effect'] = 1;
        }

        // Payin & Payout wallet mismatch
        $cryptoPaymentGatewayIds = PaymentGateway::query()->whereIn('slug', PaymentGateway::$crypto_gateways)->pluck('id')->toArray();
        $cryptoDepositTransactions = Transaction::query()->where('application_id', $applicationId)
            ->whereIn('source', $cryptoPaymentGatewayIds)
            ->where('transaction_type_id', $depositTypeId)
            ->whereNotNull('app_payment_id')
            ->first();

        if ($cryptoDepositTransactions) {
            $cryptoWithdrawalTransactions = Transaction::query()->where('application_id', $applicationId)
                ->whereIn('source', $cryptoPaymentGatewayIds)
                ->where('transaction_type_id', $withdrawalTypeId)
                ->where('app_payment_id', '!=', $cryptoDepositTransactions->app_payment_id)
                ->first();
            if ($cryptoWithdrawalTransactions) {
                $fraudIndicators[1]['effect'] = 1;
            }
        }

        // Total Deposit does not match total withdrawal volumes
        $depositAmount = Transaction::query()->where('application_id', $applicationId)
            ->where('transaction_type_id', $depositTypeId)
            ->sum('usd_amount');

        $withdrawalAmount = Transaction::query()->where('application_id', $applicationId)
            ->where('transaction_type_id', $withdrawalTypeId)
            ->sum('usd_amount');

        if ($depositAmount != $withdrawalAmount) {
            $fraudIndicators[2]['effect'] = 1;
        }

        // Multiple consecutive rejections
        $rejectedTransactions = Transaction::query()->where('application_id', $applicationId)
            ->where('status', Transaction::STATUS_REJECTED)
            ->get();
        if (count($rejectedTransactions) > 2) {
            $fraudIndicators[3]['effect'] = 1;
        }

        // Card name mismatch
        $checkCardNameMismatch = Transaction::query()->where('application_id', $applicationId)
            ->where('transaction_type_id', $depositTypeId)
            ->where('source', $mepsPaymentGatewayId)
            ->where('comment', 'Card not verified')
            ->count();
        if ($checkCardNameMismatch > 0) {
            $fraudIndicators[4]['effect'] = 1;
        }

        // Same day deposits and withdrawals
        $depositTransactions = Transaction::query()->where('application_id', $applicationId)
            ->where('transaction_type_id', $depositTypeId)
            ->whereDate('created_at', date('Y-m-d'))
            ->first();

        $withdrawalTransactions = Transaction::query()->where('application_id', $applicationId)
            ->where('transaction_type_id', $withdrawalTypeId)
            ->whereDate('created_at', date('Y-m-d'))
            ->first();

        if ($depositTransactions && $withdrawalTransactions) {
            $fraudIndicators[5]['effect'] = 1;
        }

        // Multiple locations for login
        $loginLogs = UserLoginLog::query()->where('application_id', $applicationId)->get();
        foreach ($loginLogs as $loginLog) {
            if ($loginLog->ip_address != $loginLogs[0]->ip_address) {
                $fraudIndicators[6]['effect'] = 1;

                break;
            }
        }

        // Card deposits from multiple countries
        $deposits = Transaction::query()->where('application_id', $applicationId)
            ->where('transaction_type_id', $depositTypeId)
            ->where('source', $mepsPaymentGatewayId)
            ->pluck('extra_transaction_id')
            ->toArray();

        if (count($deposits) > 0) {
            $paymentMethodWebhookLogs = PaymentMethodWebhookLog::query()->where('payment_gateway_id', $mepsPaymentGatewayId)
                ->where(function ($query) use ($deposits) {
                    foreach ($deposits as $deposit) {
                        $query->orWhereJsonContains('response->request->tran_ref', $deposit);
                    }
                })
                ->pluck('response');

            if ($paymentMethodWebhookLogs->isEmpty()) {
                $firstPaymentMethodWebhookLog = $paymentMethodWebhookLogs[0]['request']['customer_details']['country'] ?? null;

                foreach ($paymentMethodWebhookLogs as $paymentMethodWebhookLog) {
                    $countryPayment = $paymentMethodWebhookLog['request']['customer_details']['country'] ?? null;
                    if ($countryPayment && $countryPayment == $firstPaymentMethodWebhookLog) {
                        $fraudIndicators[7]['effect'] = 1;

                        break;
                    }
                }
            }
        }

        // Low Trading Activity
        $depositTransactions = Transaction::query()->where('application_id', $applicationId)
            ->where('transaction_type_id', $depositTypeId)
            ->where('source', $mepsPaymentGatewayId)
            ->whereBetween('created_at', [date('Y-m-d H:i:s', strtotime('-1 hour')), date('Y-m-d H:i:s')])
            ->first();

        $mtAccounts = MtAccount::query()
            ->with([
                'metaTraderRealAccount.mt5Positions',
                'metaTraderRealAccount.mt4Trades',
            ])
            ->where('application_id', $applicationId)
            ->get();

        $positionsCountFlag = false;
        foreach ($mtAccounts as $mtAccount) {
            if ($mtAccount->metaTraderRealAccount) {
                if ($mtAccount->metaTraderRealAccount?->isMt5()) {
                    $positions = $mtAccount
                        ->metaTraderRealAccount
                        ->mt5Positions
                        ->whereBetween('created_at', [date('Y-m-d H:i:s', strtotime('-1 hour')), date('Y-m-d H:i:s')]);
                } else {
                    $positions = $mtAccount
                        ->metaTraderRealAccount
                        ->mt4Trades()
                        ->where('close_time', '1970-01-01 00:00:00')
                        ->where('open_time', '>=', date('Y-m-d H:i:s', strtotime('-1 hour')))->get();
                }
                if (count($positions) > 2) {
                    $positionsCountFlag = true;

                    break;
                }
            }
        }

        $withdrawTransactions = Transaction::query()->where('application_id', $applicationId)
            ->where('transaction_type_id', $withdrawalTypeId)
            ->where('source', $mepsPaymentGatewayId)
            ->whereBetween('created_at', [date('Y-m-d H:i:s', strtotime('-1 hour')), date('Y-m-d H:i:s')])
            ->first();
        if ($depositTransactions && $positionsCountFlag && $withdrawTransactions) {
            $fraudIndicators[8]['effect'] = 1;
        }

        // Credit card / Wallet unverified
        $cryptoPaymentGatewayIds[] = $mepsPaymentGatewayId;
        $appPaymentGateway = AppPaymentGateway::query()
            ->where('application_id', $applicationId)
            ->whereIn('payment_gateway_id', $cryptoPaymentGatewayIds)
            ->first();
        if (!$appPaymentGateway) {
            $fraudIndicators[9]['effect'] = 1;
        }

        // Wallet used by other clients
        $appPaymentGateways = AppPaymentGateway::query()
            ->where('application_id', $applicationId)
            ->whereIn('payment_gateway_id', $cryptoPaymentGatewayIds)
            ->pluck('account_number')
            ->toArray();

        $appPaymentGatewaysCount = AppPaymentGateway::query()
            ->where('application_id', $applicationId)
            ->whereIn('payment_gateway_id', $cryptoPaymentGatewayIds)
            ->whereIn('account_number', $appPaymentGateways)
            ->where('application_id', '!=', $applicationId)
            ->count();

        if ($appPaymentGatewaysCount > 0) {
            $fraudIndicators[10]['effect'] = 1;
        }

        // Client inputted company own restrictions & Recorded use of other beneficiary TX
        $txHashFraud = TransactionHashAttempt::query()->where('application_id', $applicationId)
            ->first();
        if ($txHashFraud) {
            $fraudIndicators[11]['effect'] = 1;
            $fraudIndicators[12]['effect'] = 1;
        }

        // Client used multiple credit cards
        $appPaymentGateways = AppPaymentGateway::query()->where('application_id', $applicationId)
            ->where('payment_gateway_id', $mepsPaymentGatewayId)
            ->count();
        if ($appPaymentGateways > 1) {
            $fraudIndicators[13]['effect'] = 1;
        }

        $highestFraudScore = $counter = 0;
        foreach ($fraudIndicators as $fraudIndicator) {
            if ($fraudIndicator['effect'] == 1) {
                if ($fraudIndicator['fraud_score'] > $highestFraudScore) {
                    $highestFraudScore = $fraudIndicator['fraud_score'];
                    $counter = 0;
                } elseif ($fraudIndicator['fraud_score'] == $highestFraudScore) {
                    $counter++;
                }
            }
        }
        if ($counter >= 2) {
            $fraudScore = ++$highestFraudScore;
        } else {
            $fraudScore = $highestFraudScore;
        }

        return [
            'fraudScore' => $fraudScore,
            'fraudIndicators' => $fraudIndicators,
        ];
    }
}
