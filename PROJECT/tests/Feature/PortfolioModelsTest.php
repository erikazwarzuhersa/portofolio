<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Faq;
use App\Models\Karya;
use App\Models\Layanan;
use App\Models\Pesan;
use App\Models\Testimoni;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_layanan_has_karya_and_pesan(): void
    {
        $layanan = $this->buatLayanan();
        $karya = $this->buatKarya($layanan);
        $pesan = Pesan::create([
            'layanan_id' => $layanan->id,
            'nama' => 'Pengunjung',
            'kontak' => '08123456789',
            'isi' => 'Permintaan proyek',
            'tanggal' => '2026-12-24 10:00:00',
        ]);

        $this->assertTrue($layanan->karya->first()->is($karya));
        $this->assertTrue($layanan->pesan->first()->is($pesan));
        $this->assertTrue($karya->layanan->is($layanan));
        $this->assertTrue($pesan->layanan->is($layanan));
        $this->assertSame(2026, $karya->tahun);
        $this->assertSame('2026-12-24', $pesan->tanggal->toDateString());
    }

    public function test_testimoni_can_be_linked_or_standalone(): void
    {
        $karya = $this->buatKarya($this->buatLayanan());
        $linked = Testimoni::create([
            'karya_id' => $karya->id,
            'nama' => 'Klien',
            'isi' => 'Terima kasih',
            'izin_tampil' => true,
        ]);
        $standalone = Testimoni::create(['nama' => 'Klien lain', 'isi' => 'Baik']);

        $this->assertTrue($linked->karya->is($karya));
        $this->assertTrue($karya->testimoni->first()->is($linked));
        $this->assertNull($standalone->fresh()->karya_id);
        $this->assertFalse($standalone->fresh()->izin_tampil);

        $karya->delete();

        $this->assertNull($linked->fresh()->karya_id);
        $this->assertTrue($linked->fresh()->izin_tampil);
    }

    public function test_layanan_with_karya_cannot_be_deleted(): void
    {
        $layanan = $this->buatLayanan();
        $this->buatKarya($layanan);

        $this->expectException(QueryException::class);
        $layanan->delete();
    }

    public function test_layanan_with_pesan_cannot_be_deleted(): void
    {
        $layanan = $this->buatLayanan();
        Pesan::create([
            'layanan_id' => $layanan->id,
            'nama' => 'Pengunjung',
            'kontak' => '08123456789',
            'isi' => 'Pertanyaan',
        ]);

        $this->expectException(QueryException::class);
        $layanan->delete();
    }

    public function test_faq_and_artikel_can_be_saved(): void
    {
        $faq = Faq::create(['pertanyaan' => 'Area layanan?', 'jawaban' => 'Papua Barat']);
        $artikel = Artikel::create([
            'judul' => 'Catatan proyek',
            'slug' => 'catatan-proyek',
            'isi' => 'Isi artikel',
            'tanggal' => '2026-12-24',
        ]);

        $this->assertSame('Papua Barat', $faq->fresh()->jawaban);
        $this->assertSame('catatan-proyek', $artikel->fresh()->slug);
        $this->assertSame('2026-12-24', $artikel->fresh()->tanggal->toDateString());
    }

    private function buatLayanan(): Layanan
    {
        return Layanan::create(['nama' => 'Video', 'deskripsi' => 'Produksi video', 'urutan' => 1]);
    }

    private function buatKarya(Layanan $layanan): Karya
    {
        return Karya::create([
            'layanan_id' => $layanan->id,
            'judul' => 'Video acara',
            'slug' => 'video-acara',
            'peran' => 'Editor',
            'tahun' => 2026,
        ]);
    }
}
