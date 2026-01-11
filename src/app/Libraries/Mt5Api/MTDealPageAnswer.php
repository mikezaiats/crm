<?php

namespace App\Libraries\Mt5Api;

class MTDealPageAnswer
{
    public $RetCode = '-1';

    public $ConfigJson = '';

    /**
     * From json get class MTDeal
     * @return array(MTDeal)
     */
    public function GetArrayFromJson()
    {
        $objects = MTJson::Decode($this->ConfigJson);
        if ($objects == null) {
            return;
        }
        $result = [];
        //---
        foreach ($objects as $obj) {
            $info = MTDealJson::GetFromJson($obj);
            //---
            $result[] = $info;
        }
        //---
        $objects = null;

        //---
        return $result;
    }
}
