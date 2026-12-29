<?php

namespace Tests\Feature\user;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Str;


class RegisterUserTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_register_with_all_data(): void
    {
        $response = $this->postJson('api/user/register', [
            'name' => \fake()->name(),
            'nick' => fake()->name('male'),
            'email' => \fake()->email(),
            'password' => 'passw0rdH@sh',
            'password_confirmation' => 'passw0rdH@sh'
        ], [
            'Content-Type' => 'application/json'
        ]);

        $response->assertOk()->assertJsonStructure([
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

    public function test_register_only_the_required_data()
    {
        $response = $this->post('api/user/register', [
            'name' => \fake()->name(),
            'email' => \fake()->email(),
            'password' => 'passw0rdH@sh',
            'password_confirmation' => 'passw0rdH@sh'
        ], ['Content-Type' => 'application/json']);

        $response->assertOk()->assertJsonStructure([
            'user',
            'token'
        ]);

        $this->assertTrue(Str::isUuid($response->json('user.id')));
        $this->assertNotEmpty($response->json('token'));
    }

    public function test_register_password_not_authorized()
    {
        $response = $this->post('api/user/register', [
            'name' => \fake()->name(),
            'email' => \fake()->email(),
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ], ['Content-Type' => 'application/json']);

        $response->assertStatus(401)->assertJson(['message' => 'A senha deve possuir números,letras maiusculas,letras minusculas e caracteres especiais.']);
    }
}
