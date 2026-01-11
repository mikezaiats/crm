<?php

namespace App\Libraries\PaymentsApi\Etherscan;

class APIConfig
{
    public static $blockTypes = [
        'blocks',
        'uncles',
    ];

    public const API_ENDPOINT = 'api';

    public const TESTNET_ROPSTEN = 'api-ropsten';

    public const TESTNET_KOVAN = 'api-kovan';

    public const TESTNET_RINKEBY = 'api-rinkeby';

    public const BLOCK_TYPE_BLOCKS = 'blocks';

    public const BLOCK_TYPE_UNCLES = 'uncles';

    /**
     * Returns API URL
     *
     * @param  null  $net
     * @return string
     */
    public static function getAPIUrl($net = null)
    {
        if (is_null($net)) {
            $net = self::API_ENDPOINT;
        }

        return "https://{$net}.etherscan.io/api";
    }
}
