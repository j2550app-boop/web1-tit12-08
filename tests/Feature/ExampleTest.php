<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('สร้างการ์ดอวยพร');
    }

    public function test_card_form_requires_all_fields(): void
    {
        $this->get('/?to=Alice')
            ->assertSessionHasErrors(['from', 'wish']);
    }

    public function test_card_redirects_and_displays_values(): void
    {
        $response = $this->get('/?to=Alice&from=Bob&wish=Happy+Birthday');

        $response->assertRedirect();
        $location = $response->headers->get('Location');
        $this->assertIsString($location);

        $this->get($location)
            ->assertOk()
            ->assertSee('ถึง Alice')
            ->assertSee('Happy Birthday')
            ->assertSee('จาก Bob');
    }
}
