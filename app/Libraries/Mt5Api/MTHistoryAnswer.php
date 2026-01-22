<?php

namespace App\Libraries\Mt5Api;

class MTHistoryAnswer
{
    public $RetCode = '-1';

    public $ConfigJson = '';

    /**
     * From json get class MTOrder
     * @return array(MTOrder)
     */
    public function GetFromJson()
    {
        $obj = MTJson::Decode($this->ConfigJson);
        if ($obj == null) {
            return;
        }

        //---
        return MTOrderJson::GetFromJson($obj);
    }
}
