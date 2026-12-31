<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Test that root route displays the Welcome Page.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Platform Pelatihan dan Pengembangan SDM');
        $response->assertSee('PT SUCOFINDO (Persero)');
        $response->assertSee('Masuk / Login');
    }
}
