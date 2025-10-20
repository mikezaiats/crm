<?php

namespace App\Payments;

use App\Libraries\PaymentsApi\Paysafe\Paysafe;

class PayPaysafe
{
    /**
     * Deposit via Neteller payment gateway.
     *
     * @var array
     * array [
     *  deposit_details (array) -- required
     * ]
     *
     * @return mixed
     * {"status":"[failed, success]","data":"response"}
     */
    public function deposit(array $deposit_details)
    {
        $user = auth()->user();

        $deposit = new Paysafe($deposit_details['base_url'], $deposit_details['client_id'], $deposit_details['client_secret']);
        $deposit
            ->setTransactionCompleteUrl($deposit_details['on_completed_url'])
            ->setTransactionFailedeUrl($deposit_details['on_failed_url'])
            ->setTransactionDefaultUrl($deposit_details['default_url'])
            ->setPaymentMethodValue($deposit_details['account_number'])
            ->setTransactionMerchantRefId($deposit_details['merchant_tx_id'])
            ->setTransactionAmount($deposit_details['amount'] * 100)
            ->setTransactionCurrency($deposit_details['currency'])
            ->setTransactionUserFirstName($user->first_name)
            ->setTransactionUserLastName($user->last_name)
            ->setTransactionUserEmail($user->email)
            ->setTransactionUserPhone($user->phone);

        $do_deposit = $deposit->doRequest();

        if ($do_deposit && $do_deposit->rel == 'redirect_payment') {
            $result['status'] = 'success';
            $result['data'] = $do_deposit;

            return json_encode($result);
        }
    }
}
