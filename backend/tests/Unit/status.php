<?php

namespace Tests\Unit;

use Tests\TestCase;

class StatusTest extends TestCase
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
