<?php

namespace Tests\Feature;

use App\Filament\Resources\Artikels\ArtikelResource;
use App\Filament\Resources\Faqs\FaqResource;
use App\Filament\Resources\Karyas\KaryaResource;
use App\Filament\Resources\Layanans\LayananResource;
use App\Filament\Resources\Pesans\PesanResource;
use App\Filament\Resources\Testimonis\TestimoniResource;
use App\Models\Artikel;
use App\Models\Faq;
use App\Models\Karya;
use App\Models\Layanan;
use App\Models\Pesan;
use App\Models\Testimoni;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PortfolioResourcesTest extends TestCase
{
    #[DataProvider('resources')]
    public function test_resource_maps_to_model_and_crud_pages(string $resource, string $model): void
    {
        $this->assertSame($model, $resource::getModel());
        $this->assertSame(['index', 'create', 'edit'], array_keys($resource::getPages()));
    }

    public static function resources(): array
    {
        return [
            'layanan' => [LayananResource::class, Layanan::class],
            'karya' => [KaryaResource::class, Karya::class],
            'testimoni' => [TestimoniResource::class, Testimoni::class],
            'faq' => [FaqResource::class, Faq::class],
            'pesan' => [PesanResource::class, Pesan::class],
            'artikel' => [ArtikelResource::class, Artikel::class],
        ];
    }
}
