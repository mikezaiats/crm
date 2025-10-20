<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Exception;

class GetResponseService
{
    private $endPoint;

    private $apiKey;

    private $http;

    private $acceptedStatusCodes ;

    private $status ;

    public function __construct()
    {
        $config = config('services.getresponse');

        $this->status = $config['enabled'] ?? false;

        $this->endPoint = 'https://api.getresponse.com/v3';
        $this->apiKey = $config['api_key'] ?? null;

        $this->http = new Client([
            'base_uri' => $this->endPoint,
            'headers' => [
                'X-Auth-Token' => 'api-key ' . $this->apiKey,
                'Content-Type' => 'application/json'
            ],
            'verify' => !is_local_env()
        ]);

        $this->acceptedStatusCodes = [200, 201, 202];
    }

    private function action($type, $url, $data = [])
    {
        if (!$this->status) {
            return [];
        }

        try {
            $response = $this->http->{$type}($this->endPoint . $url, [
                'json' => $data
            ]);

            if (in_array($response->getStatusCode(), $this->acceptedStatusCodes)) {
                return json_decode($response->getBody(), true);
            }
        } catch (Exception $e) {
        }

        return [
            'error' => 'Something went wrong!'
        ];
    }

    // get all custom fieldslist
    public function getCustomFields()
    {
        return Cache::remember('getresponse_custom_fields', 10080, function () {
            return $this->action('GET', '/custom-fields');
        });
    }

    public function getContactCampaigns($contactId)
    {
        return $this->action('GET', '/contacts/' . $contactId . '/campaigns');
    }

    // get all campaigns
    public function getCampaigns()
    {
        return $this->action('GET', '/campaigns');
    }

    // get contact by id
    public function getContactById($contactId)
    {
        return $this->action('GET', '/contacts/' . $contactId);
    }

    // get campaign by id
    public function getCampaignById($campaignId)
    {
        return $this->action('GET', '/campaigns/' . $campaignId);
    }

    // create a new contact
    public function createContact($data)
    {
        return $this->action('POST', '/contacts', $data);
    }

    public function deleteContactById($contactId)
    {
        return $this->action('DELETE', '/contacts/' . $contactId);
    }

    // update contact by contact Id
    public function updateContactById($contactId, $data)
    {
        return $this->action('POST', '/contacts/' . $contactId, $data);
    }

    // get contact  by email and campaign id
    public function getContactByEmailAndCampaignId($email, $campaignId)
    {
        $url = '/contacts?query[email]=' . urlencode($email) . '&query[campaignId]=' . urlencode($campaignId);

        $response = $this->action('GET', $url);

        if (isset($response['error'])) {
            return $response;
        }

        if (count($response) === 0) {
            return;
        }

        return array_shift($response);
    }

    // get contact by email
    public function getContactsByEmail($email)
    {
        $url = '/contacts?query[email]=' . urlencode($email) ;

        $response = $this->action('GET', $url);

        if (isset($response['error'])) {
            return $response;
        }

        if (count($response) === 0) {
            return;
        }

        return array_shift($response);
    }
}
