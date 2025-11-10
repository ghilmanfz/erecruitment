<?php

namespace App\Filament\Resources\Applications\Pages;

use App\Filament\Resources\Applications\ApplicationResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditApplication extends EditRecord
{
    protected static string $resource = ApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
    
    /**
     * Mutate form data before saving
     * Auto-update status_changed_at & status_changed_by jika status berubah
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Check if status changed
        if (isset($data['status']) && $this->record->status !== $data['status']) {
            $data['status_changed_at'] = now();
            $data['status_changed_by'] = Auth::id();
        }
        
        return $data;
    }
}
