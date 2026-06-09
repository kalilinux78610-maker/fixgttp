<?php

namespace App\Filament\Resources\Faculties\Pages;

use App\Filament\Resources\Faculties\FacultyResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewUserCreatedMail;

class CreateFaculty extends CreateRecord
{
    protected static string $resource = FacultyResource::class;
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
        'password' => Hash::make($password),
        'is_active' => true,
    ]);

    $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Faculty']);
    $user->assignRole($role);

    $this->createdUser = $user; 
    $this->temporaryPassword = $password;

    $data['user_id'] = $user->id;

    if ($data['institute'] === 'school') {
        $data['department'] = null;
        $data['program'] = null;
        $data['semester'] = null;

        if (!empty($data['class_assignments'])) {
            $classIds = [];
            $allSections = [];
            foreach ($data['class_assignments'] as $assignment) {
                if (empty($assignment['class_group']) || empty($assignment['section'])) continue;
                $parts = explode('|', $assignment['class_group']);
                if (count($parts) === 2) {
                    $ids = \App\Models\SchoolClass::where('institute', 'school')
                        ->where('school_id', $data['school_id'])
                        ->where('name', $parts[0])
                        ->where('academic_year', $parts[1])
                        ->where('section', $assignment['section'])
                        ->pluck('id')->toArray();
                    $classIds = array_merge($classIds, $ids);
                    $allSections[] = $assignment['section'];
                }
            }
            $data['class_id'] = array_values(array_unique($classIds));
            $data['section'] = array_values(array_unique($allSections));
        }
    }
    if ($data['institute'] === 'college') {
        $data['class_id'] = null;
        $data['section'] = null;
    }

    unset($data['name'], $data['email'], $data['passport_number'], $data['passport_expiry'], $data['class_assignments']);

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
                ->extraAttributes(['novalidate' => true]),
        ];
    }
    
}
