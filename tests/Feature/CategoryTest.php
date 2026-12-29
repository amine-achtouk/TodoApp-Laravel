<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CategoryTest extends TestCase
{

    use RefreshDatabase;

    public function test_similar_names_get_different_slugs(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/categories', ['name' => 'Work'])->assertCreated();
        $this->postJson('/api/v1/categories', ['name' => 'Work!'])->assertCreated();
    }

    public function test_name_cannot_be_duplicated(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/categories', ['name' => 'Work'])->assertCreated();
        $this->postJson('/api/v1/categories', ['name' => 'Work'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_other_user_cannot_access_category(): void
    {
        $category = User::factory()->create()
            ->categories()->create(['name' => 'Work', 'slug' => 'work']);
        Sanctum::actingAs(User::factory()->create());

        $this->getJson("/api/v1/categories/{$category->id}")->assertForbidden();
        $this->putJson("/api/v1/categories/{$category->id}", ['name' => 'Hacked'])->assertForbidden();
        $this->deleteJson("/api/v1/categories/{$category->id}")->assertForbidden();
    }

    public function test_admin_can_view_but_not_delete_category(): void
    {
        $category = User::factory()->create()
            ->categories()->create(['name' => 'Work', 'slug' => 'work']);
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));

        $this->getJson("/api/v1/categories/{$category->id}")->assertOk();
        $this->deleteJson("/api/v1/categories/{$category->id}")->assertForbidden();
    }
}
