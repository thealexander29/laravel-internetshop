<?php

namespace Tests\Feature\Client;

use Tests\TestCase;

class IndexTest extends TestCase
{
    public function test_a_client_index_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('client.main.index');
        $response->assertSeeText('Магазинчик');
        $response->assertSeeHtml("id=\"app\"");
    }
}
