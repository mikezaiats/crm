<?php

namespace App\Callers;

/**
 * @method billPull($data)
 * @method payBill($data)
 */
class Efawateercom extends Caller
{
    public function beforeCallMethod($method, $params)
    {
        if (in_array($method, ['billPull', 'payBill'])) {
            $data = $params[0];
            $this->instance->checkSignature($data['MsgFooter']['Security']['Signature']);
        }
    }
}
