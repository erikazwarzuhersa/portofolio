<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Layanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioLanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_home_uses_translated_content_and_links_back_to_indonesian(): void
    {
        $this->withoutVite();
        Layanan::create([
            'nama' => 'Produksi video', 'nama_en' => 'Video production',
            'deskripsi' => 'Editing', 'deskripsi_en' => 'Editing services',
        ]);

        $this->get('/en')->assertOk()
            ->assertSee('About me')
            ->assertSee('Video production')
            ->assertSee('hreflang="id"', false);
        $this->get('/')->assertOk()->assertSee('Produksi video');
    }

    public function test_blog_only_shows_published_articles_and_falls_back_to_indonesian(): void
    {
        $this->withoutVite();
        Artikel::create(['judul' => 'Catatan', 'slug' => 'catatan', 'isi' => 'Isi artikel', 'tanggal' => today()]);
        Artikel::create(['judul' => 'Mendatang', 'slug' => 'mendatang', 'isi' => 'Nanti', 'tanggal' => today()->addDay()]);

        $this->get('/en/blog')->assertOk()->assertSee('Catatan')->assertDontSee('Mendatang');
        $this->get('/en/blog/catatan')->assertOk()
            ->assertSee('Isi artikel')
            ->assertSee(route('artikel.show', 'catatan'));
        $this->get('/blog/mendatang')->assertNotFound();
    }
}
