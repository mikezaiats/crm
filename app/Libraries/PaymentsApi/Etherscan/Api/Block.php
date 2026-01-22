<?php

namespace App\Libraries\PaymentsApi\Etherscan\Api;

/**
 * Class Block
 */
class Block extends AbstractApi
{
    /**
     * Get Block And Uncle Rewards by BlockNo.
     *
     * @param  int  $blockNumber
     * @return array
     *
     * @throws \Etherscan\Exception\ErrorException
     */
    public function getBlockReward($blockNumber)
    {
        return $this->request->exec([
            'module' => 'block',
            'action' => 'getblockreward',
            'blockno' => $blockNumber,
        ]);
    }
}
