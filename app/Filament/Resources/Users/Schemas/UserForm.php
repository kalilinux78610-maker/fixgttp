<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Filament\Forms\Components\DatePicker;
use App\Filament\Support\FileUploadLimits;
use App\Models\School;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Role & Institute Assignment')
                    ->description('Assign user roles and their corresponding administrative scope.')
                    ->collapsible()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('roles')       
                            ->label('Roles')
                            ->prefixIcon('heroicon-m-shield-check')
                            ->relationship(
                                name: 'roles',
                                titleAttribute: 'name',
                                modifyQueryUsing: function ($query, ?\Illuminate\Database\Eloquent\Model $record) {
                                    /** @var \App\Models\User|null $user */
                                    $user = \Illuminate\Support\Facades\Auth::user();
                                    if (! $user?->hasRole('Super Admin')) {
                                        $query->where('name', '!=', 'Super Admin');
                                    }

                                    $query->whereNotIn('name', ['Student', 'Faculty']);

                                    $query->orderBy('name', 'asc');
                                },
                            )
                            ->preload()
                            ->searchable()
                            ->live()
                            ->required()
                            ->validationMessages([
                                'required' => 'This field is required.',
                            ]),

                        Select::make('institute')
                            ->prefixIcon('heroicon-m-building-library')
                            ->options(function (Get $get) {
                                $isCoordinator = Role::whereIn('id', (array) $get('roles'))
                                    ->where('name', 'National Coordinator')
                                    ->exists();

                                if ($isCoordinator) {
                                    return [
                                        'school' => 'School',
                                        'college' => 'College',
                                        'both' => 'School & College',
                                    ];
                                }

                                return [
                                    'school' => 'School',
                                    'college' => 'College',
                                ];
                            })
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->hidden(fn (Get $get) =>
                                Role::whereIn('id', (array) $get('roles'))
                                    ->whereIn('name', ['Super Admin','Admin'])
                                    ->exists()
                            )
                            ->live()
                            ->afterStateUpdated(function (Set $set) {
                                $set('school_id', null);
                                $set('coordinated_schools', []);
                                $set('coordinated_colleges', []);
                            }),

                        Select::make('school_id')
                            ->prefixIcon('heroicon-m-building-office')
                            ->label(fn (Get $get) => $get('institute') === 'college'
                                ? 'College'
                                : 'School')
                            ->relationship(
                                name: 'school',
                                titleAttribute: 'name',
                                modifyQueryUsing: function ($query, Get $get, ?\Illuminate\Database\Eloquent\Model $record) {
                                    $query->whereNotNull('name');
                                    
                                    if ($get('institute') && $get('institute') !== 'both') {
                                        $query->where(function ($q) use ($get, $record) {
                                            $q->where('institute', $get('institute'));
                                            if ($record && $record->school_id) {
                                                $q->orWhere('id', $record->school_id);
                                            }
                                        });
                                    }
                                }
                            )
                            ->searchable()
                            ->preload()
                            ->live()
                            ->hidden(fn (Get $get) =>
                                Role::whereIn('id', (array) $get('roles'))
                                    ->whereIn('name', ['Super Admin', 'National Coordinator','Admin'])
                                    ->exists()
                            )
                            ->required(fn (Get $get) =>
                                ! Role::whereIn('id', (array) $get('roles'))
                                    ->whereIn('name', ['Super Admin', 'National Coordinator','Admin'])
                                    ->exists()
                            )
                            ->extraInputAttributes(['required' => false]),

                        Select::make('coordinated_schools')
                            ->label('Assigned Schools (For National Coordinator)')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->options(fn () => School::where('institute', 'school')->pluck('name', 'id')->toArray())
                            ->visible(fn (Get $get) => 
                                Role::whereIn('id', (array) $get('roles'))->where('name', 'National Coordinator')->exists()
                                && in_array($get('institute'), ['school', 'both'])
                            )
                            ->afterStateHydrated(function (Select $component, ?\Illuminate\Database\Eloquent\Model $record) {
                                if (!$record) return;
                                $component->state($record->coordinatedSchools()->where('institute', 'school')->pluck('schools.id')->toArray());
                            })
                            ->dehydrated(false),

                        Select::make('coordinated_colleges')
                            ->label('Assigned Colleges (For National Coordinator)')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->options(fn () => School::where('institute', 'college')->pluck('name', 'id')->toArray())
                            ->visible(fn (Get $get) => 
                                Role::whereIn('id', (array) $get('roles'))->where('name', 'National Coordinator')->exists()
                                && in_array($get('institute'), ['college', 'both'])
                            )
                            ->afterStateHydrated(function (Select $component, ?\Illuminate\Database\Eloquent\Model $record) {
                                if (!$record) return;
                                $component->state($record->coordinatedSchools()->where('institute', 'college')->pluck('schools.id')->toArray());
                            })
                            ->dehydrated(false),
                    ]),

                Section::make('Personal Details')
                    ->description('Provide the user core identity and contact information.')
                    ->collapsible()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->prefixIcon('heroicon-m-user')
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->maxLength(255),

                        TextInput::make('email')
                            ->prefixIcon('heroicon-m-envelope')
                            ->email()
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->unique(ignoreRecord: true),

                        TextInput::make('phone')
                            ->label('Phone')
                            ->prefixIcon('heroicon-m-phone')
                            ->tel()
                            ->required()
                            ->extraInputAttributes(['required' => false])
                            ->unique(ignoreRecord: true)
                            ->minLength(10)
                            ->maxLength(10)
                            ->regex('/^[0-9]{10}$/') 
                            ->helperText('Enter a 10-digit phone number'),

                        TextInput::make('passport_number')
                            ->label('Passport Number')
                            ->prefixIcon('heroicon-m-identification')
                            ->maxLength(30)
                            ->unique(ignoreRecord: true),

                        DatePicker::make('passport_expiry')
                            ->prefixIcon('heroicon-m-calendar')
                            ->label('Passport Expiry Date'),
                    ]),

                Section::make('Media & Status')
                    ->description('Upload profile avatar and toggle account access.')
                    ->collapsible()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        FileUpload::make('avatar')
                            ->label('Avatar')
                            ->image()
                            ->directory('user-avatars')
                            ->disk('public')
                            ->visibility('public')
                            ->maxSize(FileUploadLimits::IMAGE_KB)
                            ->helperText('Maximum file size: 2 MB')
                            ->validationMessages(FileUploadLimits::imageMessages()),

                        Toggle::make('is_active')->onColor('success')->offColor('danger')
                            ->default(true),
                    ]),
            ]);  
             
    }
}
