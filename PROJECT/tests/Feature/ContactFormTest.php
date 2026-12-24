<?php

namespace Tests\Feature;

use App\Livewire\ContactForm;
use App\Models\Layanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_message_is_saved_for_selected_service(): void
    {
        $layanan = Layanan::create(['nama' => 'Video', 'deskripsi' => 'Editing']);

        Livewire::test(ContactForm::class)
            ->set('nama', 'Pengunjung')
            ->set('kontak', '08123456789')
            ->set('layanan_id', (string) $layanan->id)
            ->set('isi', 'Butuh video acara')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true);

        $this->assertDatabaseHas('pesan', [
            'layanan_id' => $layanan->id, 'nama' => 'Pengunjung', 'isi' => 'Butuh video acara',
        ]);
    }

    public function test_required_fields_are_validated(): void
    {
        Layanan::create(['nama' => 'Video', 'deskripsi' => 'Editing']);

        Livewire::test(ContactForm::class)
            ->call('submit')
            ->assertHasErrors(['nama', 'kontak', 'layanan_id', 'isi']);

        $this->assertDatabaseCount('pesan', 0);
    }
}
