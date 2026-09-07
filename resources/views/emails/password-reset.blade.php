<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Your Password - NasHub</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f8f9fa; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .container { max-width: 560px; margin: 0 auto; padding: 40px 20px; }
        .card { background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.06); }
        .header { background: linear-gradient(135deg, #f97316, #ea580c); padding: 32px; text-align: center; }
        .header h1 { color: #ffffff; font-size: 24px; font-weight: 700; margin: 0; }
        .header p { color: rgba(255,255,255,0.85); font-size: 14px; margin: 4px 0 0; }
        .body { padding: 32px; }
        .body p { color: #374151; font-size: 15px; line-height: 1.6; margin: 0 0 16px; }
        .btn { display: inline-block; background: #f97316; color: #ffffff !important; text-decoration: none; padding: 14px 32px; border-radius: 12px; font-weight: 600; font-size: 15px; margin: 8px 0 24px; }
        .btn:hover { background: #ea580c; }
        .note { background: #f9fafb; border-radius: 8px; padding: 16px; margin: 16px 0; }
        .note p { color: #6b7280; font-size: 13px; margin: 0; line-height: 1.5; }
        .divider { border: none; border-top: 1px solid #e5e7eb; margin: 24px 0; }
        .footer { padding: 0 32px 32px; text-align: center; }
        .footer p { color: #9ca3af; font-size: 12px; margin: 0; line-height: 1.5; }
        .footer a { color: #f97316; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1>NasHub</h1>
                <p>Professional Portfolio Platform</p>
            </div>
            <div class="body">
                <p>Hi {{ $userName }},</p>
                <p>You are receiving this email because we received a password reset request for your account.</p>

                <div style="text-align: center;">
                    <a href="{{ $url }}" class="btn">Reset Password</a>
                </div>

                <div class="note">
                    <p><strong>This link will expire in 60 minutes.</strong> If you did not request a password reset, no further action is required. Your password will remain unchanged.</p>
                </div>

                <p>If the button above doesn't work, copy and paste this link into your browser:</p>
                <p style="word-break: break-all; color: #f97316; font-size: 13px;">{{ $url }}</p>
            </div>

            <hr class="divider">

            <div class="footer">
                <p>This is an automated email from <a href="{{ config('app.url') }}">NasHub</a>. Please do not reply to this email.</p>
                <p style="margin-top: 8px;">&copy; {{ date('Y') }} NasHub. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>
