<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CertificateBuilderResource\Pages;
use Modules\CertificateBuilder\app\Models\CertificateBuilder;
use BackedEnum;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Support\Icons\Heroicon;
use App\Filament\Resources\Infolists\CertificateBuilderInfolist;

class CertificateBuilderResource extends Resource
{
    protected static ?string $model = CertificateBuilder::class;

    public static function getNavigationIcon(): string
    {
        return 'phosphor-file-text';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Academics';
    }

    public static function getNavigationSort(): ?int
    {
        return 3;
    }

    public static function getNavigationLabel(): string
    {
        return 'Certificate Templates';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Template Name')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('Preview')
                    ->getStateUsing(fn ($record) => $record->thumbnail ? asset($record->thumbnail) : null)
                    ->square()
                    ->size(80),
                Tables\Columns\TextColumn::make('title')
                    ->label('Certificate Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Action::make('preview')
                    ->label('Preview')
                    ->icon('heroicon-o-eye')
                    ->url(fn (CertificateBuilder $record): string => route('admin.certificate-builder.preview', $record->id))
                    ->openUrlInNewTab()
                    ->color('info'),
                Action::make('edit')
                    ->label('Design Builder')
                    ->icon('heroicon-o-paint-brush')
                    ->url(fn (CertificateBuilder $record): string => Pages\DesignCertificateBuilder::getUrl(['record' => $record->id]))
                    ->color('primary'),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CertificateBuilderInfolist::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageCertificateBuilders::route('/'),
            'design' => Pages\DesignCertificateBuilder::route('/{record}/design'),
        ];
    }
}
