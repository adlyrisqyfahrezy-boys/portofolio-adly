<?php

namespace App\Filament\Resources\Majors\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MajorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Program')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('short_name')
                    ->label('Singkatan')
                    ->required()
                    ->maxLength(16),
                TextInput::make('study_duration')
                    ->label('Masa Belajar')
                    ->required()
                    ->default('3 tahun')
                    ->maxLength(32),
                TextInput::make('tagline')
                    ->maxLength(255),
                Textarea::make('summary')
                    ->label('Ringkasan')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('Deskripsi Lengkap')
                    ->required()
                    ->rows(6)
                    ->columnSpanFull(),
                TagsInput::make('competencies')
                    ->label('Kompetensi yang Dipelajari')
                    ->columnSpanFull(),
                TagsInput::make('supporting_facilities')
                    ->label('Fasilitas Pendukung')
                    ->columnSpanFull(),
                TagsInput::make('career_prospects')
                    ->label('Peluang Karier')
                    ->columnSpanFull(),
                Textarea::make('learning_focus')
                    ->label('Fokus Pembelajaran')
                    ->rows(2)
                    ->columnSpanFull(),
                Textarea::make('graduate_output')
                    ->label('Output Lulusan')
                    ->rows(2)
                    ->columnSpanFull(),
                TextInput::make('class_count')
                    ->label('Jumlah Kelas')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('total_capacity')
                    ->label('Total Kapasitas')
                    ->required()
                    ->numeric()
                    ->default(0),
                Repeater::make('class_distribution')
                    ->label('Distribusi Kelas')
                    ->schema([
                        TextInput::make('grade')->label('Tingkat')->required(),
                        TextInput::make('classes')->label('Jumlah Kelas')->numeric()->required(),
                        TextInput::make('capacity')->label('Kapasitas')->numeric()->required(),
                    ])
                    ->columns(3)
                    ->defaultItems(0)
                    ->columnSpanFull(),
                Repeater::make('special_subjects')
                    ->label('Mata Pelajaran Kejuruan')
                    ->schema([
                        TextInput::make('code')->label('Kode')->required(),
                        TextInput::make('name')->label('Nama Mapel')->required(),
                        TextInput::make('hours')->label('Jam/SKS')->numeric()->required(),
                    ])
                    ->columns(3)
                    ->defaultItems(0)
                    ->columnSpanFull(),
                Repeater::make('general_subjects')
                    ->label('Mata Pelajaran Umum')
                    ->schema([
                        TextInput::make('code')->label('Kode')->required(),
                        TextInput::make('name')->label('Nama Mapel')->required(),
                        TextInput::make('hours')->label('Jam/SKS')->numeric()->required(),
                    ])
                    ->columns(3)
                    ->defaultItems(0)
                    ->columnSpanFull(),
                TextInput::make('portal_url')
                    ->label('URL Portal Jurusan')
                    ->url(),
                FileUpload::make('logo_path')
                    ->label('Logo Jurusan')
                    ->disk('public')
                    ->directory('uploads/majors/logos')
                    ->image()
                    ->dehydrated(fn ($state): bool => filled($state)),
                FileUpload::make('cover_image_path')
                    ->label('Foto Sampul')
                    ->disk('public')
                    ->directory('uploads/majors/covers')
                    ->image()
                    ->dehydrated(fn ($state): bool => filled($state)),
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
