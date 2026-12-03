<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_application_homepage_redirects(): void
    {
        $response = $this->get('/');

        $response->assertRedirect();
    }
}