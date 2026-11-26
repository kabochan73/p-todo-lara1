<?php

namespace Tests\Feature;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_ログイン済みなら自分のTodo一覧が表示される(): void
    {
        $user = User::factory()->create();
        $user->todos()->create(['title' => '自分のTodo']);

        $response = $this->actingAs($user)->get('/todos');

        $response->assertOk();
        $response->assertSee('自分のTodo');
    }

    public function test_他人のTodoは一覧に表示されない(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $other->todos()->create(['title' => '他人のTodo']);

        $response = $this->actingAs($user)->get('/todos');

        $response->assertOk();
        $response->assertDontSee('他人のTodo');
    }

    public function test_未ログインだとログイン画面にリダイレクトされる(): void
    {
        $response = $this->get('/todos');

        $response->assertRedirect('/login');
    }
}
