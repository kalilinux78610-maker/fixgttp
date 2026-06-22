<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AuditLogResource\Pages;
use App\Models\AuditLog;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms\Components\Placeholder;
use Illuminate\Support\HtmlString;
use App\Filament\Resources\Infolists\AuditLogInfolist;

class AuditLogResource extends Resource
{
    protected static ?string $model = AuditLog::class;

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-clipboard-document-list';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Settings';
    }

    public static function getNavigationLabel(): string
    {
        return 'Audit Logs';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_name')
                    ->label('User Name'),
                TextInput::make('ip_address')
                    ->label('IP Address'),
                TextInput::make('event')
                    ->label('Action'),
                TextInput::make('model_type')
                    ->label('Model'),
               TextInput::make('created_at')
                    ->label('Time')
                    ->formatStateUsing(
                        fn ($state) => $state
                            ? \Carbon\Carbon::parse($state)
                                ->timezone(config('app.timezone'))
                                ->format('d M Y, h:i A')
                            : null
                    ),
                Textarea::make('old_values')
                    ->label('Old Values')
                    ->formatStateUsing(fn ($state) => json_encode($state, JSON_PRETTY_PRINT))
                    ->rows(fn ($state) => max(5, substr_count(json_encode($state, JSON_PRETTY_PRINT), "\n") + 2))
                    ->autosize()
                    ->columnSpanFull(),

                Textarea::make('new_values')
                    ->label('New Values')
                    ->formatStateUsing(fn ($state) => json_encode($state, JSON_PRETTY_PRINT))
                    ->rows(fn ($state) => max(5, substr_count(json_encode($state, JSON_PRETTY_PRINT), "\n") + 2))
                    ->autosize()
                    ->columnSpanFull(),
                            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user_name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('event')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    }),
                // TextColumn::make('model_type')
                //     ->label('Module/Model')
                //     ->formatStateUsing(fn ($state) => class_basename($state))
                //     ->searchable(),
                TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                ViewAction::make()
                    ->slideOver()
                    ->modalWidth('4xl'),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AuditLogInfolist::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAuditLogs::route('/'),
        ];
    }
    
    public static function canViewAny(): bool
    {
        return auth()->user()->hasRole('Super Admin') || auth()->user()->hasPermissionTo('view_audit_logs');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }
}
