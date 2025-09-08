<?php

return [
    'default_status'   => 'created',
    'complete_status'  => 'completed',
    'cancel_status'    => 'canceled',
    'error_status'     => 'failed',
    'statuses'         => [
        'created'       => [
            'code'           => 'created',
            'title'          => 'Создан',
            'next'           => 'confirmed',
        ],
        'confirmed'     => [
            'code'           => 'confirmed',
            'title'          => 'Подтвержден',
            'next'           => 'shipped',
        ],
        'shipped'       => [
            'code'           => 'shipped',
            'title'          => 'Передан службе доставки',
            'next'           => 'ready_to_issue',
        ],
        'ready_to_issue' => [
            'code'           => 'ready_to_issue',
            'title'          => 'Готов к выдаче',
            'next'           => 'sent_courier',
            'need_click'     => true,
            'skip_shippings' => ['courier'],
        ],
        'sent_courier'   => [
            'code'           => 'sent_courier',
            'title'          => 'Передан курьеру',
            'next'           => 'completed',
            'skip_shippings' => ['pickup'],
        ],
        'completed'     => [
            'code'           => 'completed',
            'title'          => 'Завершен',
        ],
        'canceled'      => [
            'code'           => 'canceled',
            'title'          => 'Отменен',
        ],
        'failed'        => [
            'code'           => 'failed',
            'title'          => 'Ошибка магазина',
        ],
    ],
];
