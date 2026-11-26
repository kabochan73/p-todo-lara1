<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_自分のTodoを編集できる(): void
    {
        $user = User::factory()->create();
        $todo = $user->todos()->create(['title' => '買い物に行く']);

        $response = $this->actingAs($user)->put("/todos/{$todo->id}", [
            'title' => '買い物に行く（更新済み）',
        ]);

        $response->assertRedirect(route('todos.index'));
        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'title' => '買い物に行く（更新済み）',
        ]);
    }

    public function test_他人のTodoを編集しようとすると403(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $todo = $other->todos()->create(['title' => '他人のTodo']);

        $response = $this->actingAs($user)->put("/todos/{$todo->id}", [
            'title' => '書き換えてみる',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'title' => '他人のTodo',
        ]);
    }

    public function test_タイトルが空だと更新できない(): void
    {
        $user = User::factory()->create();
        $todo = $user->todos()->create(['title' => '買い物に行く']);

        $response = $this->actingAs($user)->put("/todos/{$todo->id}", [
            'title' => '',
        ]);

        $response->assertSessionHasErrors('title');
        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'title' => '買い物に行く',
        ]);
    }
}
