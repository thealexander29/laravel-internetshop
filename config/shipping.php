<?php

return [
    'puckup'  => [
        'is_default' => true,
    ],
    'courier' => [
        'is_default' => false,
        'cart_total' => [
            'to' => 5000,
        ],
        'cost'       => [
            'type'  => 'fix',
            'value' => 200,
        ],
    ],
    'click'   => [
        'is_default' => false,
        'cost'       => [
            'type'  => 'percent',
            'value' => 10,
        ],
        'max_cost'   => 500,
    ],
];
