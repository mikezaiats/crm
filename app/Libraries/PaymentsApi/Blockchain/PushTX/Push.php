<?php

namespace App\Libraries\PaymentsApi\Blockchain\PushTX;

class Push
{
    public $blockchain;

    public function __construct($blockchain)
    {
        $this->blockchain = $blockchain;
    }

    public function TX($hex)
    {
        $this->blockchain->post('pushtx', ['tx' => $hex]);

        return true;
    }
}
