<?php

namespace App\Payments;

class MepsPay
{
    public function deposit(array $account_data)
    {
        $meps_response = [];
        $nvpRequestString = '';

        $post_data = [
            'apiOperation' => $account_data['api_operation'],
            'interaction.operation' => $account_data['operation'],
            'order.id' => $account_data['order_id'],
            'order.amount' => $account_data['amount'],
            'order.currency' => $account_data['currency'],
            'userId' => $account_data['uniqu_id'],
        ];

        // for loop on post data
        foreach ($post_data as $fieldName => $fieldValue) {
            for ($i = 0; $i < strlen($fieldName); $i++) {
                if ($fieldName[$i] == '_') {
                    $fieldName[$i] = '.';
                }
            }
            $nvpRequestString .= $fieldName . '=' . urlencode($fieldValue) . '&';
        }

        // adding CURLOPT_USERPWD values
        $nvpRequestString .= 'merchant=' . urlencode($account_data['merchant_account']) . '&';
        $nvpRequestString .= 'apiPassword=' . urlencode($account_data['api_password']) . '&';
        $nvpRequestString .= 'apiUsername=' . urlencode($account_data['user_name']);

        // curl init
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $account_data['base_url']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, $account_data['user_name'] . ':' . $account_data['api_password']);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $nvpRequestString);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Length: ' . strlen($nvpRequestString)]);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded;charset=UTF-8']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, !is_local_env() ? 2 : 0);

        // execute
        $meps_curl = curl_exec($ch);
        // check if there is any errors, this should be removed
        if (curl_error($ch)) {
            $meps_curl = 'CURL Error: ' . curl_errno($ch) . ' - ' . curl_error($ch);
        }
        // close curl
        curl_close($ch);

        // json encode
        $meps_curl = explode('&', $meps_curl);

        foreach ($meps_curl as $val) {
            $tmp = explode('=', $val);
            $meps_response[$tmp[0]] = $tmp[1];
        }

        return json_encode($meps_response);
    }
}
