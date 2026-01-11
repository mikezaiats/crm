<?php

namespace App\Libraries\PaymentsApi\Blockchain\Explorer;

use App\Libraries\PaymentsApi\Blockchain\Conversion\Conversion;

class Address
{
    /**
     * Properties
     */
    public $hash160; // string

    public $address; // string

    public $n_tx; // int

    public $total_received; // string, e.g. "12.64952835"

    public $total_sent; // string, e.g. "12.64952835"

    public $final_balance; // string, e.g. "12.64952835"

    public $transactions = []; // Array of Transaction objects

    /**
     * Methods
     */
    public function __construct($json)
    {
        if (array_key_exists('hash160', $json)) {
            $this->hash160 = $json['hash160'];
        }

        if (array_key_exists('address', $json)) {
            $this->address = $json['address'];
        }

        if (array_key_exists('n_tx', $json)) {
            $this->n_tx = $json['n_tx'];
        }

        if (array_key_exists('total_received', $json)) {
            $this->total_received = Conversion::BTC_int2str($json['total_received']);
        }

        if (array_key_exists('total_sent', $json)) {
            $this->total_sent = Conversion::BTC_int2str($json['total_sent']);
        }

        if (array_key_exists('final_balance', $json)) {
            $this->final_balance = Conversion::BTC_int2str($json['final_balance']);
        }

        if (array_key_exists('txs', $json)) {
            foreach ($json['txs'] as $txn) {
                $this->transactions[] = new Transaction($txn);
            }
        }
    }
}
