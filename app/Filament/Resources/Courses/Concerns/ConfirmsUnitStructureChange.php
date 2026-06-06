<?php

namespace App\Filament\Resources\Courses\Concerns;

use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;

trait ConfirmsUnitStructureChange
{
    public function confirmUnitStructureChangeAction(): Action
    {
        return Action::make('confirmUnitStructureChange')
            ->requiresConfirmation()
            ->modalIcon(Heroicon::OutlinedExclamationTriangle)
            ->modalIconColor('warning')
            ->modalHeading('Change unit structure?')
            ->modalDescription(function (array $arguments): string {
                return ($arguments['newValue'] ?? false)
                    ? 'Switching to multiple sessions will remove this unit\'s single-unit content (overview, URLs, files, MCQ) when you save. You will need to re-enter that content if you switch back.'
                    : 'Switching to a single unit will remove all sessions and their content when you save. You will need to re-enter session content if you switch back.';
            })
            ->modalSubmitActionLabel('Yes, change structure')
            ->modalCancelActionLabel('Keep current structure')
            ->action(function (array $arguments): void {
                $this->applyUnitStructureChange(
                    (string) ($arguments['statePath'] ?? ''),
                    (bool) ($arguments['newValue'] ?? false),
                );
            });
    }

    public function applyUnitStructureChange(string $statePath, bool $newValue): void
    {
        if ($statePath === '') {
            return;
        }

        data_set($this, $statePath, $newValue);

        if (! $newValue) {
            return;
        }

        $submodulesPath = preg_replace('/\.use_submodules$/', '.submodules', $statePath);

        if (filled(data_get($this, $submodulesPath))) {
            return;
        }

        data_set($this, $submodulesPath, [
            [
                'title' => 'Session 1',
                'order' => 1,
                'delivery_mode' => 'in_person',
            ],
        ]);
    }
}
