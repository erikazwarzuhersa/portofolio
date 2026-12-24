<?php

namespace Tests\Feature;

use Database\Seeders\LayananSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayananSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_services_can_be_seeded_more_than_once(): void
    {
        $this->seed(LayananSeeder::class);
        $this->seed(LayananSeeder::class);

        $this->assertDatabaseCount('layanan', 4);
        $this->assertDatabaseHas('layanan', ['nama' => 'Multimedia Event', 'nama_en' => 'Multimedia Events']);
    }
}
