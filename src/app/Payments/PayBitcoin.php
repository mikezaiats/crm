<?php

namespace App\Payments;

use App\Libraries\PaymentsApi\Blockchain\Blockchain;

class PayBitcoin
{
    public static function getMessages($messageCode)
    {
        $messages = [
            'Session' => 'Session time out',
            'Limit' => 'The deposited amount is less than minimum limit',
            'InvalidTxHash' => 'Transaction ID (TxHash) is invalid',
            'ExpiredTxHash' => 'The transaction ID (TxHash) has expired',
            'DoubleSpend' => 'Double Spend Transaction',
        ];

        if ($messageCode && array_key_exists($messageCode, $messages)) {
            return $messages[$messageCode];
        }

        return $messageCode;
    }

    public function deposit($transactionHash, $userIngotBtcWallet)
    {
        $blockchain = new Blockchain();

        // get transaction details

        $transaction = $blockchain->Explorer->getTransaction($transactionHash);
        $doubleSpend = $transaction->double_spend;
        $transactionOutputs = $transaction->outputs;
        foreach ($transactionOutputs as $output) {
            if (!$output->spent && strtoupper($output->address) == $userIngotBtcWallet) {
                // get the approved time
                $time = $transaction->timestamp;
                // get the approved amount in USD
                $amount = $blockchain->Rates->toUSD($output->int_value, $transaction->time_millis);
                $btcAmount = $output->value;

                return json_encode([
                    'status' => 'success',
                    'data' => [
                        'time' => $time,
                        'amount' => $amount,
                        'btc_amount' => $btcAmount,
                        'double_spend' => $doubleSpend,
                    ],
                ]);
            }
        }
    }
}
