<?php

namespace App\Libraries\PaymentsApi\Etherscan\Exception;

use Exception;

class ErrorException extends Exception implements ExceptionInterface
{
    public function __construct($message)
    {
    }
}
