<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;

class PageTest extends TestCase
{
    public function test_home_page_loads(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
    }

    public function test_about_page_loads(): void
    {
        $response = $this->get(route('about'));
        $response->assertStatus(200);
    }

    public function test_services_page_loads(): void
    {
        $response = $this->get(route('services'));
        $response->assertStatus(200);
    }

    public function test_contact_page_loads(): void
    {
        $response = $this->get(route('contact'));
        $response->assertStatus(200);
    }

    public function test_api_health_loads(): void
    {
        $response = $this->getJson('/api/v1/health');
        $response->assertStatus(200)
            ->assertJson(['status' => 'ok', 'service' => 'TARSEGUIMIENTOGPS']);
    }
}
