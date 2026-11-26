<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoDestroyTest extends TestCase
{
    use RefreshDatabase;

    public function test_自分のTodoを削除できる(): void
    {
        $user = User::factory()->create();
        $todo = $user->todos()->create(['title' => '買い物に行く']);

        $response = $this->actingAs($user)->delete("/todos/{$todo->id}");

        $response->assertRedirect(route('todos.index'));
        $this->assertDatabaseMissing('todos', ['id' => $todo->id]);
    }

    public function test_他人のTodoを削除しようとすると403(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $todo = $other->todos()->create(['title' => '他人のTodo']);

        $response = $this->actingAs($user)->delete("/todos/{$todo->id}");

        $response->assertForbidden();
        $this->assertDatabaseHas('todos', ['id' => $todo->id]);
    }
}
