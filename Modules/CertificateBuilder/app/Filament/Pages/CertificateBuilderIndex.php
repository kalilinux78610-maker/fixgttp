<?php

namespace Modules\CertificateBuilder\App\Filament\Pages;

use Filament\Pages\Page;
use Modules\CertificateBuilder\App\Models\CertificateBuilder;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Action;

class CertificateBuilderIndex extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-paint-brush';

    protected string $view = 'certificatebuilder::filament.pages.certificate-builder-index';

    protected static string|\UnitEnum|null $navigationGroup = 'Academics';

    protected static ?string $navigationLabel = 'Certificate Builder';

    protected static ?int $navigationSort = 6;

    protected static ?string $slug = 'certificate-builder';

    public function table(Table $table): Table
    {
        return $table
            ->query(CertificateBuilder::query()->withCount('courses'))
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('courses_count')
                    ->label('Assigned Courses')
                    ->sortable()
                    ->badge(),
                TextColumn::make('created_at')
                    ->label('Created')
                    ->date()
                    ->sortable(),
            ])
            ->actions([
                Action::make('edit')
                    ->label('Edit')
                    ->url(fn (CertificateBuilder $record): string => CertificateBuilderEditor::getUrl(['template' => $record->id]))
                    ->icon('heroicon-m-pencil-square')
                    ->color('warning'),
                Action::make('preview')
                    ->label('Preview')
                    ->url(fn (CertificateBuilder $record): string => route('admin.certificate-builder.preview', $record))
                    ->icon('heroicon-m-eye')
                    ->color('success')
                    ->openUrlInNewTab(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->headerActions([
                Action::make('create')
                    ->label('Create Template')
                    ->url(fn (): string => CertificateBuilderEditor::getUrl())
                    ->icon('heroicon-m-plus')
                    ->button(),
            ]);
    }
}
