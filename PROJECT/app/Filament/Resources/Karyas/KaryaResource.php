<?php

namespace App\Filament\Resources\Karyas;

use App\Filament\Resources\Karyas\Pages\CreateKarya;
use App\Filament\Resources\Karyas\Pages\EditKarya;
use App\Filament\Resources\Karyas\Pages\ListKaryas;
use App\Models\Karya;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class KaryaResource extends Resource
{
    protected static ?string $model = Karya::class;

    protected static ?string $slug = 'karya';

    protected static ?string $modelLabel = 'Karya';

    protected static ?string $pluralModelLabel = 'Karya';

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('layanan_id')->relationship('layanan', 'nama')->searchable()->required(),
            TextInput::make('judul')->required()->maxLength(255),
            TextInput::make('slug')->required()->unique(ignoreRecord: true),
            TextInput::make('peran')->required(),
            TextInput::make('tahun')->numeric()->required(),
            Textarea::make('deskripsi')->label('Deskripsi proyek')->rows(6)->columnSpanFull(),
            FileUpload::make('galeri')
                ->label('Galeri gambar')
                ->disk('public')
                ->directory('karya/gambar')
                ->visibility('public')
                ->image()
                ->multiple()
                ->minFiles(1)
                ->maxFiles(5)
                ->required(fn (Get $get): bool => blank($get('gambar_url')))
                ->reorderable()
                ->helperText('Unggah 1 sampai 5 gambar. Gambar pertama menjadi sampul.')
                ->maxSize(10240),
            TextInput::make('gambar_url')
                ->label('URL gambar lama')
                ->url(),
            FileUpload::make('video')
                ->label('Unggah video')
                ->disk('public')
                ->directory('karya/video')
                ->visibility('public')
                ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/quicktime'])
                ->maxSize(102400)
                ->helperText('MP4, WebM, atau MOV. Maksimal 100 MB.'),
            TextInput::make('video_url')
                ->label('Atau URL video')
                ->url()
                ->helperText('Contoh URL YouTube. Berkas unggahan dipakai jika keduanya diisi.'),
            TextInput::make('tautan')->url(),
        ]);
    }

    public static function prepareMediaLinks(array $data): array
    {
        $data['galeri'] = $data['galeri'] ?? [];
        $data['gambar_url'] = null;
        if ($data['galeri'] === [] && filled($data['gambar'] ?? null)) {
            if (Str::startsWith($data['gambar'], ['https://', 'http://'])) {
                $data['gambar_url'] = $data['gambar'];
            } else {
                $data['galeri'] = [$data['gambar']];
            }
        }
        $data['video_url'] = null;
        if (is_string($data['video'] ?? null) && Str::startsWith($data['video'], ['https://', 'http://'])) {
            $data['video_url'] = $data['video'];
            $data['video'] = null;
        }

        return $data;
    }

    public static function mergeMediaLinks(array $data): array
    {
        $data['galeri'] = array_values($data['galeri'] ?? []);
        $data['gambar'] = $data['galeri'][0] ?? $data['gambar_url'] ?? null;
        $data['video'] = filled($data['video'] ?? null) ? $data['video'] : ($data['video_url'] ?? null);

        unset($data['gambar_url'], $data['video_url']);

        return $data;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('judul')->searchable(),
            TextColumn::make('layanan.nama')->label('Layanan'),
            TextColumn::make('tahun')->sortable(),
        ])->recordActions([
            EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKaryas::route('/'),
            'create' => CreateKarya::route('/create'),
            'edit' => EditKarya::route('/{record}/edit'),
        ];
    }
}
