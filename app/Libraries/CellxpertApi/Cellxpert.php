<?php

/*
# Parameters
- Username - 6 characters minimum
- Password - At least 6 characters and 1 number
- Firstname
- LastName
- Email
- Street
- Country
- State
- City
- ZIPCode
- Phone
- Skype
- Website
- SecondaryWebsite
- OtherURLs
- Company
- BusinessType - Company/Private
- SourceType - Can be used to divide affiliates into types/groups.
- SiteLanguage - Site Language, English default
- BTA - Master affiliate Id
- AM - Affiliate manager ID
- ImportFromAffiliate - Affiliate ID from which all setting will be imported from
- CustomCampaignId - External affiliate ID \ Campaign ID

# Sample response for success
0|35057

# Sample response for failure
-1|35057
 */

namespace App\Libraries\CellxpertApi;

use Illuminate\Support\Str;

class Cellxpert
{
    public static $approvedStatus = '0';

    public static $rejectedStatues = '-1';

    public static $login_link = 'https://affiliates.ingotpartners.com/login';

    private static $admin = '/api/admin';

    private static $base_url = 'https://affiliates.ingotpartners.com';

    private static $url = 'https://affiliates.ingotpartners.com/api/registeraffiliate';

    public static function register($registerArray = [])
    {
        return self::callApi($registerArray);
    }

    private static function callApi($parameters = [], $suffix = null, $method = null)
    {
        if (empty($parameters)) {
            return [
                'status' => false,
                'message' => 'No parameters provided!',
            ];
        }

        if ($suffix) {
            $url = self::$base_url . $suffix . '?' . http_build_query($parameters);
        } else {
            $url = self::$url . '?' . http_build_query($parameters);
        }

        if (in_array($method, ['get'])) {
            $url .= '&json=1';
        }

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_POST, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_ENCODING, 'UTF-8');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, !is_local_env() ? 2 : 0);

        $response = curl_exec($ch);
        curl_close($ch);

        $api_results = explode('|', $response);

        if (empty($api_results)) {
            return [
                'status' => false,
                'message' => 'No response from API!',
            ];
        }

        $c_status = $api_results[0] ?? null;
        $c_bta = $api_results[1] ?? null;

        return [
            'status' => $c_status == self::$approvedStatus ? true : false,
            'message' => $c_bta,
        ];
    }

    public static function commissions($parameters = [])
    {
        $response = self::callApi($parameters, self::$admin, 'get');

        $data = json_decode($response['message'], true) ?? [];

        return [
            'status' => true,
            'data' => $data,
        ];
    }

    /**
     * Get payment list.
     *
     * @param array $parameters
     * @return array
     */
    public static function listPayments($parameters = [])
    {
        return self::callApi($parameters, self::$admin, 'get');
    }

    /**
     * Add new payment.
     *
     * @param array $parameters
     * @return bool
     */
    public static function addPayment($parameters = [])
    {
        $response = self::callApi($parameters, self::$admin, 'post');

        if (Str::contains($response['message'], 'SUCCESS')) {
            return true;
        }

        return false;
    }

    /**
     * return list of media performance.
     *
     * @param array $parameters
     * @return bool
     */
    public static function api($parameters = [])
    {
        $url = self::$base_url . self::$admin . '?' . http_build_query($parameters) . '&json=1';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_POST, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_ENCODING, 'UTF-8');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, !is_local_env() ? 2 : 0);

        $response = curl_exec($ch);
        $error = curl_error($ch);

        curl_close($ch);

        if ($error) {
            return [
                'status' => false,
                'message' => "error: $error",
            ];
        }

        // Check if the response contains
        if (strpos($response, '<error>') !== false) {
            // Extract the error message from the response
            if (preg_match('/<error>(.*?)<\/error>/', $response, $matches)) {
                return [
                    'status' => false,
                    'message' => $matches[1],
                ];
            }

            return [
                'status' => false,
                'message' => 'Unknown error.',
            ];
        }

        // Handle JSON response
        $api_results = explode('|', $response);
        if (empty($api_results)) {
            return [
                'status' => false,
                'message' => 'No response from API!',
            ];
        }

        $jsonString = $api_results[0];

        $decodedResponse = json_decode($jsonString, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'status' => false,
                'message' => $jsonString,
            ];
        }

        return $decodedResponse;
    }
}
