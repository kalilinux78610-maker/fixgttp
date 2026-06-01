<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your Account Created</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">

    <h2>Hello {{ $user->name }},</h2>

    <p>Your account has been created successfully 
        @if($user->school)
            for school <strong>{{ $user->school->name }}</strong>
            (Code: {{ $user->school->code ?? '—' }}).
        @else
            in the system.
        @endif
    </p>

    @if($user->school && ($user->school->user_id == $user->id || $user->hasRole('School Admin')))
        <p style="color: #2d6a4f; font-weight: bold;">
            🎉 You are the creator / administrator of this school.
        </p>
    @endif

    <p>Here are your login credentials:</p>

    <table style="margin: 20px 0; border-collapse: collapse;">
        <tr>
            <td style="padding: 8px 15px; background: #f8f9fa; border: 1px solid #dee2e6;"><strong>Email:</strong></td>
            <td style="padding: 8px 15px; border: 1px solid #dee2e6;">{{ $user->email }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 15px; background: #f8f9fa; border: 1px solid #dee2e6;"><strong>Password:</strong></td>
            <td style="padding: 8px 15px; border: 1px solid #dee2e6;">{{ $password }}</td>
        </tr>
    </table>

    <p style="color: #dc3545; font-weight: bold;">
        Please log in immediately and change your password for security.
    </p>

   @if($user->hasRole('Student'))
        <p>
            Please use the mobile application to access your account.
        </p>
    @else
        <p>
            Login here:
            <a href="{{ url('admin/login') }}">
                {{ url('admin/login') }}
            </a>
        </p>
    @endif

    <p>Thank you,<br>
    {{ config('app.name') }} Team</p>

    <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">
    <small style="color: #6c757d;">
        This is an automated email. Please do not reply directly.
    </small>

</body>
</html>