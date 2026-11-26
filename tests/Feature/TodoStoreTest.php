<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_正しい情報でTodoを作成できる(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/todos', [
            'title' => '買い物に行く',
            'description' => '牛乳を買う',
        ]);

        $response->assertRedirect(route('todos.index'));
        $this->assertDatabaseHas('todos', [
            'user_id' => $user->id,
            'title' => '買い物に行く',
        ]);
    }

    public function test_タイトルが空だと作成できない(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/todos', [
            'title' => '',
        ]);

        $response->assertSessionHasErrors('title');
        $this->assertDatabaseCount('todos', 0);
    }

    public function test_未ログインだと作成できない(): void
    {
        $response = $this->post('/todos', [
            'title' => '買い物に行く',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseCount('todos', 0);
    }
}
