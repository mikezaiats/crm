<?php

namespace App\Libraries\Mt5Api;

class MTUserLoginsAnswer
{
    public $RetCode = '-1';

    public $ConfigJson = '';

    /**
     * From json get array logins
     * @return array(int)
     */
    public function GetFromJson()
    {
        $objects = MTJson::Decode($this->ConfigJson);
        if ($objects == null) {
            return;
        }
        $result = [];
        //---
        foreach ($objects as $obj) {
            //---
            $result[] = (int) $obj;
        }
        //---
        $objects = null;

        //---
        return $result;
    }
}
