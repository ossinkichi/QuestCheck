<?php

namespace Tests\Feature\task;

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

        $response = $this->get('api/task/all/' . $user->id);

        $response->assertOk()->assertJsonStructure([
            'tasks' => []
        ]);
    }
}
