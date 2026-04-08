<?php

namespace Models\Traits;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithActiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_model_can_get_active_title_attribute(): void
    {
        $category = Category::factory()->create(['active' => true]);
        $category2 = Category::factory()->create(['active' => false]);
        $this->assertEquals(Category::ACTIVE_TITLE, $category->activeTitle);
        $this->assertEquals(Category::INACTIVE_TITLE, $category2->activeTitle);
    }
}
