<?php

namespace App\Livewire;

use App\Http\Requests\StorePesanRequest;
use App\Models\Layanan;
use App\Models\Pesan;
use Illuminate\View\View;
use Livewire\Component;

class ContactForm extends Component
{
    public string $nama = '';

    public string $kontak = '';

    public string $layanan_id = '';

    public string $isi = '';

    public bool $sent = false;

    public string $locale = 'id';

    public function mount(): void
    {
        $this->locale = app()->getLocale();
    }

    public function hydrate(): void
    {
        app()->setLocale($this->locale === 'en' ? 'en' : 'id');
    }

    protected function rules(): array
    {
        return (new StorePesanRequest)->rules();
    }

    protected function messages(): array
    {
        return (new StorePesanRequest)->messages();
    }

    public function submit(): void
    {
        Pesan::create($this->validate());
        $this->reset('nama', 'kontak', 'layanan_id', 'isi');
        $this->sent = true;
    }

    public function render(): View
    {
        return view('livewire.contact-form', [
            'layanan' => Layanan::orderBy('urutan')->orderBy('nama')->get(),
        ]);
    }
}
