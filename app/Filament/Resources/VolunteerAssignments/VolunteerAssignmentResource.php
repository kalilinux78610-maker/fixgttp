<?php

namespace App\Filament\Resources\VolunteerAssignments;

use App\Filament\Resources\VolunteerAssignments\Pages\CreateVolunteerAssignment;
use App\Filament\Resources\VolunteerAssignments\Pages\EditVolunteerAssignment;
use App\Filament\Resources\VolunteerAssignments\Pages\ListVolunteerAssignments;
use App\Filament\Resources\VolunteerAssignments\Schemas\VolunteerAssignmentForm;
use App\Filament\Resources\VolunteerAssignments\Tables\VolunteerAssignmentsTable;
use App\Models\VolunteerAssignment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VolunteerAssignmentResource extends Resource
{
    protected static ?string $model = VolunteerAssignment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|\UnitEnum|null $navigationGroup = 'School Management';

    public static function form(Schema $schema): Schema
    {
        return VolunteerAssignmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VolunteerAssignmentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVolunteerAssignments::route('/'),
            'create' => CreateVolunteerAssignment::route('/create'),
            'edit' => EditVolunteerAssignment::route('/{record}/edit'),
        ];
    }
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
