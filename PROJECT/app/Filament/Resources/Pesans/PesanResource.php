<?php

namespace App\Filament\Resources\Pesans;

use App\Filament\Resources\Pesans\Pages\CreatePesan;
use App\Filament\Resources\Pesans\Pages\EditPesan;
use App\Filament\Resources\Pesans\Pages\ListPesans;
use App\Models\Pesan;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PesanResource extends Resource
{
    protected static ?string $model = Pesan::class;

    protected static ?string $slug = 'pesan';

    protected static ?string $modelLabel = 'Pesan';

    protected static ?string $pluralModelLabel = 'Pesan';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('layanan_id')->relationship('layanan', 'nama')->searchable()->required(),
            TextInput::make('nama')->required(),
            TextInput::make('kontak')->required(),
            Textarea::make('isi')->required()->columnSpanFull(),
            DateTimePicker::make('tanggal')->default(now())->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('nama')->searchable(),
            TextColumn::make('kontak'),
            TextColumn::make('layanan.nama')->label('Layanan'),
            TextColumn::make('tanggal')->dateTime()->sortable(),
        ])->recordActions([
            EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPesans::route('/'),
            'create' => CreatePesan::route('/create'),
            'edit' => EditPesan::route('/{record}/edit'),
        ];
    }
}
