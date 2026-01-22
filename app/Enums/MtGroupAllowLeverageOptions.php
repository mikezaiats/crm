<?php

namespace App\Enums;

enum MtGroupAllowLeverageOptions: int
{
    case NO = 0;
    case YES_REQUEST = 1;
    case YES_INSTANT = 2;

    public function getLabel(): string
    {
        return match ($this) {
            self::NO => __('content.no'),
            self::YES_REQUEST => __('content.yes_request'),
            self::YES_INSTANT => __('content.yes_instant'),
        };
    }
}
