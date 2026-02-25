<p>Hello {{ $user->name }},</p>

<p>Your account has been created successfully. Here are your login credentials:</p>

<ul>
    <li>Email: {{ $user->email }}</li>
    <li>Password: {{ $password }}</li>
</ul>

<p>Please log in and change your password after first login.</p>

<p>Thank you,<br>
</p>