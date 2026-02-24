<?php

namespace App\Filament\Resources\VolunteerAssignments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VolunteerAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('teacher_id')
                    ->relationship('teacher', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                
                Select::make('free_slot_id')
                    ->relationship('freeSlot', 'id')
                    ->helperText('Associates with a faculty free slot')
                    ->searchable()
                    ->preload(),
                
                Select::make('assigned_to_school_id')
                    ->label('Assigned To School')
                    ->relationship('assignedToSchool', 'name')
                    ->searchable()
                    ->preload(),
                
                Select::make('assigned_to_class_id')
                    ->label('Assigned To Class')
                    ->relationship('assignedToClass', 'name')
                    ->searchable()
                    ->preload(),
                
                DatePicker::make('assignment_date')
                    ->required(),
                
                TextInput::make('purpose')
                    ->maxLength(255),
                
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending')
                    ->required(),
                
                Select::make('assigned_by')
                    ->relationship('assignedBy', 'name')
                    ->default(auth()->id())
                    ->required()
                    ->searchable()
                    ->preload(),
            ]);
    }
}
