<?php

namespace App\Filament\Resources\JobListings\Pages;

use App\Filament\Resources\JobListings\JobListingResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateJobListing extends CreateRecord
{
    protected static string $resource = JobListingResource::class;
    
    /**
     * Mutate form data before creating record
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Auto-set created_by to current admin user
        $data['created_by'] = Auth::id();
        
        // Convert Repeater screening_questions to array format
        if (isset($data['screening_questions']) && is_array($data['screening_questions'])) {
            $data['screening_questions'] = array_values(array_filter($data['screening_questions']));
        }
        
        return $data;
    }
}
