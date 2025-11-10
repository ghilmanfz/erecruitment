<?php

namespace App\Filament\Resources\Interviews\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class InterviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('application_id')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('scheduled_at')
                    ->required(),
                TextInput::make('duration')
                    ->required()
                    ->numeric()
                    ->default(60),
                TextInput::make('location'),
                TextInput::make('link'),
                Select::make('type')
                    ->options(['hr' => 'Hr', 'technical' => 'Technical', 'user' => 'User', 'final' => 'Final'])
                    ->default('hr')
                    ->required(),
                Select::make('status')
                    ->options([
            'scheduled' => 'Scheduled',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'no_show' => 'No show',
        ])
                    ->default('scheduled')
                    ->required(),
                Textarea::make('notes')
                    ->columnSpanFull(),
                TextInput::make('interviewer_ids'),
                DateTimePicker::make('reminder_sent_at'),
                DateTimePicker::make('invitation_sent_at'),
                TextInput::make('created_by')
                    ->required()
                    ->numeric(),
            ]);
    }
}
