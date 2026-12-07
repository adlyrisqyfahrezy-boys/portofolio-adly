<?php

namespace App\Filament\Resources\GalleryItems\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GalleryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255),
                Select::make('type')
                    ->label('Tipe')
                    ->options([
                        'photo' => 'Foto',
                        'video' => 'Video',
                    ])
                    ->required()
                    ->default('photo'),
                TextInput::make('category')
                    ->label('Kategori')
                    ->maxLength(80),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->columnSpanFull(),
                FileUpload::make('image_path')
                    ->label('File Foto / Thumbnail')
                    ->disk('public')
                    ->directory('uploads/gallery')
                    ->image()
                    ->dehydrated(fn ($state): bool => filled($state)),
                TextInput::make('image_alt')
                    ->label('Teks Alternatif Gambar (Alt)')
                    ->maxLength(255),
                Select::make('video_platform')
                    ->label('Platform Video')
                    ->options([
                        'youtube' => 'YouTube',
                        'instagram' => 'Instagram',
                    ])
                    ->nullable(),
                TextInput::make('video_url')
                    ->label('URL Video Asli')
                    ->url(),
                TextInput::make('embed_url')
                    ->label('URL Embed')
                    ->url(),
                Toggle::make('is_published')
                    ->label('Terbitkan')
                    ->default(true),
                DateTimePicker::make('published_at')
                    ->label('Tanggal Terbit')
                    ->default(now()),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
