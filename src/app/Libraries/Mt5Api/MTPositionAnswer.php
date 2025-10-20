<?php

namespace App\Libraries\Mt5Api;

class MTPositionAnswer
{
    public $RetCode = '-1';

    public $ConfigJson = '';

    /**
     * From json get class MTPosition
     * @return array(MTPosition)
     */
    public function GetFromJson()
    {
        $obj = MTJson::Decode($this->ConfigJson);
        if ($obj == null) {
            return;
        }

        //---
        return MTPositionJson::GetFromJson($obj);
    }
}
