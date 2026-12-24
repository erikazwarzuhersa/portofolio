<?php

namespace Tests\Feature;

use App\Models\Karya;
use App\Models\Layanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioWorkTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_detail_render_uploaded_and_linked_media(): void
    {
        $this->withoutVite();
        $layanan = Layanan::create(['nama' => 'Video', 'deskripsi' => 'Editing']);
        $karya = Karya::create([
            'layanan_id' => $layanan->id, 'judul' => 'Acara', 'slug' => 'acara',
            'peran' => 'Editor', 'tahun' => 2026,
            'gambar' => 'karya/gambar/acara.jpg', 'video' => 'karya/video/acara.mp4',
        ]);

        $this->get('/')->assertOk()->assertSee('/storage/karya/gambar/acara.jpg');
        $this->get('/karya/acara')->assertOk()
            ->assertSee('<video', false)
            ->assertSee('/storage/karya/video/acara.mp4');

        $karya->update([
            'gambar' => 'https://example.com/acara.jpg',
            'video' => 'https://example.com/acara.mp4',
        ]);

        $this->get('/')->assertOk()->assertSee('https://example.com/acara.jpg');
        $this->get('/karya/acara')->assertOk()->assertSee('https://example.com/acara.mp4');
    }

    public function test_work_cards_link_to_details_and_include_filter_ids(): void
    {
        $this->withoutVite();
        $layanan = Layanan::create(['nama' => 'Video', 'deskripsi' => 'Editing']);
        Karya::create([
            'layanan_id' => $layanan->id, 'judul' => 'Acara', 'slug' => 'acara',
            'peran' => 'Editor', 'tahun' => 2026,
        ]);

        $this->get('/')->assertOk()
            ->assertSee('data-service="'.$layanan->id.'"', false)
            ->assertSee('data-filter="'.$layanan->id.'"', false)
            ->assertSee(route('karya.show', 'acara'));
        $this->get('/karya/acara')->assertOk()->assertSee('Acara')->assertSee('Editor');
        $this->get('/karya/tidak-ada')->assertNotFound();
    }

    public function test_showreel_is_not_embedded_before_it_is_played(): void
    {
        $this->withoutVite();
        config(['portfolio.showreel_youtube_id' => 'abcdefghijk']);

        $this->get('/')->assertOk()
            ->assertSee('data-showreel-open="abcdefghijk"', false)
            ->assertDontSee('<iframe', false);
    }
}
