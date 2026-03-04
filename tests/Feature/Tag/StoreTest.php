<?php

namespace Tests\Feature\Tag;

use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StoreTest extends TestCase
{
    use RefreshDatabase;
    private const URI = '/admin/tags';

    private function getUri(): string
    {
        return self::URI;
    }

    public function test_a_tag_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsAdmin()->post($this->getUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $tag = Tag::query()->first();
        $this->assertEquals($data['title'], $tag->title);
    }

    public function test_a_tag_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->post($this->getUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_tag_cannot_be_stored_by_user(): void
    {
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsUser()->post($this->getUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_tag_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getUri());
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_tag_with_empty_title_cannot_be_stored(): void
    {
        $data = [
            'title' => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_tag_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $data = [
            'title' => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }
}
