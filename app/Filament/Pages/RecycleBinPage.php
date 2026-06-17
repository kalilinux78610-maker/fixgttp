<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\User;
use App\Models\Student;
use App\Models\Faculty;
use App\Models\School;
use App\Models\Course;
use App\Models\Module;
use App\Models\Event;
use App\Models\Notice;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\RestoreAction;
use Filament\Actions\ForceDeleteAction;
use Illuminate\Database\Eloquent\Builder;

class RecycleBinPage extends Page implements HasTable
{
    use InteractsWithTable;

    public static function getNavigationIcon(): string | \BackedEnum | null
    {
        return 'heroicon-o-trash';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'System';
    }

    public static function getNavigationLabel(): string
    {
        return 'Recycle Bin';
    }

    public function getTitle(): string | \Illuminate\Contracts\Support\Htmlable
    {
        return 'Recycle Bin';
    }

    protected string $view = 'filament.pages.recycle-bin-page';

    public string $activeEntity = 'users';

    public function mount(): void
    {
        /** @var User|null $user */
        $user = \Illuminate\Support\Facades\Auth::user();
        abort_unless($user?->hasRole('Super Admin'), 403, 'Unauthorized access');
    }

    public static function canAccess(): bool
    {
        /** @var User|null $user */
        $user = \Illuminate\Support\Facades\Auth::user();
        return $user?->hasRole('Super Admin') ?? false;
    }

    public function updatedActiveEntity(): void
    {
        $this->resetTable();
    }

    public function table(Table $table): Table
    {
        $query = $this->getEntityQuery();
        $columns = $this->getEntityColumns();

        return $table
            ->query($query)
            ->columns($columns)
            ->actions([
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->emptyStateHeading('No deleted records found')
            ->emptyStateDescription('The recycle bin is empty for this module.')
            ->emptyStateIcon('heroicon-o-trash');
    }

    protected function getEntityQuery(): Builder
    {
        return match ($this->activeEntity) {
            'users' => User::onlyTrashed(),
            'students' => Student::onlyTrashed(),
            'faculties' => Faculty::onlyTrashed(),
            'schools' => School::onlyTrashed(),
            'courses' => Course::onlyTrashed(),
            'modules' => Module::onlyTrashed(),
            'events' => Event::onlyTrashed(),
            'notices' => Notice::onlyTrashed(),
            default => User::onlyTrashed(),
        };
    }

    public function getEntityCounts(): array
    {
        return [
            'users' => User::onlyTrashed()->count(),
            'students' => Student::onlyTrashed()->count(),
            'faculties' => Faculty::onlyTrashed()->count(),
            'schools' => School::onlyTrashed()->count(),
            'courses' => Course::onlyTrashed()->count(),
            'modules' => Module::onlyTrashed()->count(),
            'events' => Event::onlyTrashed()->count(),
            'notices' => Notice::onlyTrashed()->count(),
        ];
    }

    protected function getEntityColumns(): array
    {
        $columns = [
            TextColumn::make('id')->label('ID')->sortable(),
        ];

        switch ($this->activeEntity) {
            case 'users':
            case 'schools':
                $columns[] = TextColumn::make('name')->searchable()->sortable();
                if ($this->activeEntity === 'users') {
                    $columns[] = TextColumn::make('email')->searchable();
                }
                break;
            case 'students':
            case 'faculties':
                $columns[] = TextColumn::make('user.name')->label('Name')->searchable()->sortable();
                $columns[] = TextColumn::make('user.email')->label('Email')->searchable();
                break;
            case 'courses':
            case 'modules':
            case 'events':
            case 'notices':
                $columns[] = TextColumn::make('title')->searchable()->sortable();
                break;
        }

        $columns[] = TextColumn::make('deleted_at')
            ->label('Deleted At')
            ->dateTime()
            ->sortable();

        return $columns;
    }
}
