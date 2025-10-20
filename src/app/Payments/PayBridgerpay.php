<?php

namespace App\Payments;

use App\Libraries\PaymentsApi\Bridgerpay\Bridgerpay;

class PayBridgerpay
{
    /**
     * Deposit via Bridgerpay payment gateway.
     *
     * @var array
     * array [
     *  deposit_details (array) -- required
     * ]
     *
     * @return json
     * {"status":"[failed, success]","data":"response"}
     */
    public function deposit(array $account_data)
    {
        $bridgerpay = new Bridgerpay();

        define('BRIDGER_BASE_URL', $account_data['deposit_base_url']);
        define('BRIDGER_CASHIER_URL', $account_data['deposit_cashier_url']);
        define('BRIDGER_CASHIER_KEY', $account_data['deposit_cashier_key']);
        define('BRIDGER_MERCHANT_ID', $account_data['deposit_merchant_id']);
        define('BRIDGER_MERCHANT_SECRET', $account_data['deposit_merchant_secret']);
        define('BRIDGER_API_KEY', $account_data['deposit_api_key']);

        if (array_key_exists('amount', $account_data)) {
            $bridgerpay->setTransactionAmount($account_data['amount']);
        }

        if (array_key_exists('currency', $account_data)) {
            $bridgerpay->setTransactionCurrency($account_data['currency']);
        }

        if (array_key_exists('order_id', $account_data)) {
            $bridgerpay->setOrderId($account_data['order_id']);
        }

        if (array_key_exists('first_name', $account_data)) {
            $bridgerpay->setTransactionUserFirstName($account_data['first_name']);
        }

        if (array_key_exists('last_name', $account_data)) {
            $bridgerpay->setTransactionUserLastName($account_data['last_name']);
        }

        if (array_key_exists('payload', $account_data)) {
            $bridgerpay->setTransactionPayload($account_data['payload']);
        }

        if (array_key_exists('email', $account_data)) {
            $bridgerpay->setTransactionUserEmail($account_data['email']);
        }

        if (array_key_exists('phone', $account_data)) {
            $bridgerpay->setTransactionUserPhone($account_data['phone']);
        }

        if (array_key_exists('country', $account_data)) {
            $bridgerpay->setTransactionUserCountry($account_data['country']);
        }

        if (array_key_exists('address', $account_data)) {
            $bridgerpay->setTransactionUserAddress($account_data['address']);
        }

        if (array_key_exists('city', $account_data)) {
            $bridgerpay->setTransactionUserCity($account_data['city']);
        }

        $cashier_session = $bridgerpay->creatingCashierSession();
        if ($cashier_session && $cashier_session->cashier_token) {
            $data = [
                'cashier_token' => $cashier_session->cashier_token,
                'cashier_key' => $bridgerpay->cashierKey,
                'cashier_url' => $bridgerpay->cashierUrl,
            ];
            $result['status'] = 'success';
            $result['data'] = $data;

            return json_encode($result);
        } else {
            $result['message'] = 'Cant get date from gateway';
            $result['status'] = 'failed';

            return json_encode($result);
        }
    }
}
