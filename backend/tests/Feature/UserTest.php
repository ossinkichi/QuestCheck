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
                'data' => [

                    "id",
                    "name",
                    "nick",
                    "email",
                    "avatar",
                    "email_verified_at",
                ]
            ]
        );
    }

    public function test_update(): void
    {
        $this->postJson('api/user/register', [
            'name' => 'Jhon Doe',
            'email' => 'example@gmail.com',
            'password' => 'passwordHash',
            'password_confirmation' => 'passwordHash'
        ], [
            'Content-Type' => 'application/json'
        ]);

        $response = $this->putJson('/api/user/update', [
            'id' => 1,
            'name' => 'Jhon Doe',
            'email' => 'example@gmail.com',
            'password' => 'passwordHash'
        ], [
            'Content-Type' => 'application/json'
        ]);

        $response->assertStatus(201)->assertJson([]);
    }
}
