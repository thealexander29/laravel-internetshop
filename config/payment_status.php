<?php

return [
    'default_status'  => 'not_paid',
    'paid_status'     => 'paid',
    'statuses'         => [
        'not_paid' => [
            'code'  => 'not_paid',
            'title' => 'Не оплачен',
        ],
        'paid'     => [
            'code'  => 'paid',
            'title' => 'Оплачен',
        ],
    ],
];
