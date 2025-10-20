<?php

namespace App\Payments;

class PayCreditCard
{
    /**
     * Deposit via credit card payment gateway.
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
        $root_url = 'https://voguepay.com';
        $response = file_get_contents($root_url.'?p=linkToken&'.http_build_query($account_data));

        if ($response !== false) {
            $result['status'] = 'success';
            $result['data'] = $response;

            return json_encode($result);
        } else {
            $result['message'] = 'Cant get date from gateway';
            $result['status'] = 'failed';

            return json_encode($result);
        }
    }
}
