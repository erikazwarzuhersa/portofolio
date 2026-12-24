<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\Testimoni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_profile_and_four_default_services(): void
    {
        $this->withoutVite();

        $this->get('/')
            ->assertOk()
            ->assertSee('Erik Azwar Zuhersa')
            ->assertSee('Video & Motion Graphic')
            ->assertSee('Multimedia Event')
            ->assertSee('Website & Server')
            ->assertSee('Servis Laptop & Komputer')
            ->assertDontSee('id="testimoni"', false);
    }

    public function test_home_shows_only_testimonials_with_permission(): void
    {
        $this->withoutVite();
        Testimoni::create(['nama' => 'Klien tampil', 'isi' => 'Baik', 'izin_tampil' => true]);
        Testimoni::create(['nama' => 'Klien lain', 'isi' => 'Baik', 'izin_tampil' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Klien tampil')
            ->assertDontSee('Klien lain');
    }

    public function test_home_uses_saved_services(): void
    {
        $this->withoutVite();
        Layanan::create(['nama' => 'Produksi acara', 'deskripsi' => 'Multimedia panggung']);

        $this->get('/')->assertOk()->assertSee('Produksi acara')->assertSee('Multimedia panggung');
    }
}
