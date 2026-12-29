<?php

namespace Tests\Feature\task;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GetTaskTest extends TestCase
{

    use RefreshDatabase;

    public function test_get_all_task_return_empty(): void
    {
        $user = User::factory()->create();

        $response = $this->get('api/tasks' . $user->id);

        $response->assertOk()->assertJsonStructure([
            'message'
        ]);
    }

    public function test_get_all_task_success()
    {
        $user = User::factory()->create();
        Task::factory(3)->create(['creator' => $user->id]);

        $response = $this->get('api/tasks' . $user->id);
        $response->dump();
        $response->assertOk()->assertJsonStructure([
            'tasks'
        ]);
    }

    public function test_get_one_task_success()
    {
        $user = User::factory()->create();

        $tasks = Task::factory(3)->create([
            'creator' => $user->id
        ]);

        $response = $this->get('api/task/' . $tasks->id);

        $response->assertOk()->assertJsonStructure([
            'id',
            'title',
            'descriptio',
            'repeat',
            'period',
            'created_at'
        ]);
    }

    public function test_get_one_task_failed()
    {
        $user = User::factory()->create();

        $response = $this->get('api/task/10kk3ii2978');

        $response->assertStatus(404);
    }
}
