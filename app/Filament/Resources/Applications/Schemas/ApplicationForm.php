<?php

namespace App\Filament\Resources\Applications\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use App\Enums\ApplicationStatus;
use App\Models\JobListing;
use App\Models\User;

class ApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Informasi Kandidat')
                    ->schema([
                        Select::make('user_id')
                            ->label('Kandidat')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabled(fn ($context) => $context === 'edit'),
                        
                        Select::make('job_listing_id')
                            ->label('Lowongan')
                            ->relationship('jobListing', 'title')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabled(fn ($context) => $context === 'edit'),
                        
                        Textarea::make('cover_letter')
                            ->label('Cover Letter')
                            ->rows(5)
                            ->columnSpanFull()
                            ->disabled(fn ($context) => $context === 'edit'),
                    ])
                    ->columnSpan(2),
                
                Section::make('Status')
                    ->schema([
                        Select::make('status')
                            ->options(ApplicationStatus::class)
                            ->native(false)
                            ->required()
                            ->live()
                            ->helperText('Status akan auto-update timestamp'),
                        
                        Placeholder::make('status_changed_at')
                            ->label('Status Diubah')
                            ->content(fn ($record) => $record?->status_changed_at?->format('d M Y H:i') ?? '-'),
                        
                        Placeholder::make('status_changed_by_name')
                            ->label('Diubah Oleh')
                            ->content(fn ($record) => $record?->statusChanger?->name ?? '-'),
                        
                        Placeholder::make('created_at')
                            ->label('Tanggal Lamar')
                            ->content(fn ($record) => $record?->created_at?->format('d M Y H:i') ?? '-'),
                    ])
                    ->columnSpan(1),
                
                Section::make('Jawaban Screening')
                    ->schema([
                        Placeholder::make('screening_answers_display')
                            ->label('')
                            ->content(function ($record) {
                                if (!$record || !$record->screening_answers) {
                                    return 'Tidak ada jawaban screening';
                                }
                                
                                $html = '<div class="space-y-4">';
                                foreach ($record->screening_answers as $answer) {
                                    $question = $answer['question'] ?? 'N/A';
                                    $ans = $answer['answer'] ?? '-';
                                    $html .= "<div class='border-l-4 border-blue-500 pl-4'>";
                                    $html .= "<p class='font-semibold text-sm text-gray-700'>{$question}</p>";
                                    $html .= "<p class='mt-1 text-sm text-gray-600'>{$ans}</p>";
                                    $html .= "</div>";
                                }
                                $html .= '</div>';
                                
                                return new \Illuminate\Support\HtmlString($html);
                            })
                            ->columnSpanFull(),
                    ])
                    ->columnSpan(2)
                    ->collapsible(),
                
                Section::make('CV & Dokumen')
                    ->schema([
                        Placeholder::make('cv_info')
                            ->label('File CV')
                            ->content(function ($record) {
                                if (!$record || !$record->cvFile) {
                                    return 'Tidak ada CV';
                                }
                                
                                $file = $record->cvFile;
                                $sizeKB = round($file->size / 1024, 2);
                                return "{$file->original_name} ({$sizeKB} KB)";
                            }),
                    ])
                    ->columnSpan(1),
            ]);
    }
}
