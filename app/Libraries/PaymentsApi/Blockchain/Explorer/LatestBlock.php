<?php

namespace App\Libraries\PaymentsApi\Blockchain\Explorer;

class LatestBlock
{
    /**
     * Properties
     */
    public $hash; // string

    public $time; // int

    public $timestamp; // int

    public $time_millis; // int

    public $block_index; // int

    public $height; // int

    public $tx_indexes = []; // Array of integer transaction indexes

    /**
     * Methods
     */
    public function __construct($json)
    {
        if (array_key_exists('hash', $json)) {
            $this->hash = $json['hash'];
        }

        if (array_key_exists('time', $json)) {
            $this->time = $json['time'];
            $this->timestamp = date('Y-m-d H:i:s', $json['time']);
            $this->time_millis = $json['time'] * 1000;
        }

        if (array_key_exists('block_index', $json)) {
            $this->block_index = $json['block_index'];
        }

        if (array_key_exists('height', $json)) {
            $this->height = $json['height'];
        }

        if (array_key_exists('txIndexes', $json)) {
            $this->tx_indexes[] = $json['txIndexes'];
        }
    }
}
