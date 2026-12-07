<?php

namespace App\Filament\Resources\Facilities\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FacilityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('major_id')
                    ->label('Program Keahlian Terkait')
                    ->relationship('major', 'name')
                    ->nullable(),
                TextInput::make('name')
                    ->label('Nama Fasilitas')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('category')
                    ->label('Kategori')
                    ->required()
                    ->maxLength(80),
                TextInput::make('summary')
                    ->label('Ringkasan')
                    ->maxLength(255),
                Textarea::make('description')
                    ->label('Deskripsi Faktual')
                    ->rows(4)
                    ->columnSpanFull(),
                TextInput::make('function_note')
                    ->label('Fungsi Umum')
                    ->maxLength(255),
                FileUpload::make('image_path')
                    ->label('Foto Utama')
                    ->disk('public')
                    ->directory('uploads/facilities')
                    ->image()
                    ->required(fn ($record): bool => $record === null)
                    ->dehydrated(fn ($state): bool => filled($state)),
                TextInput::make('image_alt')
                    ->label('Teks Alternatif Foto (Alt)')
                    ->required()
                    ->maxLength(255),
                Repeater::make('gallery')
                    ->label('Galeri Foto Tambahan')
                    ->schema([
                        TextInput::make('path')
                            ->label('Path / URL Foto')
                            ->required(),
                        TextInput::make('alt')->label('Alt Text')->required(),
                        TextInput::make('caption')->label('Keterangan'),
                    ])
                    ->columns(3)
                    ->defaultItems(0)
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
