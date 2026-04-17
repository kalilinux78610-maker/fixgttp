<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\PasswordReset\RequestPasswordReset as BasePage;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Contracts\Support\Htmlable;

class OtpPasswordReset extends BasePage
{
    protected string $view = 'filament.pages.auth.otp-password-reset';

    public int $step = 1;
    public ?string $email = null;

    public function getHeading(): string | Htmlable
    {
        return match ($this->step) {
            1 => 'Forgot Password',
            2 => 'Verify OTP',
            3 => 'Reset Password',
        };
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                TextInput::make('email')
                    ->label('Email Address')
                    ->email()
                    ->required()
                    ->autofocus()
                    ->visible(fn () => $this->step === 1),
                TextInput::make('otp')
                    ->label('Verification Code')
                    ->placeholder('Enter 6-digit code')
                    ->required()
                    ->length(6)
                    ->extraInputAttributes(['inputmode' => 'numeric', 'pattern' => '[0-9]*'])
                    ->autofocus()
                    ->visible(fn () => $this->step === 2),
                TextInput::make('password')
                    ->label('New Password')
                    ->password()
                    ->required()
                    ->minLength(8)
                    ->visible(fn () => $this->step === 3),
                TextInput::make('password_confirmation')
                    ->label('Confirm Password')
                    ->password()
                    ->required()
                    ->same('password')
                    ->visible(fn () => $this->step === 3),
            ])
            ->statePath('data');
    }

    public function submit()
    {
        if ($this->step === 1) {
            return $this->processRequest();
        }

        if ($this->step === 2) {
            return $this->processVerify();
        }

        if ($this->step === 3) {
            return $this->processReset();
        }
    }

    protected function processRequest()
    {
        $data = $this->form->getState();
        $this->email = $data['email'];

        $user = User::where('email', $this->email)->first();

        if (!$user) {
            $this->addError('data.email', 'We could not find a user with that email address.');
            return;
        }

        $otp = (string) random_int(100000, 999999);
        Cache::put("pw_reset_otp_{$this->email}", $otp, now()->addMinutes(15));
        Mail::to($this->email)->send(new OtpMail($otp));

        \Filament\Notifications\Notification::make()
            ->title('OTP Sent')
            ->body('A code has been sent to your email.')
            ->success()
            ->send();

        $this->step = 2;
        $this->data = []; // Clear form for next step
    }

    protected function processVerify()
    {
        $data = $this->form->getState();
        $storedOtp = Cache::get("pw_reset_otp_{$this->email}");

        if ($storedOtp && hash_equals((string)$storedOtp, (string)$data['otp'])) {
            $this->step = 3;
            $this->data = [];
            return;
        }

        $this->addError('data.otp', 'Invalid or expired OTP.');
    }

    protected function processReset()
    {
        $data = $this->form->getState();
        $user = User::where('email', $this->email)->first();

        if ($user) {
            $user->password = Hash::make($data['password']);
            $user->save();
            Cache::forget("pw_reset_otp_{$this->email}");

            \Filament\Notifications\Notification::make()
                ->title('Password Reset Successful')
                ->success()
                ->send();

            return redirect()->to(filament()->getLoginUrl());
        }

        $this->step = 1; // Start over if user disappeared
    }
}
