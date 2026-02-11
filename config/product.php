<?php

return [
    'print_sale_template'    => '-{value}%',
    'default_min_price'      => 0,
    'default_max_price'      => 99999,
    'sort_data'              => [
        'sort-asc'   => 'По популярности',
        'title-asc'  => 'По алфавиту',
        'price-asc'  => 'По возрастанию цены',
        'price-desc' => 'По убыванию цены',
        'id-desc'    => 'По новизне',
        'count-desc' => 'По количеству на складе',
    ],
    'tabs_limit'             => 10,
    'show_url_template'      => '/product/{sku}',
];
