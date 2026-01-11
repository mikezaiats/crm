<?php

namespace App\Libraries\PaymentsApi\Etherscan\Exception;

use Exception;

class InvalidArgumentException extends Exception implements ExceptionInterface
{
    public function __construct($message)
    {
    }
}
