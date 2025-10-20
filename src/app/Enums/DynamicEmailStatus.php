<?php

namespace App\Enums;

enum DynamicEmailStatus: string
{
    case Delivered = 'delivered';
    case Failed = 'failed';
    case Opened = 'opened';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
