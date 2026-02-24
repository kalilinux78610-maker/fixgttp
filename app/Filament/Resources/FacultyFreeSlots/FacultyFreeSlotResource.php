<?php

namespace App\Filament\Resources\FacultyFreeSlots;

use App\Filament\Resources\FacultyFreeSlots\Pages\CreateFacultyFreeSlot;
use App\Filament\Resources\FacultyFreeSlots\Pages\EditFacultyFreeSlot;
use App\Filament\Resources\FacultyFreeSlots\Pages\ListFacultyFreeSlots;
use App\Filament\Resources\FacultyFreeSlots\Schemas\FacultyFreeSlotForm;
use App\Filament\Resources\FacultyFreeSlots\Tables\FacultyFreeSlotsTable;
use App\Models\FacultyFreeSlot;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FacultyFreeSlotResource extends Resource
{
    protected static ?string $model = FacultyFreeSlot::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;

    protected static string|\UnitEnum|null $navigationGroup = 'School Management';

    public static function form(Schema $schema): Schema
    {
        return FacultyFreeSlotForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FacultyFreeSlotsTable::configure($table);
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
            'index' => ListFacultyFreeSlots::route('/'),
            'create' => CreateFacultyFreeSlot::route('/create'),
            'edit' => EditFacultyFreeSlot::route('/{record}/edit'),
        ];
    }
     public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
