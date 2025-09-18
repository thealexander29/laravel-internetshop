<?php

return [
    'default_status'   => 'created',
    'complete_status'  => 'completed',
    'cancel_status'    => 'canceled',
    'error_status'     => 'failed',
    'statuses'         => [
        'created'             => [
            'code'                   => 'created',
            'title'                  => 'Создан',
            'next'                   => 'in_process',
        ],
        'in_process'          => [
            'code'                   => 'in_process',
            'title'                  => 'В обработке',
            'next'                   => 'waiting_for_payment',
        ],
        'waiting_for_payment' => [
            'code'                   => 'waiting_for_payment',
            'title'                  => 'Ожидает оплаты',
            'next'                   => 'ready_to_issue',
            'skip_payments'          => ['cod'],
            'skip_payment_statuses'  => ['paid'],
            'require_payment_status' => 'paid',
        ],
        'ready_to_issue'      => [
            'code'                   => 'ready_to_issue',
            'title'                  => 'Готов к выдаче',
            'next'                   => 'sent_courier',
            'need_click'             => true,
            'skip_shippings'         => ['courier'],
        ],
        'sent_courier'        => [
            'code'                   => 'sent_courier',
            'title'                  => 'Передан курьеру',
            'skip_shippings'         => ['pickup'],
        ],
        'completed'           => [
            'code'                   => 'completed',
            'title'                  => 'Завершен',
        ],
        'canceled'            => [
            'code'                   => 'canceled',
            'title'                  => 'Отменен',
        ],
        'failed'              => [
            'code'                   => 'failed',
            'title'                  => 'Ошибка магазина',
        ],
    ],
];
