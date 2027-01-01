<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminTest extends TestCase
{

    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);

        return $admin;
    }

    // مستخدم عنده Category فيها Todo واحدة
    private function makeUserWithTodo(): array
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => 'Work', 'slug' => 'work']);

        $user->todos()->create([
            'title' => 'Task',
            'description' => 'Test',
            'category_id' => $category->id,
            'status' => 'pending',
            'priority' => 'high',
        ]);

        return [$user, $category];
    }

    public function test_admin_can_list_users(): void
    {
        $this->makeUserWithTodo();
        $this->actingAsAdmin();

        $this->getJson('/api/v1/admin/users')
            ->assertOk()
            ->assertJsonCount(2, 'data');     // المستخدم + admin
    }

    public function test_admin_can_view_one_user(): void
    {
        [$user] = $this->makeUserWithTodo();
        $this->actingAsAdmin();

        $this->getJson("/api/v1/admin/users/{$user->id}")
            ->dump()
            ->assertOk()
            ->assertJsonPath('categories_count', 1)
            ->assertJsonPath('todos_count', 1)
            ->assertJsonPath('categories.0.todos_count', 1);
    }

    public function test_admin_can_list_category_todos(): void
    {
        [, $category] = $this->makeUserWithTodo();
        $this->actingAsAdmin();

        $this->getJson("/api/v1/admin/categories/{$category->id}/todos")
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson("/api/v1/admin/categories/{$category->id}/todos?priority=low")
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_admin_can_see_stats(): void
    {
        $this->makeUserWithTodo();
        $this->actingAsAdmin();

        $this->getJson('/api/v1/admin/stats')
            ->assertOk()
            ->assertJsonPath('users_count', 2)
            ->assertJsonPath('categories_count', 1)
            ->assertJsonPath('todos_count', 1);
    }

    public function test_normal_user_cannot_access_admin(): void
    {
        [$user, $category] = $this->makeUserWithTodo();
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/admin/users')->assertForbidden();
        $this->getJson("/api/v1/admin/users/{$user->id}")->assertForbidden();
        $this->getJson("/api/v1/admin/categories/{$category->id}/todos")->assertForbidden();
        $this->getJson('/api/v1/admin/stats')->assertForbidden();
    }

    public function test_guest_cannot_access_admin(): void
    {
        $this->getJson('/api/v1/admin/stats')->assertUnauthorized();
    }
}
