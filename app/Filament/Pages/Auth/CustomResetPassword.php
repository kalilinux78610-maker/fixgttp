<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\PasswordReset\ResetPassword as BaseResetPassword;
use Illuminate\Contracts\Support\Htmlable;

class CustomResetPassword extends BaseResetPassword
{
    protected string $view = 'filament.pages.auth.reset-password';

    public function getHeading(): string | Htmlable
    {
        return 'Set New Password';
    }

    public function mount(?string $email = null, #[\SensitiveParameter] ?string $token = null): void
    {
        if (filament()->auth()->check()) {
            filament()->auth()->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }

        parent::mount($email, $token);
    }

    public function resetPassword(): ?\Filament\Auth\Http\Responses\Contracts\PasswordResetResponse
    {
        $response = parent::resetPassword();

        if ($response) {
            $user = \App\Models\User::where('email', $this->email)->first();
            
            if ($user) {
                if (config('session.driver') === 'database') {
                    \Illuminate\Support\Facades\DB::table('sessions')
                        ->where('user_id', $user->id)
                        ->delete();
                }
            }

            filament()->auth()->logout();

            \Filament\Notifications\Notification::make()
                ->title('Password Reset Successful')
                ->body('All active sessions have been invalidated. Please sign in with your new password.')
                ->success()
                ->send();
        }

        return $response;
    }
}
