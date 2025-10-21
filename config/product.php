<?php

return [
    'image_path'             => '/images',
    'default_image'          => 'no_image.jpg',
    'currency'               => '$',
    'print_price_template'   => '{currency}{price}',
    'print_sale_template'    => '-{value}%',
    'page_size'              => 12,
    'default_min_price'      => 0,
    'default_max_price'      => 99999,
    'default_sort'           => 'id-asc',
    'sort_data'              => [
        'id-asc'     => 'По порядку',
        'title-asc'  => 'По алфавиту',
        'price-asc'  => 'По возрастанию цены',
        'price-desc' => 'По убыванию цены',
        'id-desc'    => 'По новизне',
        'count-desc' => 'По количеству на складе',
    ],
];
