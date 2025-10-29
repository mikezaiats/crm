<?php

namespace App\Payments;

use App\Libraries\PaymentsApi\Tronscan\Helper\UtilityHelper;
use App\Libraries\PaymentsApi\Tronscan\Tether;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;

class PayTron
{
    public static function getMessages($messageCode)
    {
        $messages = [
            'Session' => 'Session time out',
            'Limit' => 'The deposited amount is less than minimum limit',
            'InvalidTxHash' => 'Transaction ID (TxHash) is invalid',
            'ExpiredTxHash' => 'The transaction ID (TxHash) has expired',
            'Amount' => 'The deposited amount is not equal to the requested amount',
        ];
        if ($messageCode && array_key_exists($messageCode, $messages)) {
            return $messages[$messageCode];
        }

        return $messageCode;
    }

    public function deposit($transactionHash, $req_amount)
    {
        $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig('tron-usdt');
        if ($payment_config && array_key_exists('API_KEY', $payment_config) && array_key_exists('WALLET_ADDRESS', $payment_config)) {
            $apiKey = $payment_config['API_KEY'];
            $tronScan = new Tether($apiKey);
            $transaction = $tronScan->getTransaction($transactionHash);

            if ($transaction
                && array_key_exists('contractRet', $transaction)
                && array_key_exists('trc20TransferInfo', $transaction)
                && array_key_exists('WALLET_ADDRESS', $payment_config)) {
                $paymentGateway = PaymentGateway::query()->where('slug', 'tron-usdt')->first();

                if ($transaction['trc20TransferInfo'][0]['to_address'] == $payment_config['WALLET_ADDRESS']
                    && $transaction['contractRet'] == 'SUCCESS'
                    && $transaction['trc20TransferInfo'][0]['symbol'] == 'USDT'
                    && $paymentGateway
                ) {
                    $time = date('Y-m-d H:i:s', $transaction['timestamp'] / 1000);

                    $rec_amount = UtilityHelper::convertTetherAmount($transaction['trc20TransferInfo'][0]);

                    // Calculate tolerance range
                    $lowerLimit = $req_amount * 0.9;  // -10%
                    $upperLimit = $req_amount * 1.1;  // +10%

                    // Determine status category
                    if ($rec_amount >= $lowerLimit && $rec_amount <= $upperLimit) {
                        $paymentType = null;

                        if ($rec_amount > $req_amount) {
                            $paymentType = 'overpayment';
                        } elseif ($rec_amount < $req_amount) {
                            $paymentType = 'underpayment';
                        }
                        $data = [
                            'time' => $time,
                            'usdt_amount' => $rec_amount,
                        ];

                        if ($paymentType) {
                            $data['extra_comment'] = "tron-usdt deposit marked as {$paymentType}. Expected {$req_amount}, received {$rec_amount}.";
                        }

                        return json_encode([
                            'status' => 'success',
                            'data' => $data,
                        ]);
                    } else {
                        return json_encode([
                            'status' => 'error',
                            'message' => 'Amount not in the range',
                        ]);
                    }
                }
            }
        }
    }
}
