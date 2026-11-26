<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_正しい情報で会員登録できる(): void
    {
        $response = $this->post('/register', [
            'name' => 'テスト太郎',
            'email' => 'taro@example.com',
            'password' => 'password12345',
            'password_confirmation' => 'password12345',
        ]);

        $response->assertRedirect(route('todos.index'));
        $this->assertDatabaseHas('users', ['email' => 'taro@example.com']);
        $this->assertAuthenticated();
    }

    public function test_既に登録済みのメールアドレスでは会員登録できない(): void
    {
        User::factory()->create(['email' => 'taro@example.com']);

        $response = $this->post('/register', [
            'name' => 'テスト太郎',
            'email' => 'taro@example.com',
            'password' => 'password12345',
            'password_confirmation' => 'password12345',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_必須項目が空だと会員登録できない(): void
    {
        $response = $this->post('/register', [
            'name' => '',
            'email' => '',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertGuest();
    }

    public function test_パスワード確認が一致しないと会員登録できない(): void
    {
        $response = $this->post('/register', [
            'name' => 'テスト太郎',
            'email' => 'taro@example.com',
            'password' => 'password12345',
            'password_confirmation' => 'different12345',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_パスワードはハッシュ化されて保存される(): void
    {
        $this->post('/register', [
            'name' => 'テスト太郎',
            'email' => 'taro@example.com',
            'password' => 'password12345',
            'password_confirmation' => 'password12345',
        ]);

        $user = User::where('email', 'taro@example.com')->first();

        $this->assertNotSame('password12345', $user->password);
        $this->assertTrue(Hash::check('password12345', $user->password));
    }
}
