<?php

namespace Tests\Feature\task;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateTaskTest extends TestCase
{

    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_create_success(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson('/api/task/create', [
            'creator' => $user->id,
            'title' => 'Uma tarefa.',
            'description' => '',
            'repeat' => true,
            'period' =>  '',
        ], [
            'Content-Type' => 'application/json'
        ]);

        $response->assertStatus(201);
    }

    public function test_create_required_data_not_exist()
    {
        $user = User::factory()->create();

        $response = $this->postJson('/api/task/create', [
            'creator',
            'title',
            'description' => '',
            'repeat' => true,
            'period' =>  '',
        ], [
            'Content-Type' => 'application/json'
        ]);

        $response->assertStatus(422);
    }
}
