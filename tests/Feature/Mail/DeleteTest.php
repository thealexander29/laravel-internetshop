<?php

namespace Tests\Feature\Mail;

use App\Models\Mail;
use App\Models\SubscriptionType;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_mail_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        SubscriptionType::factory()->create();
        $mail = Mail::factory()->create(['sent_at' => null]);
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($mail->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_mail_cannot_be_deleted_by_guest(): void
    {
        SubscriptionType::factory()->create();
        $mail = Mail::factory()->create(['sent_at' => null]);
        $response = $this->delete($this->getDeleteUri($mail->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_mail_cannot_be_deleted_by_user(): void
    {
        SubscriptionType::factory()->create();
        $mail = Mail::factory()->create(['sent_at' => null]);
        $response = $this->actingAsUser()->delete($this->getDeleteUri($mail->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_mail_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_mail_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }
}
