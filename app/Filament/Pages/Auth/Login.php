<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use App\Models\User;

class Login extends BaseLogin
{
    protected string $view = 'filament.pages.auth.login';

    public int $step = 1;
    public ?int $pendingUserId = null;
    public ?int $otpExpiresAt = null;

    public function getHeading(): string
    {
        return $this->step === 1 ? 'Sign in' : 'Verify Account';
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                TextInput::make('email')
                    ->label('Email Address')
                    ->email()
                    ->placeholder('Enter your email')
                    ->required()
                    ->autocomplete()
                    ->rule('regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/')
                    ->autofocus()
                    ->prefixIcon('heroicon-m-envelope')
                    ->visible(fn() => $this->step === 1),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->placeholder('Enter your password')
                    ->revealable()
                    ->required()
                    ->autocomplete('current-password')
                    ->prefixIcon('heroicon-m-lock-closed')
                    ->visible(fn() => $this->step === 1),
                // \Filament\Forms\Components\Checkbox::make('remember')
                //     ->label('Remember me')
                //     ->visible(fn() => $this->step === 1),
                TextInput::make('otp')
                    ->label('Verification Code')
                    ->placeholder('Enter 6-digit code')
                    ->required()
                    ->length(6)
                    ->extraInputAttributes(['inputmode' => 'numeric', 'pattern' => '[0-9]*'])
                    ->autofocus()
                    ->visible(fn() => $this->step === 2),
            ])
            ->statePath('data');
    }

    public function authenticate(): ?LoginResponse
    {
        if ($this->step === 1) {
            return $this->processLogin();
        }

        if ($this->step === 2) {
            return $this->processOtp();
        }

        return null;
    }

    protected function processLogin()
    {
        $data = $this->form->getState();

        $credentials = [
            'email' => trim($data['email'] ?? ''),
            'password' => trim($data['password'] ?? ''),
        ];

        if (!Auth::validate($credentials)) {
            $this->addError('data.email', 'Invalid email or password.');
            return;
        }

        $user = User::where('email', $credentials['email'])->first();

        if ($user && !$user->is_active) {
            $this->addError('data.email', 'Your account is currently inactive. Please reach out to the Management Team for support.');
            return;
        }

        $this->pendingUserId = $user->id;

        // Send OTP
        $otp = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(3);
        Cache::put("login_otp_{$user->id}", $otp, $expiresAt);
        $this->otpExpiresAt = $expiresAt->timestamp;

        try {
            Mail::to($user->email)->send(new OtpMail($otp));
            \Filament\Notifications\Notification::make()
                ->title('Verification Code Sent')
                ->body('Check your email for the recovery code.')
                ->success()
                ->send();

            $this->step = 2;
            $this->data['password'] = null; // Clear password from state
        } catch (\Exception $e) {
            $this->addError('data.email', 'Could not send verification email. Please check your mail settings.');
        }

        return null;
    }

    protected function processOtp(): ?LoginResponse
    {
        $data = $this->form->getState();
        $userId = $this->pendingUserId;
        $inputOtp = $data['otp'] ?? '';
        $storedOtp = Cache::get("login_otp_{$userId}");

        if ($storedOtp && hash_equals((string) $storedOtp, (string) $inputOtp)) {
            Cache::forget("login_otp_{$userId}");
            Auth::loginUsingId($userId, $this->data['remember'] ?? false);
            session()->regenerate();
            return app(LoginResponse::class);
        }

        $this->addError('data.otp', 'The verification code is invalid.');

        \Filament\Notifications\Notification::make()
            ->title('Invalid Code')
            ->body('The verification code you entered is incorrect or expired.')
            ->danger()
            ->send();

        return null;
    }

    public function resendOtp()
    {
        if (!$this->pendingUserId)
            return;

        $user = User::find($this->pendingUserId);
        $otp = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(3);
        Cache::put("login_otp_{$user->id}", $otp, $expiresAt);
        $this->otpExpiresAt = $expiresAt->timestamp;

        Mail::to($user->email)->send(new OtpMail($otp));

        $this->dispatch('otp-resent', expiresAt: $this->otpExpiresAt);

        \Filament\Notifications\Notification::make()
            ->title('New Code Sent')
            ->success()
            ->send();
    }
}
