<?php

return [
    'disable' => env('CAPTCHA_DISABLE', false),

    'characters' => ['2', '3', '4', '6', '7', '8', '9', 'a', 'b', 'd', 'e', 'f', 'h', 'm', 'n', 'r', 't', 'x', 'y', 'A', 'B', 'D', 'E', 'F', 'H', 'M', 'N', 'R', 'T', 'X', 'Y'],

    'default' => [
        'length' => 6,  // уменьшено с 10 (слишком много)
        'width' => 160,
        'height' => 40,
        'quality' => 80,
        'math' => false,
        'expire' => 60,
        'encrypt' => false,
    ],

    'math' => [
        'length' => 3,  // теперь примеры вида "1 + 2 - 3"
        'width' => 140,
        'height' => 40,
        'quality' => 80,
        'math' => true,
    ],

    'flat' => [
        'length' => 5,
        'width' => 140,
        'height' => 46,
        'quality' => 80,
        'lines' => 4,
        'bgImage' => false,
        'bgColor' => '#f9f9f9',
        'fontColors' => ['#2c3e50', '#c0392b', '#16a085', '#8e44ad'],
        'contrast' => -2,
    ],

    'mini' => [
        'length' => 4,
        'width' => 80,
        'height' => 32,
    ],

    'inverse' => [
        'length' => 5,
        'width' => 140,
        'height' => 40,
        'quality' => 80,
        'sensitive' => false,
        'angle' => 8,
        'sharpen' => 3,
        'blur' => 0,
        'invert' => true,
        'contrast' => -2,
    ],
];
