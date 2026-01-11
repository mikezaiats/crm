<?php

namespace App\Helpers\ApiCall\Src\CallersTypes;

use App\Helpers\ApiCall\Src\ApiCaller;
use App\Helpers\ApiCall\Src\Response\Response;

class DELETE extends Caller
{
    public function call(): Response
    {
        $request = ApiCaller::getInstance()->getRequest();
        $res = $request->withHeaders($this->headers)->delete($this->url);

        return new Response($res);
    }
}
