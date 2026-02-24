<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use App\Models\User;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        return $schema
            ->components([
                Select::make('school_id')
                    ->label('School')
                    ->required()
                    ->options(function () use ($user, $isSuperAdmin) {
                        return $isSuperAdmin
                            ? School::pluck('name', 'id')
                            : School::where('id', $user->school_id)->pluck('name', 'id');
                    })
                    ->searchable()
                    ->helperText('Leave empty for trust-wide projects'),

                TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->columnSpanFull(),

                Textarea::make('guidelines')
                    ->columnSpanFull(),

                Repeater::make('milestones')
                    ->schema([
                        TextInput::make('name')->required(),
                        Textarea::make('description'),
                        DatePicker::make('due_date'),
                    ])
                    ->columnSpanFull(),

              DatePicker::make('start_date')
                    ->label('Start Date')
                    ->required(),

                DatePicker::make('deadline')
                    ->label('Deadline')
                    ->required()
                    ->rules([
                        'after_or_equal:start_date', 
                    ]),

                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'active' => 'Active',
                        'completed' => 'Completed',
                        'archived' => 'Archived',
                    ])
                    ->default('draft')
                    ->required(),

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