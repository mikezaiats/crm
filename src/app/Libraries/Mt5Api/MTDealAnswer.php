<?php

namespace App\Libraries\Mt5Api;

class MTDealAnswer
{
    public $RetCode = '-1';

    public $ConfigJson = '';

    /**
     * From json get class MTDeal
     * @return array(MTDeal)
     */
    public function GetFromJson()
    {
        $obj = MTJson::Decode($this->ConfigJson);
        if ($obj == null) {
            return;
        }

        //---
        return MTDealJson::GetFromJson($obj);
    }
}
