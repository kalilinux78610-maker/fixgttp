<?php

namespace App\Filament\Resources\Notices;

use App\Filament\Resources\Notices\Pages\CreateNotice;
use App\Filament\Resources\Notices\Pages\EditNotice;
use App\Filament\Resources\Notices\Pages\ListNotices;
use App\Filament\Resources\Notices\Schemas\NoticeForm;
use App\Filament\Resources\Notices\Tables\NoticesTable;
use App\Models\Notice;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use App\Filament\Resources\Notices\Infolists\NoticeInfolist;

class NoticeResource extends Resource
{
    protected static ?string $model = Notice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static string|\UnitEnum|null $navigationGroup = 'Communications';

    protected static ?string $recordTitleAttribute = 'title';

    /**
     * Map each Spatie role name → the target_audience value stored in notices.
     */
    protected static array $roleToAudience = [
        'Faculty'     => 'faculty',
        'Student'     => 'students',
        'National Coordinator' => 'coordinators',
    ];

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        /** @var \App\Models\User $user */
        $user  = Auth::user();

        if ($user->hasAnyRole(['Super Admin', 'Principal'])) {
            return $query;
        }


        foreach (static::$roleToAudience as $role => $audience) {
            if ($user->hasRole($role)) {
                return $query->where(function (Builder $q) use ($audience) {
                    $q->where('target_audience', 'all')
                      ->orWhere('target_audience', $audience);
                });
            }
        }

        return $query->where('target_audience', 'all');
    }

    public static function form(Schema $schema): Schema
    {
        return NoticeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NoticesTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return NoticeInfolist::configure($schema);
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
            'index' => ListNotices::route('/'),
            'create' => CreateNotice::route('/create'),
            'edit' => EditNotice::route('/{record}/edit'),
        ];
    }
}
