<?php

namespace App\Enums;

enum OrderStatusesEnum: string
{
    case PENDING = '0';
    case APPROVED = '1';
    case REJECTED = '-1';
    case CANCELED = '-2';
}
