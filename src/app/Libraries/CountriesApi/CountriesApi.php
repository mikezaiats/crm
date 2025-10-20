<?php

namespace App\Libraries\CountriesApi;

class CountriesApi
{
    private $api_key = 'Z3RUZHpVQ3hnUzZMRHhNeElMTVFCRmR3cGhJSno1V1hFNE9zaWNyNg==';

    public function getProvinces($country_code)
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.countrystatecity.in/v1/countries/$country_code/states",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "X-CSCAPI-KEY: $this->api_key",
            ],
        ]);

        $response = curl_exec($curl);

        curl_close($curl);

        return json_decode($response);
    }

    public function getCities($country_code, $state_code)
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.countrystatecity.in/v1/countries/$country_code/states/$state_code/cities",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "X-CSCAPI-KEY: $this->api_key",
            ],
        ]);

        $response = curl_exec($curl);

        curl_close($curl);

        return json_decode($response);
    }
}
