<?php

namespace App\Filament\Resources\JobListings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use App\Enums\JobType;

class JobListingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Lowongan')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => $record->department),
                
                TextColumn::make('job_type')
                    ->label('Tipe')
                    ->badge()
                    ->sortable(),
                
                TextColumn::make('location')
                    ->label('Lokasi')
                    ->searchable()
                    ->toggleable(),
                
                TextColumn::make('applications_count')
                    ->label('Lamaran')
                    ->counts('applications')
                    ->sortable()
                    ->badge()
                    ->color('info'),
                
                TextColumn::make('salary_min')
                    ->label('Gaji Min')
                    ->money('IDR')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('salary_max')
                    ->label('Gaji Max')
                    ->money('IDR')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                IconColumn::make('is_published')
                    ->label('Publish')
                    ->boolean()
                    ->sortable(),
                
                TextColumn::make('published_at')
                    ->label('Tgl Publikasi')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(),
                
                TextColumn::make('closes_at')
                    ->label('Tgl Tutup')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->placeholder('Tidak ada batas')
                    ->color(fn ($record) => $record?->closes_at?->isPast() ? 'danger' : 'success'),
                
                TextColumn::make('creator.name')
                    ->label('Dibuat Oleh')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('updated_at')
                    ->label('Diupdate')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('job_type')
                    ->label('Tipe Pekerjaan')
                    ->options(JobType::class)
                    ->multiple(),
                
                TernaryFilter::make('is_published')
                    ->label('Status Publikasi')
                    ->placeholder('Semua')
                    ->trueLabel('Published')
                    ->falseLabel('Draft'),
                
                TernaryFilter::make('is_open')
                    ->label('Status Lowongan')
                    ->placeholder('Semua')
                    ->trueLabel('Masih Buka')
                    ->falseLabel('Sudah Tutup')
                    ->queries(
                        true: fn ($query) => $query->where(function($q) {
                            $q->whereNull('closes_at')->orWhere('closes_at', '>', now());
                        }),
                        false: fn ($query) => $query->whereNotNull('closes_at')->where('closes_at', '<=', now()),
                    ),
                
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
