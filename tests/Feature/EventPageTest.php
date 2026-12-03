<?php

namespace Tests\Feature;

use Tests\TestCase;

class EventPageTest extends TestCase
{
    public function test_events_page_loads(): void
    {
        $response = $this->get('/events');

        $response->assertStatus(200);
    }
}
