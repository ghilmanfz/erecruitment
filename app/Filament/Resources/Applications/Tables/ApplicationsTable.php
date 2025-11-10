<?php

namespace App\Filament\Resources\Applications\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use App\Enums\ApplicationStatus;

class ApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Kandidat')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => $record->user->email),
                
                TextColumn::make('jobListing.title')
                    ->label('Lowongan')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => $record->jobListing->department)
                    ->url(fn ($record) => route('jobs.show', $record->jobListing->slug), shouldOpenInNewTab: true),
                
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                
                TextColumn::make('created_at')
                    ->label('Tanggal Lamar')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                
                TextColumn::make('status_changed_at')
                    ->label('Status Diubah')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(),
                
                TextColumn::make('statusChanger.name')
                    ->label('Diubah Oleh')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('interviews_count')
                    ->label('Interview')
                    ->counts('interviews')
                    ->badge()
                    ->color('info')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(ApplicationStatus::class)
                    ->multiple(),
                
                SelectFilter::make('job_listing_id')
                    ->label('Lowongan')
                    ->relationship('jobListing', 'title')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('download_cv')
                    ->label('Download CV')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn ($record) => $record->cvFile ? route('files.download', $record->cvFile->id) : null)
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => $record->cvFile !== null),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
