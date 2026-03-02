<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewUserCreatedMail;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $password = bin2hex(random_bytes(5));
        $data['password'] = Hash::make($password);

        $this->temporaryPassword = $password;

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->load('school');
        Mail::to($this->record->email)
            ->send(new NewUserCreatedMail($this->record, $this->temporaryPassword));

        Notification::make()
            ->title('New User Created')
            ->body("User {$this->record->name} has been added and an email has been sent.")
            ->success()
            ->send();
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}