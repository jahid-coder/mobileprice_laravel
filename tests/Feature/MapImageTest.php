<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MapImageTest extends TestCase
{
    /**
     * A basic feature test example.
     */

    public function test_map_image_saving()
    {
        Storage::fake('public');
        
        $lat = 23.8103;
        $lng = 90.4125;
        
        $filename = app()->make(\App\Services\VisitorService::class)
                    ->generateMapImage($lat, $lng);
        
        Storage::disk('public')->assertExists($filename);
        
        $this->assertStringContainsString('maps/', $filename);
    }

    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
