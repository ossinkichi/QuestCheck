<?php

namespace Tests\Feature;

use Tests\TestCase;

class status extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_status(): void
    {
        $response = $this->get('/api/status');

        $response->assertStatus(200);
    }
}
