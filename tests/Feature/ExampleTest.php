<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_guests_can_view_the_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Belajar Lebih Cerdas', false);
        $response->assertSee(route('login'), false);
        $response->assertSee(route('register'), false);
    }
}
