<!DOCTYPE html>
<html>
<head>
    <title>{{ $type === 'password_reset' ? 'Password Reset' : 'Email Verification' }} OTP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background-color: #f9f9f9;
            border-radius: 5px;
            padding: 30px;
            margin-top: 20px;
        }
        .otp-code {
            background-color: #4a5568;
            color: white;
            padding: 15px 25px;
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 10px;
            text-align: center;
            border-radius: 5px;
            margin: 20px 0;
            display: inline-block;
        }
        .expiry-note {
            color: #e53e3e;
            font-style: italic;
            margin-top: 20px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>{{ $type === 'password_reset' ? 'Password Reset Request' : 'Email Verification' }}</h2>

        <p>Hello,</p>

        <p>Use the following OTP (One-Time Password) to
        {{ $type === 'password_reset' ? 'reset your password' : 'verify your email address' }}:</p>

        <div class="otp-code">{{ $otp }}</div>

        <p>This OTP is valid for <strong>10 minutes</strong>. Please do not share this code with anyone.</p>

        <p class="expiry-note">⚠️ Note: This code will expire at {{ now()->addMinutes(10)->format('h:i A') }}</p>

        <p>If you didn't request this {{ $type === 'password_reset' ? 'password reset' : 'verification' }},
        please ignore this email or contact support if you have concerns.</p>

        <div class="footer">
            <p>Best regards,<br>{{ config('app.name') }}</p>
        </div>
    </div>
</body>
</html>
