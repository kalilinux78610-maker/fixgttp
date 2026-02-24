<?php

namespace App\Filament\Resources\TimetableItems;

use App\Filament\Resources\TimetableItems\Pages\CreateTimetableItem;
use App\Filament\Resources\TimetableItems\Pages\EditTimetableItem;
use App\Filament\Resources\TimetableItems\Pages\ListTimetableItems;
use App\Filament\Resources\TimetableItems\Schemas\TimetableItemForm;
use App\Filament\Resources\TimetableItems\Tables\TimetableItemsTable;
use App\Models\TimetableItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\TimetableItems\Widgets\TimetableStats;

class TimetableItemResource extends Resource
{
    protected static ?string $model = TimetableItem::class;
    protected static ?string $pluralModelLabel = 'Time Table'; 

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static string|\UnitEnum|null $navigationGroup = 'Academics';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return TimetableItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TimetableItemsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    public static function getWidgets(): array
    {
        return [
            TimetableStats::class,
        ];
    }
    public static function getPages(): array
    {
        return [
            'index' => ListTimetableItems::route('/'),
            'create' => CreateTimetableItem::route('/create'),
            'edit' => EditTimetableItem::route('/{record}/edit'),
        ];
    }
}
