<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\PasswordReset\RequestPasswordReset as BaseRequestPasswordReset;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use App\Mail\PasswordResetMail;
use App\Models\User;
use Illuminate\Contracts\Support\Htmlable;

class CustomRequestPasswordReset extends BaseRequestPasswordReset
{
    protected string $view = 'filament.pages.auth.request-password-reset';

    public function getHeading(): string|Htmlable
    {
        return 'Reset Password';
    }

    public function request(): void
    {
        $data = $this->form->getState();
        $user = User::where('email', $data['email'])->first();

        if (!$user) {
            $this->addError('data.email', 'We could not find a user with that email address.');
            return;
        }

        // Create token manually to ensure it's generated for our custom mail
        $token = Password::broker(filament()->getAuthPasswordBroker())->createToken($user);

        $url = filament()->getResetPasswordUrl($token, $user);

        try {
            Mail::to($user->email)->send(new PasswordResetMail($url));

            \Filament\Notifications\Notification::make()
                ->title('Reset Link Sent')
                ->body('Check your email for the password reset link.')
                ->success()
                ->send();

            $this->data = []; // Clear form state
        } catch (\Exception $e) {
            $this->addError('data.email', 'Could not send reset email. Please check your mail settings.');
        }
    }
}
