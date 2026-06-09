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
        if (empty($data['school_id']) && auth()->user()->school_id) {
            $data['school_id'] = auth()->user()->school_id;
        }

        $password = bin2hex(random_bytes(5));
        $data['password'] = Hash::make($password);

        $this->temporaryPassword = $password;

        return $data;
    }

    protected function afterCreate(): void
    {
        $user = $this->record;

        $data = $this->form->getRawState();

        // =========================
        // Update student/faculty
        // =========================

        if ($user->student) {
            $user->student->update([
                'school_id' => $data['school_id'] ?? null,
                'institute' => $data['institute'] ?? null,
            ]);
        }

        if ($user->faculty) {
            $user->faculty->update([
                'school_id' => $data['school_id'] ?? null,
                'institute' => $data['institute'] ?? null,
            ]);
        }

        // =========================
        // National Coordinator
        // =========================

        if ($user->hasRole('National Coordinator')) {

            $selectedSchools = $data['coordinated_schools'] ?? [];
            $selectedColleges = $data['coordinated_colleges'] ?? [];

            $allSelectedIds = array_filter(
                array_merge($selectedSchools, $selectedColleges)
            );

            if (!empty($allSelectedIds)) {

                \App\Models\School::whereIn('id', $allSelectedIds)
                    ->update([
                        'national_coordinator_id' => $user->id
                    ]);
            }
        }

        $user->load('school');

        Mail::to($user->email)
            ->send(new NewUserCreatedMail(
                $user,
                $this->temporaryPassword
            ));

        Notification::make()
            ->title('New User Created')
            ->body("User {$user->name} has been added and email sent.")
            ->success()
            ->send();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}