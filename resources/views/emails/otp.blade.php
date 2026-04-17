<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; background-color: #f4f4f7; color: #51545e; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .header { background-color: #0047ab; padding: 20px; text-align: center; color: white; }
        .content { padding: 30px; line-height: 1.6; text-align: center; }
        .otp { font-size: 32px; font-weight: bold; color: #0047ab; letter-spacing: 5px; margin: 20px 0; padding: 15px; background: #f0f4f8; border-radius: 4px; display: inline-block; }
        .footer { padding: 20px; text-align: center; font-size: 12px; color: #6b7280; border-top: 1px solid #e5e7eb; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Secure Login</h2>
        </div>
        <div class="content">
            <p>Verification Code</p>
            <p>Please use the following code to complete your login process.</p>
            <div class="otp">{{ $otp }}</div>
            <p>This code is valid for 10 minutes. If you did not request this code, please ignore this email.</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>
    </div>
</body>
</html>
