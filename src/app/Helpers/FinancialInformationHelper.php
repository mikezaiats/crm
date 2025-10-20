<?php

namespace App\Helpers;

class FinancialInformationHelper
{
    public static function ibanValidation($iban)
    {
        $iban = str_replace(' ', '', $iban);

        $url = 'https://swiftcodesapi.com/v1/ibans/'.$iban;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());

        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'x-api-key: '.config('services.swift.api_key'),
            'Accept: application/json',
        ]);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        $response = json_decode($response);

        return isset($response->success) && $response->success == true;
    }

    public static function swiftCodeValidation($swift)
    {
        $swift = str_replace(' ', '', $swift);

        $url = 'https://swiftcodesapi.com/v1/swifts/'.$swift;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());

        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'x-api-key: '.config('services.swift.api_key'),
            'Accept: application/json',
        ]);

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);

        $err = curl_error($ch);
        curl_close($ch);

        $response = json_decode($response);

        return isset($response->success) && $response->success == true;
    }

    public static function BSBCodeValidation($swift)
    {
        $swift = str_replace(' ', '', $swift);

        $url = 'https://swiftcodesapi.com/v1/bsbs/'.$swift;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());

        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'x-api-key: '.config('services.swift.api_key'),
            'Accept: application/json',
        ]);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        $response = json_decode($response);

        return isset($response->success) && $response->success == true;
    }

    public static function ibanInformation($iban)
    {
        $url = 'https://swiftcodesapi.com/v1/ibans/'.$iban;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());

        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'x-api-key: '.config('services.swift.api_key'),
            'Accept: application/json',
        ]);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        return json_decode($response, true);
    }

    public static function swiftCodeInformation($swift)
    {
        $url = 'https://swiftcodesapi.com/v1/swifts/'.$swift;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());

        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'x-api-key: '.config('services.swift.api_key'),
            'Accept: application/json',
        ]);

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);

        curl_close($ch);

        return json_decode($response, true);
    }
}
