<?php

namespace App\Payments;

class PoliPay
{
    private $baseUrl;

    private $merchantCode;

    private $authenticationCode;

    private $transactionAmount;

    private $transactionCurrency;

    private $transactionMerchentRef;

    private $transactionMerchentHost;

    private $transactionCancelUrl;

    private $transactionNotifyUrl;

    private $transactionFailedUrl;

    private $transactionSuccessUrl;

    public function setApiCredentials($baseUrl, $merchantCode, $authenticationCode)
    {
        $this->baseUrl = $baseUrl;
        $this->merchantCode = $merchantCode;
        $this->authenticationCode = $authenticationCode;
    }

    public function initiateDeposit(array $deposit_details)
    {
        // initiate transaction
        $this->setTransactionAmount($deposit_details['amount']);
        $this->setTransactionCurrency($deposit_details['currency_code']);
        $this->setTransactionMerchentRef($deposit_details['merchant_reference']);
        $this->setTransactionMerchentHost($deposit_details['merchant_homepage_url']);
        $this->setTransactionSuccessUrl($deposit_details['success_url']);
        $this->setTransactionFailedUrl($deposit_details['failure_url']);
        $this->setTransactionCancelUrl($deposit_details['cancellation_url']);
        $this->setTransactionNotifyUrl($deposit_details['notification_url']);

        return $this->initiateTransaction();
    }

    public function getTransaction($transaction_token)
    {
        $authorizationToken = $this->authorizationHeader();
        $url = $this->baseUrl.'/api/v2/Transaction/GetTransaction?token='.urlencode($transaction_token);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);

        $headers = [
            'Content-Type: application/json',
            'Authorization: Basic '.$authorizationToken,
        ];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_POST, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $response = json_decode($response, true);

        if ($response
            && array_key_exists('TransactionStatus', $response)
            && $response['TransactionStatus'] == 'Completed'
            && $status == '200') {
            $result['status'] = 'success';
            $result['data'] = $response;
        } else {
            $result['status'] = 'failed';
        }

        return json_encode($result);
    }

    private function authorizationHeader()
    {
        return base64_encode($this->merchantCode.':'.$this->authenticationCode);
    }

    private function initiateTransaction()
    {
        $authorizationToken = $this->authorizationHeader();
        $url = $this->baseUrl.'/api/v2/Transaction/Initiate';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_ENCODING, 'UTF-8');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        $headers = [
            'Content-Type: application/json',
            'Authorization: Basic '.$authorizationToken,
        ];

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_HEADER, 0);

        $data = [
            'Amount' => $this->transactionAmount,
            'CurrencyCode' => $this->transactionCurrency,
            'MerchantReference' => $this->transactionMerchentRef,
            'MerchantHomepageURL' => $this->transactionMerchentHost,
            'SuccessURL' => $this->transactionSuccessUrl,
            'FailureURL' => $this->transactionCancelUrl,
            'CancellationURL' => $this->transactionCancelUrl,
            'NotificationURL' => $this->transactionNotifyUrl,
        ];

        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $response = json_decode($response, true);

        if ($response
            && array_key_exists('Success', $response)
            && $response['Success'] == true
            && array_key_exists('ErrorCode', $response)
            && $response['ErrorCode'] == 0
            && $status == '200') {
            $result['status'] = 'success';
            $result['data'] = $response;
        } else {
            $result['status'] = 'failed';
            $result['message'] = $response['ErrorMessage'];
        }

        return json_encode($result);
    }

    private function setTransactionAmount($transactionAmount)
    {
        $this->transactionAmount = $transactionAmount;

        return $this;
    }

    private function setTransactionCurrency($transactionCurrency)
    {
        $this->transactionCurrency = $transactionCurrency;

        return $this;
    }

    private function setTransactionMerchentRef($transactionMerchentRef)
    {
        $this->transactionMerchentRef = $transactionMerchentRef;

        return $this;
    }

    private function setTransactionMerchentHost($transactionMerchentHost)
    {
        $this->transactionMerchentHost = $transactionMerchentHost;

        return $this;
    }

    private function setTransactionSuccessUrl($transactionSuccessUrl)
    {
        $this->transactionSuccessUrl = $transactionSuccessUrl;

        return $this;
    }

    private function setTransactionFailedUrl($transactionFailedUrl)
    {
        $this->transactionFailedUrl = $transactionFailedUrl;

        return $this;
    }

    private function setTransactionCancelUrl($transactionCancelUrl)
    {
        $this->transactionCancelUrl = $transactionCancelUrl;

        return $this;
    }

    private function setTransactionNotifyUrl($transactionNotifyUrl)
    {
        $this->transactionNotifyUrl = $transactionNotifyUrl;

        return $this;
    }
}
