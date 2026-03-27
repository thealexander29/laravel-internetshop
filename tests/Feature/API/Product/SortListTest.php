<?php

namespace API\Product;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\Feature\API\Product\TestCase;

class SortListTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_sort_list_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->getJson($this->getSortListUri());
        $response->assertOk();
        $response->assertExactJson(Config::get('product')['sort_data']);
    }
}
