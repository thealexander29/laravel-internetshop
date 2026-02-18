<?php

return [
    'storage_disk'             => 'public',
    'storage_path'             => 'storage/',
    'image_path'               => '/images',
    'default_image'            => 'assets/images/no_image.jpg',
    'default_background_image' => 'assets/images/no_background_image.png',
    'default_sort'             => 'sort-asc',
    'currency'                 => '$',
    'print_price_template'     => '{currency}{price}',
    'personal_url'             => '/personal',
    'unsubscribe_url_template' => '/unsubscribe?code={code}',
    'default_page'             => 1,
    'default_page_size'        => 12,
    'default_ttl'              => 60 * 60 * 24,
    'active_field'             => 'active',
    'active_value'             => 1,
    'admin_default_page'       => 1,
    'admin_default_page_size'  => 10,
    'admin_default_sort'       => 'id',
    'admin_default_order'      => 'desc',
];
