<?php

namespace App\Libraries\PaymentsApi\Blockchain\Explorer;

use App\Libraries\PaymentsApi\Blockchain\Conversion\Conversion;

class Output
{
    /**
     * Properties
     */
    public $n; // int

    public $value; // string, e.g. "12.64952835"

    public $int_value; // integer, e.g. "360251"

    public $address; // string

    public $tx_index; // int

    public $script; // string

    public $spent; // bool

    public $address_tag;

    public $address_tag_link;

    /**
     * Methods
     */
    public function __construct($json)
    {
        if (array_key_exists('n', $json)) {
            $this->n = $json['n'];
        }

        if (array_key_exists('value', $json)) {
            $this->int_value = $json['value'];
            $this->value = Conversion::BTC_int2str($json['value']);
        }

        if (array_key_exists('addr', $json)) {
            $this->address = $json['addr'];
        }

        if (array_key_exists('tx_index', $json)) {
            $this->tx_index = $json['tx_index'];
        }

        if (array_key_exists('script', $json)) {
            $this->script = $json['script'];
        }

        if (array_key_exists('spent', $json)) {
            $this->spent = $json['spent'];
        }

        if (array_key_exists('addr_tag', $json)) {
            $this->address_tag = $json['addr_tag'];
        }

        if (array_key_exists('addr_tag_link', $json)) {
            $this->address_tag_link = $json['addr_tag_link'];
        }
    }
}
