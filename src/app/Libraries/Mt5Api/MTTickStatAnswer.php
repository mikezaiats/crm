<?php

namespace App\Libraries\Mt5Api;

class MTTickStatAnswer
{
    public $RetCode = '-1';

    public $TransId = 0;

    public $ConfigJson = '';

    /**
     * From json get class MTTickStat
     * @return array(MTTickStat)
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
            $info = MTTickStatJson::GetFromJson($obj);
            //---
            $result[] = $info;
        }
        //---
        $objects = null;

        //---
        return $result;
    }
}
