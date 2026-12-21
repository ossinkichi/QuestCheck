<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_register(): void
    {
        $response = $this->postJson('api/user/register', [
            'name' => 'Jhon Doe',
            'nick' => fake()->name('male'),
            'email' => 'example@gmail.com',
            'password' => 'passwordHash',
            'password_confirmation' => 'passwordHash'
        ], [
            'Content-Type' => 'application/json'
        ]);

        $response->assertStatus(201)->assertJsonStructure([
            'user' => [
                'id',
                'name',
                'nick',
                'email',
                'avatar'
            ],
            'token'
        ]);

        $this->assertTrue(Str::isUuid($response->json('user.id')));
        $this->assertNotEmpty($response->json('token'));
    }


    public function test_authLogin(): void
    {
        $user = User::factory()->create([
            'name' => 'Jhon Doe',
            'nick' => '',
            'email' => 'example@gmail.com',
            'password' => 'passwordHash',
        ]);

        $response = $this->postJson('api/user/login', [
            'email' => 'example@gmail.com',
            'password' =>  'passwordHash'
        ], [
            'Content-Type' => 'application/json'
        ]);

        $response->assertOk()->assertJsonStructure(['message', 'data' => [
            'user' => [
                'id',
                'name',
                'nick',
                'email_verified_at',
                'email',
                'avatar'
            ],
            'token'
        ]])->assertJsonPath('data.user.id', $user->id);

        $this->assertTrue(Str::isUuid($response->json('data.user.id')));
    }

    public function test_Usershow(): void
    {
        $user = User::factory()->create();
        $uuid = $user->id;

        $response = $this->get("/api/user/show/{$uuid}");

        $response->assertOk()->assertJsonStructure(
            [
                'message',
                'user' => [
                    "id",
                    "name",
                    "nick",
                    "email",
                    "avatar",
                    "email_verified_at",
                ]
            ]
        );

        $this->assertTrue(Str::isUuid($response->json('user.id')));
    }

    public function test_updateDataBasic(): void
    {
        $user = User::factory()->create();

        $response = $this->putJson('/api/user/update/basic', [
            'id' => $user->id,
            'name' => 'Jhon Doe',
            'email' => 'example@gmail.com',
            'password' => 'passwordHash'
        ], [
            'Content-Type' => 'application/json'
        ]);

        $response->assertStatus(201)->assertJsonStructure([
            'message',
            'user' => [
                "id",
                "name",
                "nick",
                "email",
                "avatar",
            ]
        ]);
    }

    public function test_updatePassword(): void
    {
        $user = User::factory()->create();

        $payload = $this->putJson('api/user/update/password', [
            'id' => $user->id,
            'current_password' => 'passwordHash',
            'newPassword' => 'passwordHash1',
            'newPassword_confirmation' => 'passwordHash1',
        ], [
            'Content-Type' => 'application/json'
        ]);

        $payload->assertStatus(201)->assertJsonStructure([]);
    }

    public function test_updateNick()
    {
        $user = User::factory()->create();

        $payload = $this->postJson('api/user/update/nick', [
            'id' => $user->id,
            'nick' => \fake()->userName,
            'password' => 'passwordHash'
        ]);

        $payload->assertStatus(201)->assertJson([]);
    }
}
