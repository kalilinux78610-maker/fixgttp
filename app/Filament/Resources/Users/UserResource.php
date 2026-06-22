<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\Users\Infolists\UserInfolist;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;
    public static function getNavigationGroup(): ?string
    {
        return 'Settings';
    }
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UserInfolist::configure($schema);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        /** @var \App\Models\User $user */
        $user = auth()->user();

        if ($user->hasRole('Super Admin')) {
            return $query->whereDoesntHave('roles', fn ($r) => $r->whereIn('name', ['Student', 'Faculty']));
        }

        if ($user->hasRole('Admin')) {
            return $query->whereHas('roles', fn ($r) => $r->whereIn('name', ['Admin', 'National Coordinator', 'Principal']));
        }

        if ($user->hasRole('National Coordinator')) {
            $schoolIds = $user->coordinatedSchools()->pluck('schools.id')->toArray();
            $principalIds = User::whereHas('roles', fn ($r) => $r->where('name', 'Principal'))
                               ->whereIn('school_id', $schoolIds)
                               ->pluck('id')
                               ->toArray();
            $visibleIds = array_unique(array_merge([$user->id], $principalIds));
            return $query->whereIn('users.id', $visibleIds);
        }

        if ($user->hasRole('Principal')) {
            $ncId = $user->school?->national_coordinator_id;
            $visibleIds = [$user->id];
            if ($ncId) {
                $visibleIds[] = $ncId;
            }
            return $query->whereIn('users.id', $visibleIds);
        }
        return $query->where('users.id', $user->id);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
