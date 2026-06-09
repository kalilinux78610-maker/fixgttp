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
        if (empty($data['school_id']) && auth()->user()->school_id) {
            $data['school_id'] = auth()->user()->school_id;
        }

        $password = bin2hex(random_bytes(5));

        $user = User::create([
            'school_id' => $data['school_id'],
            'institute' => $data['institute'] ?? 'school',
            'name' => $data['name'],
            'email' => $data['email'],
            'passport_number' => $data['passport_number'] ?? null,
            'passport_expiry' => $data['passport_expiry'] ?? null,
            'is_alumni' => $data['is_alumni'] ?? false,
            'password' => Hash::make($password),
            'is_active' => true,
        ]);

        $user->assignRole('Student');

        $this->createdUser = $user; 
        $this->temporaryPassword = $password;

        $data['user_id'] = $user->id;

        if (isset($data['institute']) && $data['institute'] === 'school') {
            if (isset($data['class_group']) && isset($data['section'])) {
                $parts = explode('|', $data['class_group']);
                if (count($parts) === 2) {
                    $cls = \App\Models\SchoolClass::where('institute', 'school')
                        ->where('school_id', $data['school_id'])
                        ->where('name', $parts[0])
                        ->where('academic_year', $parts[1])
                        ->where('section', $data['section'])
                        ->first();
                    if ($cls) {
                        $data['class_id'] = $cls->id;
                    }
                }
            }
        }

        unset($data['name'], $data['email'], $data['passport_number'], $data['passport_expiry'], $data['is_alumni'], $data['class_group']);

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
    protected function getForms(): array
    {
        return [
            'form' => $this->makeForm()
                ->schema($this->getFormSchema())
                ->model($this->getModel())
                ->statePath('data')
                ->extraAttributes(['novalidate' => true]), // ← yaha add karo
        ];
    }
}