<?php

return [
    'puckup'  => [
        'is_default'   => true,
    ],
    'courier' => [
        'is_default'   => false,
        'cart_total'   => [
            'to' => 5000,
        ],
        'cost'         => [
            'type'  => 'fix',
            'value' => 100,
        ],
        'need_address' => true,
    ],
    'click'   => [
        'is_default'   => false,
        'cost'         => [
            'type'  => 'percent',
            'value' => 5,
        ],
        'min_cost'     => 100,
        'need_address' => true,
    ],
];
