<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f3f4f6; padding: 40px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="480" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); overflow: hidden;">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); padding: 32px 40px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 24px; font-weight: 800; letter-spacing: -0.5px;">BharatBazaar</h1>
                            <p style="color: #c7d2fe; margin: 8px 0 0 0; font-size: 14px;">Email Verification</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px;">
                            <p style="color: #374151; font-size: 16px; margin: 0 0 8px 0;">Hello <strong>{{ $user->name }}</strong>,</p>
                            <p style="color: #6b7280; font-size: 14px; margin: 0 0 32px 0; line-height: 1.6;">Please use the verification code below to verify your email address. This code is valid for <strong>10 minutes</strong>.</p>

                            <!-- OTP Code Box -->
                            <div style="text-align: center; margin: 0 0 32px 0;">
                                <div style="display: inline-block; background-color: #f5f3ff; border: 2px dashed #a78bfa; border-radius: 12px; padding: 20px 40px;">
                                    <span style="font-size: 36px; font-weight: 900; letter-spacing: 12px; color: #4f46e5; font-family: 'Courier New', monospace;">{{ $otp }}</span>
                                </div>
                            </div>

                            <p style="color: #9ca3af; font-size: 13px; margin: 0; line-height: 1.6; text-align: center;">If you did not create an account on BharatBazaar, you can safely ignore this email.</p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 24px 40px; text-align: center; border-top: 1px solid #e5e7eb;">
                            <p style="color: #9ca3af; font-size: 12px; margin: 0;">&copy; {{ date('Y') }} BharatBazaar. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
