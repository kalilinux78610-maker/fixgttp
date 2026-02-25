<?php

namespace App\Filament\Resources\Notices\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\School;

class NoticeForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        return $schema
            ->components([
                Select::make('school_id')
                    ->label('School')
                    ->options(fn () => $isSuperAdmin
                        ? School::pluck('name', 'id') 
                        : School::where('id', $user->school_id)->pluck('name', 'id')) 
                    ->searchable()
                    ->required()
                    ->preload()
                    ->helperText('Leave empty for global/trust-wide broadcast'),

                TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                Textarea::make('body')
                    ->required()
                    ->columnSpanFull(),

                Select::make('type')
                    ->options([
                        'news' => 'News',
                        'event' => 'Event',
                        'announcement' => 'Announcement',
                        'alert' => 'Alert',
                    ])
                    ->default('announcement')
                    ->required(),

                Select::make('target_audience')
                    ->options([
                        'all' => 'All',
                        'faculty' => 'Faculty',
                        'students' => 'Students',
                        'parents' => 'Parents',
                        'coordinators' => 'Coordinators',
                    ])
                    ->default('all')
                    ->required(),

                TextInput::make('target_class')
                    ->maxLength(255)
                    ->placeholder('e.g. Class 10A'),

                Toggle::make('send_push')
                    ->label('Send Push Notification')
                    ->default(false),

                DateTimePicker::make('publish_at')
                    ->label('Schedule Publish')
                    ->helperText('Leave empty for immediate publication'),

                DateTimePicker::make('expires_at')
                    ->label('Expiry Date'),

                Select::make('created_by')
                    ->relationship('createdBy', 'name')
                    ->default($user->id)
                    ->disabled()
                    ->dehydrated()
                    ->required(),
            ]);
    }
}