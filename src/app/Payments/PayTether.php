<?php

namespace App\Payments;

use App\Libraries\PaymentsApi\Etherscan\Etherscan;
use App\Libraries\PaymentsApi\Etherscan\Helper\UtilityHelper;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;

class PayTether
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
        $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig('tether-usdt');

        if ($payment_config && array_key_exists('API_KEY', $payment_config) && array_key_exists('WALLET_ADDRESS', $payment_config)) {
            $apKey = $payment_config['API_KEY'];
            $ingotWalletAddress = $payment_config['WALLET_ADDRESS'];

            $etherscan = new Etherscan($apKey);
            $walletAddresses = $etherscan->api('account')->transactionListInternalByECR20Address($ingotWalletAddress);

            $paymentGateway = PaymentGateway::query()->where('slug', 'tether-usdt')->first();
            $userWalletAddress = auth()->user()->application->appPaymentGateway()->where('payment_gateway_id', $paymentGateway->id)->orderBy('id', 'desc')->first();

            if ($walletAddresses
                && array_key_exists('status', $walletAddresses)
                && $walletAddresses['status'] == '1'
                && $paymentGateway
            ) {
                $walletTransactions = $walletAddresses['result'];

                foreach ($walletTransactions as $tx) {
                    $usdtHash = $tx['hash'];
                    $txFrom = $tx['from'];

                    if ($usdtHash == $transactionHash
                        && !in_array($txFrom, PaymentGatewayConfig::ingotWallets())
                    ) {
                        // get the approved amount in USDT
                        $rec_amount = UtilityHelper::convertUSDTAmount($tx['value']);

                        // get the approved time
                        $time = date('Y-m-d H:i:s', $tx['timeStamp']);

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
                                $data['extra_comment'] = "tether-usdt deposit marked as {$paymentType}. Expected {$req_amount}, received {$rec_amount}.";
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
}
