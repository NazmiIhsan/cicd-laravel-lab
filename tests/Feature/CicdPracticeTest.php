<?php

namespace Tests\Feature;

use Tests\TestCase;

class CicdPracticeTest extends TestCase
{
    public function test_homepage_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(100, 50);
    }
}
