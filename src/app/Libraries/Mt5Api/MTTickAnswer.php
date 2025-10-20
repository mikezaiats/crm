<?php

namespace App\Libraries\Mt5Api;

class MTTickAnswer
{
    public $RetCode = '-1';

    public $TransId = 0;

    public $ConfigJson = '';

    /**
     * From json get class MTTick
     * @return array(MTTick)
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
            $info = MTTickJson::GetFromJson($obj);
            //---
            $result[] = $info;
        }
        //---
        $objects = null;

        //---
        return $result;
    }
}
