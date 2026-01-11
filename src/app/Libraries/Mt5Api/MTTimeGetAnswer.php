<?php

namespace App\Libraries\Mt5Api;

class MTTimeGetAnswer
{
    public $RetCode = '-1';

    public $ConfigJson = '';

    /**
     * From json get class MTConTime
     * @return MTConTime
     */
    public function GetFromJson()
    {
        $obj = MTJson::Decode($this->ConfigJson);
        if ($obj == null) {
            return;
        }
        //---
        $result = new MTConTime();
        //---
        $result->Daylight = (int) $obj->Daylight;
        $result->DaylightState = (int) $obj->DaylightState;
        $result->TimeServer = (string) $obj->TimeServer;
        $result->TimeZone = (int) $obj->TimeZone;
        $result->Days = $obj->Days;
        //---
        $obj = null;

        //---
        return $result;
    }
}
