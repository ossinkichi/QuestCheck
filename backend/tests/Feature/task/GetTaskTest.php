<?php

namespace Tests\Feature\task;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GetTaskTest extends TestCase
{

    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_get_all_task_return_empty(): void
    {
        $user = User::factory()->create();

        $response = $this->get('api/tasks' . $user->id);

        $response->assertOk()->assertJsonStructure([
            'tasks' => []
        ]);
    }

    public function test_get_one_task()
    {
        $user = User::factory()->create();

        $tasks = Task::factory()->create([
            'creator' => $user->id
        ]);

        $response = $this->get('api/task/' . $tasks->id);
    }
}
