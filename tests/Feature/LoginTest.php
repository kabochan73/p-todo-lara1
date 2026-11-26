<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_正しい認証情報でログインできる(): void
    {
        $user = User::factory()->create(['password' => 'password12345']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password12345',
        ]);

        $response->assertRedirect(route('todos.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_間違ったパスワードではログインできない(): void
    {
        $user = User::factory()->create(['password' => 'password12345']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_5回失敗するとロックアウトされる(): void
    {
        $user = User::factory()->create(['password' => 'password12345']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'wrongpassword',
            ]);
        }

        // 正しいパスワードでもロックアウト中は拒否される
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password12345',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
