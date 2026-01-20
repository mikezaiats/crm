<?php

return [
    'disable' => env('CAPTCHA_DISABLE', false),
    'characters' => [
        '0', '1', '2', '3', '4', '6', '7', '8', '9',
    ],
    'default' => [
        'length' => 9,
        'width' => 120,
        'height' => 36,
        'quality' => 90,
        'math' => false,
        'expire' => 60,
        'encrypt' => false,
    ],
    'math' => [
        'length' => 9,
        'width' => 120,
        'height' => 36,
        'quality' => 90,
        'math' => true,
    ],
    'flat' => [
        'length' => 6,
        'width' => 140,
        'height' => 40,
        'quality' => 75,
        'lines' => 8,
        'bgImage' => false,
        'bgColor' => '#FFFFFF',
        'fontColors' => [
            '#BD1C80',
            '#b30478',
            '#512382',
            '#b30479',
            '#d894bf',
            '#8e44ad',
            '#62398f',
            '#328ccd',
            '#2e7eb8'
        ],
        'contrast' => 0,
    ],
    'mini' => [
        'length' => 3,
        'width' => 60,
        'height' => 32,
    ],
    'inverse' => [
        'length' => 5,
        'width' => 120,
        'height' => 36,
        'quality' => 90,
        'sensitive' => true,
        'angle' => 12,
        'sharpen' => 10,
        'blur' => 2,
        'invert' => true,
        'contrast' => -5,
    ]
];
