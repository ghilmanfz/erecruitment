<?php

namespace App\Filament\Resources\JobListings\Schemas;

use App\Enums\JobType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;

class JobListingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Lowongan')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Lowongan')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state))),
                        
                        TextInput::make('slug')
                            ->label('Slug (URL)')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Auto-generated dari judul, bisa diedit manual'),
                        
                        Grid::make(2)
                            ->schema([
                                Select::make('job_type')
                                    ->label('Tipe Pekerjaan')
                                    ->options(JobType::class)
                                    ->default('full-time')
                                    ->required()
                                    ->native(false),
                                
                                TextInput::make('department')
                                    ->label('Departemen')
                                    ->maxLength(100),
                            ]),
                        
                        TextInput::make('location')
                            ->label('Lokasi')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Jakarta (Hybrid), Bandung (Remote), dll'),
                        
                        MarkdownEditor::make('description')
                            ->label('Deskripsi Pekerjaan')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'heading',
                                'bulletList',
                                'orderedList',
                                'link',
                                'codeBlock',
                            ])
                            ->helperText('Gunakan Markdown untuk formatting'),
                    ]),
                
                Section::make('Gaji & Benefit')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('salary_min')
                                    ->label('Gaji Minimum')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->placeholder('10000000'),
                                
                                TextInput::make('salary_max')
                                    ->label('Gaji Maximum')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->placeholder('18000000'),
                            ]),
                    ]),
                
                Section::make('Pertanyaan Screening')
                    ->description('Tambahkan pertanyaan screening untuk kandidat (opsional)')
                    ->schema([
                        Repeater::make('screening_questions')
                            ->label('')
                            ->simple(
                                TextInput::make('question')
                                    ->label('Pertanyaan')
                                    ->placeholder('Contoh: Ceritakan pengalaman Anda dengan Laravel...')
                                    ->required()
                            )
                            ->defaultItems(0)
                            ->maxItems(5)
                            ->addActionLabel('Tambah Pertanyaan')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
                
                Section::make('Pengaturan Publikasi')
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Publikasikan Lowongan')
                            ->default(false)
                            ->live()
                            ->helperText('Jika aktif, lowongan akan tampil di halaman publik'),
                        
                        Grid::make(2)
                            ->schema([
                                DateTimePicker::make('published_at')
                                    ->label('Tanggal Publikasi')
                                    ->default(now())
                                    ->required(fn ($get) => $get('is_published')),
                                
                                DateTimePicker::make('closes_at')
                                    ->label('Tanggal Tutup')
                                    ->helperText('Kosongkan jika tidak ada batas waktu')
                                    ->after('published_at'),
                            ]),
                    ]),
            ]);
    }
}
