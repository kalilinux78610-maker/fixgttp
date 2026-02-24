<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
    // protected function afterCreate(): void
    // {
    //     Notification::make()
    //         ->title('New User Created')
    //         ->body("User {$this->record->name} has been added.")
    //         ->success();
    // }
}
