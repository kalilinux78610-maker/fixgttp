<?php

namespace App\Filament\Resources\Courses;

use App\Filament\Resources\Courses\SubmissionResource\Pages;
use App\Models\StudentProgress;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class SubmissionResource extends Resource
{
    protected static ?string $model = StudentProgress::class;

    protected static ?string $slug = 'submissions';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-check';

    protected static string|\UnitEnum|null $navigationGroup = 'Academics';

    protected static ?string $navigationLabel = 'Reports/Submissions';

    protected static ?string $pluralModelLabel = 'Submissions';

    public static function shouldRegisterNavigation(): bool
    {
        return Auth::user()?->hasRole('Super Admin') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('user.name')
                    ->label('Student')
                    ->disabled(),
                TextInput::make('course.title')
                    ->label('Course')
                    ->disabled(),
                TextInput::make('module.title')
                    ->label('Module')
                    ->disabled(),
                TextInput::make('status')
                    ->badge()
                    ->disabled(),
                Textarea::make('submitted_value')
                    ->label('Submission Content')
                    ->disabled()
                    ->columnSpanFull(),
                FileUpload::make('file_path')
                    ->label('Submitted File')
                    ->disabled()
                    ->columnSpanFull(),
                Textarea::make('admin_note')
                    ->label('Reviewer Note')
                    ->placeholder('Add a note for the student...'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Student')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('course.title')
                    ->label('Course')
                    ->searchable(),
                TextColumn::make('module.title')
                    ->label('Module')
                    ->description(fn (?StudentProgress $record): string => $record ? "Type: " . str($record->module->type)->headline() : ''),
                TextColumn::make('module.external_url')
                    ->label('Reference Link')
                    ->url(fn ($state) => $state, true)
                    ->color('primary')
                    ->placeholder('N/A')
                    ->visible(fn (?StudentProgress $record) => $record && in_array($record->module->type, ['external_course', 'video', 'live_session'])),
                Tables\Columns\ImageColumn::make('module.file_path')
                    ->label('Ref. Image')
                    ->visible(fn (?StudentProgress $record) => $record && $record->module->type === 'industry_visit'),
                TextColumn::make('module.file_path')
                    ->label('Ref. PDF')
                    ->formatStateUsing(fn () => 'View PDF')
                    ->url(fn ($state) => $state ? asset('storage/' . $state) : null, true)
                    ->color('primary')
                    ->icon('heroicon-o-document-text')
                    ->visible(fn (?StudentProgress $record) => $record && in_array($record->module->type, ['report_upload', 'test_case', 'assignment'])),
                
                TextColumn::make('file_path')
                    ->label('Student Submission')
                    ->formatStateUsing(fn ($state) => $state ? 'Download File' : 'No File')
                    ->url(fn ($state) => $state ? asset('storage/' . $state) : null, true)
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray'),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'pending', 'submitted' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('submitted_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'submitted' => 'Submitted',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('approve')
                    ->action(fn (StudentProgress $record) => $record->update([
                        'status' => 'approved',
                        'reviewed_by' => Auth::id(),
                        'reviewed_at' => now(),
                    ]))
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->requiresConfirmation()
                    ->visible(fn (StudentProgress $record) => $record->status !== 'approved'),
                Action::make('reject')
                    ->action(fn (StudentProgress $record) => $record->update([
                        'status' => 'rejected',
                        'reviewed_by' => Auth::id(),
                        'reviewed_at' => now(),
                    ]))
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->requiresConfirmation()
                    ->visible(fn (StudentProgress $record) => $record->status !== 'rejected'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubmissions::route('/'),
        ];
    }
}
