<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoToggleTest extends TestCase
{
    use RefreshDatabase;

    public function test_完了状態を切り替えられる(): void
    {
        $user = User::factory()->create();
        $todo = $user->todos()->create(['title' => '買い物に行く', 'is_completed' => false]);

        $response = $this->actingAs($user)->patch("/todos/{$todo->id}/toggle");

        $response->assertRedirect(route('todos.index'));
        $this->assertTrue($todo->refresh()->is_completed);

        $this->actingAs($user)->patch("/todos/{$todo->id}/toggle");

        $this->assertFalse($todo->refresh()->is_completed);
    }

    public function test_他人のTodoの完了状態を切り替えようとすると403(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $todo = $other->todos()->create(['title' => '他人のTodo', 'is_completed' => false]);

        $response = $this->actingAs($user)->patch("/todos/{$todo->id}/toggle");

        $response->assertForbidden();
        $this->assertFalse($todo->refresh()->is_completed);
    }
}
