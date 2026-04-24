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
}
