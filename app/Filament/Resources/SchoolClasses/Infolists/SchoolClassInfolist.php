<?php

namespace App\Filament\Resources\SchoolClasses\Infolists;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SchoolClassInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Class Details')->schema([
                    Grid::make(2)->schema([
                        TextEntry::make('institute')
                            ->label('Institute Type')
                            ->formatStateUsing(fn(string $state) => ucfirst($state))
                            ->badge(),
                        TextEntry::make('school.name')
                            ->label('Institute Name'),
                            
                        // For Schools
                        TextEntry::make('name')
                            ->label('Class Name')
                            ->visible(fn ($record) => $record->institute === 'school'),
                        TextEntry::make('section')
                            ->label('Section')
                            ->visible(fn ($record) => $record->institute === 'school'),
                            
                        // For Colleges
                        TextEntry::make('program')
                            ->label('Program')
                            ->visible(fn ($record) => $record->institute === 'college'),
                        TextEntry::make('department')
                            ->label('Department')
                            ->visible(fn ($record) => $record->institute === 'college'),
                        TextEntry::make('semester')
                            ->label('Semester')
                            ->visible(fn ($record) => $record->institute === 'college'),

                        // Universal
                        TextEntry::make('academic_year')
                            ->label('Academic Year'),
                    ]),
                ]),
            ]);
    }
}
