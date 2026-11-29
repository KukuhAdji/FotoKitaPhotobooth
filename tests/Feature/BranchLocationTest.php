<?php

namespace Tests\Feature;

use App\Models\Branch;
use Database\Seeders\BranchSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BranchLocationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_location_page_renders_centered_our_location_gis_section_without_old_event_form(): void
    {
        $this->seed(BranchSeeder::class);

        $response = $this->get(route('location'))->assertOk();

        $response->assertSee('Our Location');
        $response->assertSee('id="branch-map"', false);
        $response->assertSee(route('branches.geojson'), false);
        $response->assertSee('Ponorogo');
        $response->assertSee('Jember');
        $response->assertDontSee('Event location');
        $response->assertDontSee('Informasi yang perlu disiapkan');
    }

    public function test_geojson_endpoint_returns_rfc7946_coordinates_and_complete_outlet_details(): void
    {
        $this->seed(BranchSeeder::class);

        Branch::create([
            'name' => 'FotoKita Inactive',
            'city' => 'Surabaya',
            'type' => 'popup',
            'address' => 'Jl. Tidak Aktif',
            'latitude' => -7.25750000,
            'longitude' => 112.75210000,
            'is_active' => false,
        ]);

        $response = $this->getJson(route('branches.geojson'))
            ->assertOk()
            ->assertJsonPath('type', 'FeatureCollection')
            ->assertJsonCount(2, 'features');

        $first = $response->json('features.0');
        $this->assertSame('Feature', $first['type']);
        $this->assertSame('Point', $first['geometry']['type']);
        // Pastikan urutan koordinat standar GeoJSON [longitude, latitude]
        $this->assertEqualsWithDelta(111.462, $first['geometry']['coordinates'][0], 0.0001);
        $this->assertEqualsWithDelta(-7.8685, $first['geometry']['coordinates'][1], 0.0001);

        $props = $first['properties'];
        $this->assertSame('FotoKita Studio Ponorogo', $props['name']);
        $this->assertNotEmpty($props['address']);
        $this->assertNotEmpty($props['open_time']);
        $this->assertNotEmpty($props['close_time']);
        $this->assertNotEmpty($props['open_days']);
        $this->assertNotEmpty($props['closed_days']);
        $this->assertStringContainsString('google.com/maps/dir/', $props['google_maps_url']);
        $this->assertStringContainsString('wa.me/', (string) $props['whatsapp_url']);
    }
}
