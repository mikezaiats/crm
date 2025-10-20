<?php

namespace App\Libraries\PaymentsApi\Etherscan\Api;

use App\Libraries\PaymentsApi\Etherscan\Exception\ErrorException;

/**
 * The following are the limited list of supported Proxied APIs for Geth available through Etherscan. For the list of the parameters and descriptions
 * Parameters provided should be named like in the examples below. F
 * or compatibility with Parity, please prefix all hex strings with "0x"
 */
class Proxy extends AbstractApi
{
    /**
     * Returns the number of most recent block
     *
     * @return array
     *
     * @throws ErrorException
     */
    public function getTransactionByHash(string $hash)
    {
        return $this->request->exec([
            'module' => 'proxy',
            'action' => 'eth_getTransactionByHash',
            'txhash' => $hash
        ]);
    }

    /**
     * Returns the number of most recent block
     *
     * @return array
     *
     * @throws ErrorException
     */
    public function blockNumber()
    {
        return $this->request->exec([
            'module' => 'proxy',
            'action' => 'eth_blockNumber',
        ]);
    }

    /**
     * Returns information about a block by block number
     *
     * @param  booelan  $full_transaction
     * @return array
     *
     * @throws ErrorException
     */
    public function getBlockByNumber(bool $full_transaction)
    {
        return $this->request->exec([
            'module' => 'proxy',
            'action' => 'eth_getBlockByNumber',
            'tag' => 'latest',
            'boolean' => $full_transaction,
        ]);
    }

    /**
     * Returns the number of transactions sent from an address
     *
     * @param  string  $address Ether address.
     * @return array
     *
     * @throws ErrorException
     */
    public function getTransactionCount(string $address)
    {
        return $this->request->exec([
            'module' => 'proxy',
            'action' => 'eth_getTransactionCount',
            'tag' => 'latest',
            'address' => $address,
        ]);
    }

    /**
     * Creates new message call transaction or a contract creation for signed transactions
     *
     * @param  string  $hex raw transaction.
     * @return array
     *
     * @throws ErrorException
     */
    public function sendRawTransaction($hex)
    {
        return $this->request->exec([
            'module' => 'proxy',
            'action' => 'eth_sendRawTransaction',
            'hex' => $hex,
        ]);
    }

    /**
     * Returns the number of most recent block
     *
     * @return array
     *
     * @throws ErrorException
     */
    public function gasPrice()
    {
        return $this->request->exec([
            'module' => 'proxy',
            'action' => 'eth_gasPrice',
        ]);
    }

    /**
     * Makes a call or transaction, which won't be added to the blockchain and returns
     * the used gas, which can be used for estimating the used gas
     *
     * @param  string  $to 20 Bytes - The address the transaction is directed to.
     * @param  string  $value (optional) Integer of the value sent with this transaction
     * @param  string  $gasPrice (optional) Integer of the gasPrice used for each paid gas
     * @param  string  $gas (optional) Integer of the gas provided for the transaction execution.
     *                  eth_call consumes zero gas, but this parameter may be needed by some
     *                  executions.
     * @return array
     *
     * @throws ErrorException
     */
    public function estimateGas($to = null, $value = null, $gasPrice = null, $gas = null)
    {
        return $this->request->exec([
            'module' => 'proxy',
            'action' => 'eth_estimateGas',
            'to' => $to,
            'value' => $value,
            'gasPrice' => $gasPrice,
            'gas' => $gas,
        ]);
    }
}
