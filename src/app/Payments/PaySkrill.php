<?php

namespace App\Payments;

class PaySkrill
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
    public function deposit(array $deposit_details)
    {
        $redirect_url = 'https://pay.skrill.com/app/?sid=';

        $ch = curl_init('https://www.skrill.com/app/payment.pl');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $deposit_details);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());
        $do_deposit = curl_exec($ch);

        if (curl_error($ch)) {
            $error_msg = curl_error($ch);
        }
        curl_close($ch);

        if (isset($error_msg)) {
            $result['status'] = 'failed';
            $result['message'] = $error_msg;

            return json_encode($result);
        } else {
            $redirect_url .= $do_deposit;
            $result['status'] = 'success';
            $result['data'] = $redirect_url;

            return json_encode($result);
        }
    }
}
