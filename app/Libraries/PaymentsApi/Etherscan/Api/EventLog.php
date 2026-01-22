<?php

namespace App\Libraries\PaymentsApi\Etherscan\Api;

class EventLog extends AbstractApi
{
    /**
     * Get Event Logs
     *
     * @param $address
     * @param $topic
     * @param  int  $startBlock
     * @param  string  $endBlock
     * @return mixed
     *
     * @throws \Etherscan\Exception\ErrorException
     */
    public function getLogs($address, $topic, $startBlock = 0)
    {
        $params = [
            'module' => 'logs',
            'action' => 'getLogs',
            'fromBlock' => $startBlock,
            'toBlock' => 'latest',
            'address' => $address,
            'topic0' => $topic,
        ];

        return $this->request->exec($params);
    }
}
