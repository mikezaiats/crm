<?php

namespace App\Libraries\Manaf;

/**
 * Description of Manaf
 *
 * @author a.aleasha
 */
class ErrorCodes
{
    public static function getMessage($code)
    {
        $arrCode = [
            0 => 'success',
            1 => 'fail',
            3 => 'missing data',
            4 => 'success with error',
            5 => 'already defined',
            6 => 'not exist',
            7 => 'already linked',
            8 => 'invalid cellular',
            9 => 'accounts linked successfully',
            10 => 'accounts removed successfully',
            11 => 'not valid otp',
            12 => 'not linked',
            13 => 'accounts already linked',
            14 => 'request sent for approving',
            15 => 'update success',
            16 => 'insufficient balance',
        ];

        return $arrCode[$code] ?? 'Unknown error.';
    }
}
