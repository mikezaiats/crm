<?php

namespace App\Libraries\PaymentsApi\Etherscan\Api;

use App\Libraries\PaymentsApi\Etherscan\Etherscan;
use App\Libraries\PaymentsApi\Etherscan\Request;

abstract class AbstractApi
{
    /**
     * The client.
     *
     * @var Client
     */
    protected $client;

    /**
     * @var Request
     */
    protected $request;

    /**
     * @param  Client  $client
     */
    public function __construct(Etherscan $client)
    {
        $this->client = $client;

        $this->request = new Request($client->getApiKeyToken(), $client->getNetName());
    }
}
