<?php

namespace App\Filament\Resources\Students\Pages;

use App\Filament\Resources\Students\StudentResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewUserCreatedMail;

class CreateStudent extends CreateRecord
{
    protected static string $resource = StudentResource::class;
    protected $createdUser;
   protected $temporaryPassword;

   protected function mutateFormDataBeforeCreate(array $data): array
    {
        $password = bin2hex(random_bytes(5));

        $user = User::create([
            'school_id' => $data['school_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($password),
            'is_active' => true,
        ]);

        $user->assignRole('Student');

        $this->createdUser = $user; 
        $this->temporaryPassword = $password;

        $data['user_id'] = $user->id;

        unset($data['name'], $data['email']);

        return $data;
    }
        protected function afterCreate(): void
    {
        Mail::to($this->createdUser->email)
            ->send(new NewUserCreatedMail(
                $this->createdUser,
                $this->temporaryPassword
            ));
    }    
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}