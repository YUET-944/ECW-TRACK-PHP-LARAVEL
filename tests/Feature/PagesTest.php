<?php

namespace Tests\Feature;

use Tests\TestCase;

class PagesTest extends TestCase
{
    private const PAGES = [
        'about-us',
        'automobile',
        'banking',
        'contact',
        'energy-chem',
        'fleet-management',
        'fmcg',
        'for-businesses',
        'for-individuals',
        'fuel-management',
        'industry',
        'insurance',
        'logistics',
        'media',
        'oil-gas',
        'our-history',
        'our-team',
        'pharma',
        'shop',
        'solutions',
        'telecom',
        'textile',
        'vehicle-tracking',
        'vehicle-video-surveillance',
    ];

    public function test_home_page_loads(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('ECW Track');
    }

    public function test_all_24_subpages_load(): void
    {
        foreach (self::PAGES as $page) {
            $response = $this->get("/{$page}");
            $response->assertStatus(200, "Failed loading /{$page}");
        }
    }

    public function test_legacy_html_urls_redirect(): void
    {
        $this->get('/index.html')->assertRedirect('/');

        foreach (self::PAGES as $page) {
            $this->get("/{$page}.html")->assertRedirect("/{$page}");
        }
    }

    public function test_api_health_endpoint(): void
    {
        $response = $this->getJson('/api/health');
        $response->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'service' => 'ecw-track-api',
            ]);
    }
}
