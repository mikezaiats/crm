<?php

namespace App\Libraries\PaymentsApi\Blockchain\Explorer;

use App\Libraries\PaymentsApi\Blockchain\Exception\FormatError;

class Explorer
{
    public $blockchain;

    public function __construct($blockchain)
    {
        $this->blockchain = $blockchain;
    }

    public function getBlock($hash)
    {
        return new Block($this->blockchain->get('rawblock/'.$hash, ['format' => 'json']));
    }

    public function getBlocksAtHeight($height)
    {
        if (!is_int($height)) {
            throw new FormatError('Block height must be iteger.');
        }
        $blocks = [];
        $json = $this->blockchain->get('block-height/'.$height, ['format' => 'json']);
        if (array_key_exists('blocks', $json)) {
            foreach ($json['blocks'] as $block) {
                $blocks[] = new Block($block);
            }
        }

        return $blocks;
    }

    public function getTransactionsByAddress($address)
    {
        return new Address($this->blockchain->get('rawaddr/'.$address, ['format' => 'json']));
    }

    public function getTransaction($hash)
    {
        return new Transaction($this->blockchain->get('rawtx/'.$hash, ['format' => 'json']));
    }

    public function getBase58Address($address, $limit = 100, $offset = 0, $filter = FilterType::RemoveUnspendable)
    {
        return $this->getAddress($address, $limit, $offset, $filter);
    }

    public function getHash160Address($address, $limit = 100, $offset = 0, $filter = FilterType::RemoveUnspendable)
    {
        return $this->getAddress($address, $limit, $offset, $filter);
    }

    public function getAddress($address, $limit = 100, $offset = 0, $filter = FilterType::RemoveUnspendable)
    {
        $params = [
            'format' => 'json',
            'limit' => intval($limit),
            'offset' => intval($offset),
            'filter' => intval($filter),
        ];

        return new Address($this->blockchain->get('address/'.$address, $params));
    }

    public function getXpub($xpub, $limit = 100, $offset = 0, $filter = FilterType::RemoveUnspendable)
    {
        $params = [
            'format' => 'json',
            'n' => intval($limit),
            'offset' => intval($offset),
            'filter' => intval($filter),
            'active' => $xpub,
        ];
        $resp = $this->blockchain->get('multiaddr?', $params);

        if (array_key_exists('addresses', $resp)) {
            $xpub = new Xpub($resp['addresses'][0]);
            if (array_key_exists('txs', $resp)) {
                foreach ($resp['txs'] as $txn) {
                    $xpub->transactions[] = new Transaction($txn);
                }
            }
        }

        return $xpub;
    }

    public function getMultiAddress($addresses, $limit = 100, $offset = 0, $filter = FilterType::RemoveUnspendable)
    {
        if (!is_array($addresses)) {
            throw new FormatError('Must pass array argument.');
        }

        $params = [
            'format' => 'json',
            'limit' => intval($limit),
            'offset' => intval($offset),
            'filter' => intval($filter),
            'active' => implode('|', $addresses),
        ];

        return new MultiAddress($this->blockchain->get('multiaddr?', $params));
    }

    public function getUnspentOutputs($addresses, $confirmations = 0, $limit = 100)
    {
        if (is_array($addresses)) {
            $addresses = implode('|', $addresses);
        }

        $params = [
            'format' => 'json',
            'limit' => intval($limit),
            'confirmations' => intval($confirmations),
            'active' => $addresses,
        ];
        $json = $this->blockchain->get('unspent', $params);
        $outputs = [];
        if (array_key_exists('unspent_outputs', $json)) {
            foreach ($json['unspent_outputs'] as $output) {
                $outputs[] = new UnspentOutput($output);
            }
        }

        return $outputs;
    }

    public function getLatestBlock()
    {
        return new LatestBlock($this->blockchain->get('latestblock', ['format' => 'json']));
    }

    public function getUnconfirmedTransactions()
    {
        $json = $this->blockchain->get('unconfirmed-transactions', ['format' => 'json']);
        $txn = [];
        if (array_key_exists('txs', $json)) {
            foreach ($json['txs'] as $tx) {
                $txn[] = new Transaction($tx);
            }
        }

        return $txn;
    }

    public function getBlocksForDay($unix_time = 0)
    {
        $time_ms = strval($unix_time).'000';

        return $this->processSimpleBlockJSON($this->blockchain->get('blocks/'.$time_ms, ['format' => 'json']));
    }

    public function getBlocksByPool($pool)
    {
        return $this->processSimpleBlockJSON($this->blockchain->get('blocks/'.$pool, ['format' => 'json']));
    }

    private function processSimpleBlockJSON($json)
    {
        $blocks = [];
        if (array_key_exists('blocks', $json)) {
            foreach ($json['blocks'] as $block) {
                $blocks[] = new SimpleBlock($block);
            }
        }

        return $blocks;
    }
}
