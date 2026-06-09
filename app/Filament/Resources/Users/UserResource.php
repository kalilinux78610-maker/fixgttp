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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user->hasRole('Super Admin')) {
            return $query;
        }

        if ($user->hasRole('Admin')) {
            return $query->whereDoesntHave('roles', fn ($q) => $q->where('name', 'Super Admin'));
        }

        if ($user->hasRole('Principal')) {
            return $query->whereDoesntHave('roles', fn ($q) => $q->whereIn('name', ['Super Admin', 'Admin', 'National Coordinator']));
        }

        if ($user->hasRole('National Coordinator')) {
            return $query->whereDoesntHave('roles', fn ($q) => $q->whereIn('name', ['Super Admin', 'Admin']));
        }

        if ($user->hasRole('Faculty')) {
            return $query->whereDoesntHave('roles', fn ($q) => $q->whereIn('name', ['Super Admin', 'Admin', 'Principal', 'Faculty']));
        }

        return $query;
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
