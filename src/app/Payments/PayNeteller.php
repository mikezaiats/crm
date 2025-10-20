<?php

namespace App\Payments;

use App\Libraries\PaymentsApi\Neteller\RequestPayment;

class PayNeteller
{
    /**
     * Deposit via Neteller payment gateway.
     *
     * @var array
     * array [
     *  deposit_details (array) -- required
     * ]
     *
     * @return json
     * {"status":"[failed, success]","data":"response"}
     */
    public function deposit(array $deposit_details)
    {
        define('NETELLER_BASE_URL', $deposit_details['base_url']);
        define('NETELLER_CLIENT_ID', $deposit_details['client_id']);
        define('NETELLER_CLIENT_SECRET', $deposit_details['client_secret']);

        $deposit = new RequestPayment();
        $deposit->setPaymentMethodValue($deposit_details['account_number'])
            ->setTransactionMerchantRefId((string) date('Y-m-d H:i:s'))
            ->setTransactionAmount($deposit_details['amount'] * 100)
            ->setTransactionCurrency($deposit_details['currency'])
            ->setVerificationCode($deposit_details['secure_id']);
        $do_deposit = $deposit->doRequest();
        $errors = $deposit->getExecutionErrors();

        if ($do_deposit) {
            $result['status'] = 'success';
            $result['data'] = $do_deposit;

            return json_encode($result);
        } else {
            $result['status'] = 'failed';
            $result['message'] = $errors;

            return json_encode($result);
        }
    }
}
