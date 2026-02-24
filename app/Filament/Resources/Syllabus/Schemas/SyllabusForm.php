<?php

namespace App\Filament\Resources\Syllabus\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use App\Models\User;

class SyllabusForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        return $schema
            ->components([
                Select::make('school_id')
                    ->required()
                    ->label('School')
                    ->options(fn () => $isSuperAdmin
                        ? School::pluck('name', 'id')
                        : School::where('id', $user->school_id)->pluck('name', 'id'))
                    ->searchable()
                    ->preload()
                    ->helperText('Leave empty for global template defined by superadmin'),

                TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                TextInput::make('academic_year')
                    ->required()
                    ->placeholder('e.g. 2024-25')
                    ->maxLength(20),

                Textarea::make('description')
                    ->columnSpanFull(),

                Repeater::make('content')
                    ->schema([
                        TextInput::make('unit_name')->required(),
                        Textarea::make('topics'),
                        TextInput::make('weightage'),
                    ])
                    ->columnSpanFull(),

       

                Select::make('created_by')
                    ->label('Created By')
                    ->options(function () use ($user, $isSuperAdmin) {
                        $query = $isSuperAdmin
                            ? User::query()
                            : User::where('school_id', $user->school_id);

                        return $query->get()->pluck(
                            fn($u) => $u->name . ' (' . $u->getRoleNames()->first() . ')',
                            'id'
                        );
                    })
                    ->default($user->id)
                    ->disabled()
                    ->dehydrated()
                    ->required(),
            ]);
    }
}