<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Todo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TodoTest extends TestCase
{
    use RefreshDatabase;

    private function makeCategory(User $user): Category
    {
        return $user->categories()->create(['name' => 'Work', 'slug' => 'work']);
    }

    private function payload(Category $category, array $changes = []): array
    {
        return array_merge([
            'title' => 'Learn testing',
            'description' => 'Feature tests',
            'category_id' => $category->id,
            'status' => 'pending',
            'priority' => 'high',
        ], $changes);
    }

    private function makeTodo(User $user, array $changes = []): Todo
    {
        $category = $user->categories()->first() ?? $this->makeCategory($user);

        return $user->todos()->create($this->payload($category, $changes));
    }

    public function test_user_can_create_todo(): void
    {
        $user = User::factory()->create();
        $category = $this->makeCategory($user);
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/todos', $this->payload($category))->assertCreated();

        $this->assertDatabaseHas('todos', ['title' => 'Learn testing', 'user_id' => $user->id]);
    }

    public function test_user_sees_only_own_todos(): void
    {
        $user = User::factory()->create();
        $this->makeTodo($user);
        $this->makeTodo(User::factory()->create());
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/todos')->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_other_user_cannot_view_update_or_delete_todo(): void
    {
        $todo = $this->makeTodo(User::factory()->create());
        $other = User::factory()->create();
        $category = $this->makeCategory($other);
        Sanctum::actingAs($other);

        $this->getJson("/api/v1/todos/{$todo->id}")->assertForbidden();
        $this->putJson("/api/v1/todos/{$todo->id}", $this->payload($category))->assertForbidden();
        $this->deleteJson("/api/v1/todos/{$todo->id}")->assertForbidden();
    }

    public function test_owner_can_update_and_delete_todo(): void
    {
        $user = User::factory()->create();
        $todo = $this->makeTodo($user);
        Sanctum::actingAs($user);

        $this->putJson("/api/v1/todos/{$todo->id}", $this->payload($todo->category, ['title' => 'Updated']))
            ->assertOk();
        $this->assertDatabaseHas('todos', ['id' => $todo->id, 'title' => 'Updated']);

        $this->deleteJson("/api/v1/todos/{$todo->id}")->assertOk();
        $this->assertDatabaseMissing('todos', ['id' => $todo->id]);
    }

    public function test_admin_can_view_but_not_change_todo(): void
    {
        $todo = $this->makeTodo(User::factory()->create());
        $admin = User::factory()->create(['role' => 'admin']);
        $category = $this->makeCategory($admin);
        Sanctum::actingAs($admin);

        $this->getJson("/api/v1/todos/{$todo->id}")->assertOk();
        $this->putJson("/api/v1/todos/{$todo->id}", $this->payload($category))->assertForbidden();
        $this->deleteJson("/api/v1/todos/{$todo->id}")->assertForbidden();
    }

    public function test_user_cannot_use_another_users_category(): void
    {
        $category = $this->makeCategory(User::factory()->create());
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/todos', $this->payload($category))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('category_id');
    }

    public function test_user_can_filter_and_search_todos(): void
    {
        $user = User::factory()->create();
        $this->makeTodo($user, ['title' => 'Learn Laravel', 'priority' => 'high']);
        $this->makeTodo($user, ['title' => 'Buy milk', 'priority' => 'low']);
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/todos?priority=low')->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/todos?search=Laravel')->assertJsonCount(1, 'data');
    }
}
