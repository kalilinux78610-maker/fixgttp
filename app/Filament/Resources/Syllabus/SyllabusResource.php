<?php

namespace App\Filament\Resources\Syllabus;

use App\Filament\Resources\Syllabus\Pages\ListSyllabus; 
use App\Filament\Resources\Syllabus\Pages\CreateSyllabus;
use App\Filament\Resources\Syllabus\Pages\EditSyllabus;
use App\Filament\Resources\Syllabus\Schemas\SyllabusForm;
use App\Filament\Resources\Syllabus\Tables\SyllabusTable;
use App\Models\Syllabus;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SyllabusResource extends Resource
{
    protected static ?string $model = Syllabus::class;
    protected static ?string $slug = 'syllabus'; 
    protected static ?string $pluralModelLabel = 'Syllabus'; 
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|\UnitEnum|null $navigationGroup = 'Academics';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return SyllabusForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SyllabusTable::configure($table);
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
            'index' => ListSyllabus::route('/'),
            'create' => CreateSyllabus::route('/create'),
            'edit' => EditSyllabus::route('/{record}/edit'),
        ];
    }
}
