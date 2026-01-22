<?php

namespace App\Libraries\Mt5Api;

class MTTimeServerAnswer
{
    public $RetCode = '-1';

    public $Time = 'none';

    /**
     * Get time in unix format
     * @return int
     */
    public function GetUnixTime()
    {
        $p = explode(' ', $this->Time, 2);

        return (int) $p[0];
    }
}
