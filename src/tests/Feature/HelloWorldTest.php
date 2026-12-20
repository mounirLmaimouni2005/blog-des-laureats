<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class HelloWorldTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/hello');

        $response->assertStatus(200);
        $response->assertSee('Blog des Lauréats — Hello World');
        $response->assertSee('Laravel ' . app()->version());
        $response->assertSee('PHP' , phpversion());
    }
}
