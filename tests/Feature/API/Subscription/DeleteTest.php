<?php

namespace API\Subscription;

use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\API\Subscription\TestCase;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_subscription_can_be_deleted(): void
    {
        $this->withoutExceptionHandling();
        $subscription = Subscription::factory()->create(['code' => 'test_subscription']);
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->deleteJson($this->getDeleteUri($subscription->code));
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_subscription_with_invalid_value_of_code_cannot_be_deleted(): void
    {
        $response = $this->deleteJson($this->getDeleteUri('test'));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('code');
    }
}
