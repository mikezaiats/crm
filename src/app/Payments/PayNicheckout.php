<?php

namespace App\Payments;

use App\Libraries\PaymentsApi\Nicheckout\Nicheckout;

class PayNicheckout
{
    /**
     * Deposit via Skrill payment gateway.
     *
     * @var array
     * array [
     *  deposit_details (array) -- required
     * ]
     *
     * @return json
     * {"status":"[failed, success]","data":"response"}
     */
    public function deposit(array $account_data, array $payment_config)
    {
        define('URL_API', $payment_config['url_api']);
        define('RECEIVER', $payment_config['reciver']);
        define('MERCHANT_ID', $payment_config['merchent_id']);
        define('MERCHANT_PASS', $payment_config['merchent_pass']);
        define('CUR_CODE', $payment_config['cur_code']);
        define('LANG', $payment_config['lang']);

        $nlcheckout = new Nicheckout(MERCHANT_ID, MERCHANT_PASS, RECEIVER, URL_API, CUR_CODE, LANG);

        $array_items[0] = ['item_name1' => $account_data['item_name1'], 'item_quantity1' => $account_data['item_quantity1'], 'item_amount1' => $account_data['amount'], 'item_url1' => $account_data['item_url1']];

        if ($account_data['option_payment'] == 'VISA') {
            $nl_result = $nlcheckout->VisaCheckout($account_data['order_code'], $account_data['amount'], $account_data['payment_type'], $account_data['order_description'], $account_data['tax_amount'], $account_data['fee_shipping'], $account_data['discount_amount'], $account_data['return_url'], $account_data['cancel_url'], $account_data['name'], $account_data['email'], $account_data['phone'], $account_data['address'], $array_items, $account_data['bankcode']);
        } elseif ($account_data['option_payment'] == 'NL') {
            $nl_result = $nlcheckout->NLCheckout($account_data['order_code'], $account_data['amount'], $account_data['payment_type'], $account_data['order_description'], $account_data['tax_amount'], $account_data['fee_shipping'], $account_data['discount_amount'], $account_data['return_url'], $account_data['cancel_url'], $account_data['name'], $account_data['email'], $account_data['phone'], $account_data['address'], $array_items);
        } elseif ($account_data['option_payment'] == 'ATM_ONLINE' && $account_data['bankcode'] != '') {
            $nl_result = $nlcheckout->BankCheckout($account_data['order_code'], $account_data['amount'], $account_data['bankcode'], $account_data['payment_type'], $account_data['order_description'], $account_data['tax_amount'], $account_data['fee_shipping'], $account_data['discount_amount'], $account_data['return_url'], $account_data['cancel_url'], $account_data['name'], $account_data['email'], $account_data['phone'], $account_data['address'], $array_items);
        } elseif ($account_data['option_payment'] == 'NH_OFFLINE') {
            $nl_result = $nlcheckout->officeBankCheckout($account_data['order_code'], $account_data['amount'], $account_data['bankcode'], $account_data['payment_type'], $account_data['order_description'], $account_data['tax_amount'], $account_data['fee_shipping'], $account_data['discount_amount'], $account_data['return_url'], $account_data['cancel_url'], $account_data['name'], $account_data['email'], $account_data['phone'], $account_data['address'], $array_items);
        } elseif ($account_data['option_payment'] == 'ATM_OFFLINE') {
            $nl_result = $nlcheckout->BankOfflineCheckout($account_data['order_code'], $account_data['amount'], $account_data['bankcode'], $account_data['payment_type'], $account_data['order_description'], $account_data['tax_amount'], $account_data['fee_shipping'], $account_data['discount_amount'], $account_data['return_url'], $account_data['cancel_url'], $account_data['name'], $account_data['email'], $account_data['phone'], $account_data['address'], $array_items);
        } elseif ($account_data['option_payment'] == 'IB_ONLINE') {
            $nl_result = $nlcheckout->IBCheckout($account_data['order_code'], $account_data['amount'], $account_data['bankcode'], $account_data['payment_type'], $account_data['order_description'], $account_data['tax_amount'], $account_data['fee_shipping'], $account_data['discount_amount'], $account_data['return_url'], $account_data['cancel_url'], $account_data['name'], $account_data['email'], $account_data['phone'], $account_data['address'], $array_items);
        } elseif ($account_data['option_payment'] == 'CREDIT_CARD_PREPAID') {
            $nl_result = $nlcheckout->PrepaidVisaCheckout($account_data['order_code'], $account_data['amount'], $account_data['payment_type'], $account_data['order_description'], $account_data['tax_amount'], $account_data['fee_shipping'], $account_data['discount_amount'], $account_data['return_url'], $account_data['cancel_url'], $account_data['name'], $account_data['email'], $account_data['phone'], $account_data['address'], $array_items, $account_data['bankcode']);
        }

        if ($nl_result->error_code == '00') {
            // success
            $result['status'] = 'success';
            $result['data'] = $nl_result->checkout_url;

            return json_encode($result);
        } else {
            $result['status'] = 'failed';
            $result['message'] = $nl_result->error_message;

            return json_encode($result);
        }
    }
}
