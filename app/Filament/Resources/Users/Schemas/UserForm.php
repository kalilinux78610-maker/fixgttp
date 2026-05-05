<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Filament\Forms\Components\DatePicker;
use App\Models\School;
use Filament\Schemas\Components\Utilities\Get;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('school_id')
                    ->label('School')
                    ->relationship('school', 'name')
                    ->searchable()
                    ->preload()
                    ->hidden(fn (Get $get) => Role::whereIn('id', (array) $get('roles'))->whereIn('name', ['Super Admin', 'Super Coordinator'])->exists())
                    ->required(fn (Get $get) => !Role::whereIn('id', (array) $get('roles'))->whereIn('name', ['Super Admin', 'Super Coordinator'])->exists()),

                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),

            TextInput::make('phone')
                    ->label('Phone')
                    ->tel()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->minLength(10)
                    ->maxLength(10)
                    ->regex('/^[0-9]{10}$/') 
                    ->helperText('Enter a 10-digit phone number'),

                // TextInput::make('password')
                //     ->password()
                //     ->required(fn ($context) => $context === 'create')
                //     ->dehydrated(fn ($state) => filled($state))
                //     ->dehydrateStateUsing(fn ($state) => Hash::make($state)),

               FileUpload::make('avatar')
                    ->image()
                    ->directory('user-avatars')
                    ->disk('public') 
                    ->visibility('public'),

                TextInput::make('passport_number')
                    ->label('Passport Number')
                    ->maxLength(30)
                    ->unique(ignoreRecord: true),

                DatePicker::make('passport_expiry')
                    ->label('Passport Expiry Date'),

           Select::make('roles')       
                ->label('Roles')
                ->relationship(
                    name: 'roles',
                    titleAttribute: 'name',
                    modifyQueryUsing: function ($query) {
                        if (! auth()->user()?->hasRole('Super Admin')) {
                            $query->where('name', '!=', 'Super Admin');
                        }
                        $query->where('name', '!=', 'Student');
                    },
                )
                ->preload()
                ->searchable()
                ->live()
                ->required(),
               Toggle::make('is_active')
                    ->default(true),
                Toggle::make('is_alumni')
                    ->label('Alumni Status')
                    ->default(false),
            ]);  
             
    }
}