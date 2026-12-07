<?php

namespace App\Filament\Resources\NewsArticles\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class NewsArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('major_id')
                    ->label('Konsentrasi Keahlian')
                    ->relationship('major', 'name')
                    ->nullable(),
                TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'berita' => 'Berita',
                        'prestasi' => 'Prestasi',
                        'pengumuman' => 'Pengumuman',
                    ])
                    ->required()
                    ->default('berita'),
                TagsInput::make('tags')
                    ->label('Tag')
                    ->columnSpanFull(),
                Textarea::make('summary')
                    ->label('Ringkasan')
                    ->rows(3)
                    ->columnSpanFull(),
                RichEditor::make('content')
                    ->label('Isi Artikel')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('image_path')
                    ->label('Gambar Utama')
                    ->disk('public')
                    ->directory('uploads/news')
                    ->image()
                    ->dehydrated(fn ($state): bool => filled($state)),
                TextInput::make('image_alt')
                    ->label('Teks Alternatif Gambar (Alt)')
                    ->maxLength(255),
                TextInput::make('image_width')
                    ->label('Lebar Gambar (px)')
                    ->numeric(),
                TextInput::make('image_height')
                    ->label('Tinggi Gambar (px)')
                    ->numeric(),
                Toggle::make('is_poster')
                    ->label('Poster Rasio 4:5')
                    ->default(false),
                Toggle::make('is_featured')
                    ->label('Berita Utama')
                    ->default(false),
                Toggle::make('is_published')
                    ->label('Terbitkan')
                    ->default(true),
                TextInput::make('author_name')
                    ->label('Penulis')
                    ->required()
                    ->default('Admin Sekolah'),
                DateTimePicker::make('published_at')
                    ->label('Tanggal Terbit')
                    ->default(now()),
            ]);
    }
}
