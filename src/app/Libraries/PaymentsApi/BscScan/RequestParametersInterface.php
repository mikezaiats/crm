<?php

namespace App\Libraries\PaymentsApi\BscScan;

interface RequestParametersInterface
{
    public function setEndPointRequestParameters(string $action): array;
}
