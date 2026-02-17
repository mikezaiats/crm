<?php

namespace App\Payments;

use App\Helpers\ExchangeRateHelper;
use App\Models\Currency;
use App\Models\PaymentGatewayConfig;
use App\Models\Transaction;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Http;

class CliQGate2Pay
{
    public const slug = 'cliq-g2p';

    private function getPaymentConfigForUser(User $user)
    {
        return PaymentGatewayConfig::getPaymentGatewayConfig(
            slug: self::slug,
            affiliateName: $user->application->affiliateWebsite->name
        );
    }

    public function processTransfer(Transaction $transaction): array
    {
        $paymentConfig = $this->getPaymentConfigForUser($transaction->user);

        if (blank($paymentConfig)) {
            return [
                'status' => 'failed',
                'message' => 'Payment configuration not found',
            ];
        }

        // amount and currency details based on transaction
        $reqAmount = $transaction->req_amount;
        $reqCurrencyCode = $transaction->reqCurrency->code;

        $recCurrencyCode = $paymentConfig['BASE_CURRENCY'] ?? 'JOD';

        $exchange_details = ExchangeRateHelper::getExchangeRate([
            'transfer_amount' => $reqAmount,
            'from_currency' => $reqCurrencyCode,
            'to_currency' => $recCurrencyCode,
        ]);

        if ($exchange_details['status'] !== 'success') {
            return [
                'status' => 'failed',
                'message' => 'Exchange rate not found!',
            ];
        }

        try {
            $body = [
                'receiverWallet' => $transaction->appPayment?->account_number ?? null,
                'amount' => $exchange_details['data']['net_amount'],
                'transactionNote' => 'Withdraw to User #' . $transaction->application_id,
                'isConfirmed' => true,
                // as per the G2P request
                'transactionTypeCode' => 96,
            ];

            $response = Http::withoutVerifying()
                ->withHeaders([
                    'API-KEY' => $paymentConfig['API_KEY'],
                ])
                ->throw()
                ->asJson()
                ->baseUrl($paymentConfig['BASE_URL'])
                ->post('/api/CliQTransaction/ProcessTransfer', $body);

            $responseBody = $response->json();

            if ($response->failed()) {
                $message = data_get($responseBody, 'errors.0.description', $response->reason());

                return [
                    'status' => 'failed',
                    'message' => $message,
                ];
            }

            return [
                'status' => 'success',
                'transactionId' => $responseBody['transactionId'],
                'message' => 'Transaction successful',
            ];
        } catch (Exception $e) {
            report_error(['table_name' => 'cliqqate2pay_transaction'], $e);

            return [
                'status' => 'failed',
                'message' => 'An error occurred while processing the transaction',
            ];
        }
    }

    public function checkUserData($data, $user): array
    {
        $paymentConfig = $this->getPaymentConfigForUser($user);

        if (blank($paymentConfig)) {
            return [
                'status' => 'failed',
                'message' => 'Payment configuration not found',
            ];
        }

        $account_number = $data['account_number'];
        $trading_account_number = $user->application_id;

        try {
            if (!$trading_account_number) {
                throw new Exception('Trading account number not found');
            }

            $body = [
                'tradingAccountNumber' => $trading_account_number,
                'alias' => $account_number,
            ];

            $response = Http::withoutVerifying()
                ->withHeaders([
                    'API-KEY' => $paymentConfig['API_KEY'],
                ])
                ->throw()
                ->asJson()
                ->baseUrl($paymentConfig['BASE_URL'])
                ->post('/api/CliQTransaction/CheckALias', $body);

            $responseBody = $response->json();

            if ($response->failed() || !filled($responseBody['FullName'] ?? null)) {
                $message = data_get($responseBody, 'errors.0.description', $response->reason());

                return [
                    'status' => 'failed',
                    'alias' => $account_number,
                    'fullName' => null,
                    'message' => $message,
                ];
            }

            return [
                'status' => 'success',
                'alias' => $responseBody['Alias'] ?? null,
                'fullName' => $responseBody['FullName'] ?? null,
                'id' => $responseBody['Id'] ?? null,
                'message' => 'Receiver Wallet Exist',
            ];
        } catch (Exception $e) {
            report_error(['table_name' => 'cliqqate2pay_check_user'], $e);

            return [
                'status' => 'failed',
                'alias' => $account_number,
                'fullName' => null,
                'message' => 'An error occurred while checking the user data',
            ];
        }
    }

    public function sendConfirmation($cliqId, $user): array
    {
        $paymentConfig = $this->getPaymentConfigForUser($user);

        if (blank($paymentConfig)) {
            return [
                'status' => 'failed',
                'message' => 'Payment configuration not found',
            ];
        }

        $body = [
            'isConfirm' => true,
            'id' => $cliqId,
        ];

        try {
            $response = Http::withoutVerifying()
                ->withHeaders([
                    'API-KEY' => $paymentConfig['API_KEY'],
                ])
                ->throw()
                ->asJson()
                ->baseUrl($paymentConfig['BASE_URL'])
                ->post('/api/CliQTransaction/ConfirmALias', $body);

            $responseBody = $response->json();

            if ($response->failed()) {
                $message = data_get($responseBody, 'errors.0.description', $response->reason());

                return [
                    'status' => 'failed',
                    'message' => $message,
                ];
            }

            return [
                'status' => 'success',
                'message' => 'Confirmation successful',
            ];
        } catch (Exception $e) {
            report_error(['table_name' => 'cliqqate2pay_send_confirmation'], $e);

            return [
                'status' => 'failed',
                'message' => 'An error occurred while sending the confirmation',
            ];
        }
    }
}
