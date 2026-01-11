<?php

namespace App\Libraries\PaymentsApi\Etherscan;

use App\Libraries\PaymentsApi\Etherscan\Api\Account;
use App\Libraries\PaymentsApi\Etherscan\Api\Block;
use App\Libraries\PaymentsApi\Etherscan\Api\Contract;
use App\Libraries\PaymentsApi\Etherscan\Api\EventLog;
use App\Libraries\PaymentsApi\Etherscan\Api\Proxy;
use App\Libraries\PaymentsApi\Etherscan\Api\Stats;
use App\Libraries\PaymentsApi\Etherscan\Api\Transaction;
use App\Libraries\PaymentsApi\Etherscan\Exception\InvalidArgumentException;

class Etherscan
{
    /**
     * Etherscan API key token.
     *
     * @var string
     */
    private $apiKeyToken;

    /**
     * @var string testnet name or mainnet by default.
     */
    private $netName;

    public function __construct($apiKeyToken = null, $netName = null)
    {
        if (is_null($apiKeyToken)) {
            return;
        }

        $this->apiKeyToken = $apiKeyToken;
        $this->netName = $netName;
    }

    /**
     * @param  string  $name
     * @return ApiInterface
     *
     * @throws InvalidArgumentException
     */
    public function api($name)
    {
        switch ($name) {
            case 'account':
                $api = new Account($this);

                break;
            case 'block':
                $api = new Block($this);

                break;
            case 'contract':
                $api = new Contract($this);

                break;
            case 'eventLog':
                $api = new EventLog($this);

                break;
            case 'proxy':
                $api = new Proxy($this);

                break;
            case 'stats':
                $api = new Stats($this);

                break;
            case 'transaction':
                $api = new Transaction($this);

                break;
            default:
                throw new InvalidArgumentException(sprintf('Undefined api instance called: "%s"', $name));
        }

        return $api;
    }

    public function getApiKeyToken()
    {
        return $this->apiKeyToken;
    }

    public function getNetName()
    {
        return $this->netName;
    }
}
