<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_root_path_is_not_exposed_by_the_api_only_backend(): void
    {
        $response = $this->get('/');

        $response->assertNotFound();
    }
}
