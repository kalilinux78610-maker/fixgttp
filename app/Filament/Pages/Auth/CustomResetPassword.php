<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\PasswordReset\ResetPassword as BaseResetPassword;
use Illuminate\Contracts\Support\Htmlable;

class CustomResetPassword extends BaseResetPassword
{
    public function getHeading(): string | Htmlable
    {
        return 'Set New Password';
    }
}
