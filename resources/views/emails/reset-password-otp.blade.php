<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset OTP</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f3f4f6; padding: 40px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="500" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); overflow: hidden;">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); padding: 32px 40px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 24px; font-weight: 800; letter-spacing: -0.5px;">BharatBazaar</h1>
                            <p style="color: #c7d2fe; margin: 8px 0 0 0; font-size: 14px;">Password Reset Verification</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px;">
                            <p style="color: #374151; font-size: 16px; margin: 0 0 8px 0;">Hello <strong>{{ $user->name }}</strong>,</p>
                            <p style="color: #6b7280; font-size: 14px; margin: 0 0 24px 0; line-height: 1.6;">
                                We received a request to reset the password for your BharatBazaar account. Use the 6-digit One-Time Password (OTP) below to proceed.
                            </p>

                            <!-- OTP Box -->
                            <div style="text-align: center; margin: 0 0 28px 0;">
                                <div style="display: inline-block; background-color: #f5f3ff; border: 2px dashed #8b5cf6; border-radius: 14px; padding: 18px 36px;">
                                    <span style="font-size: 34px; font-weight: 900; letter-spacing: 10px; color: #4f46e5; font-family: 'Courier New', monospace;">{{ $otp }}</span>
                                </div>
                                <p style="color: #dc2626; font-size: 12px; font-weight: 600; margin: 12px 0 0 0;">
                                    ⏰ Valid for 15 minutes only
                                </p>
                            </div>

                            <div style="background-color: #fef2f2; border: 1px solid #fee2e2; border-radius: 10px; padding: 14px; margin-bottom: 24px;">
                                <p style="color: #991b1b; font-size: 12px; margin: 0; line-height: 1.5;">
                                    <strong>Security Notice:</strong> Never share this OTP with anyone, including BharatBazaar customer support. If you did not make this request, your account is safe and no changes have been made.
                                </p>
                            </div>

                            <p style="color: #9ca3af; font-size: 12px; margin: 0; line-height: 1.6; text-align: center;">
                                If you did not request a password reset, you can safely disregard this email.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 20px 40px; text-align: center; border-top: 1px solid #e5e7eb;">
                            <p style="color: #9ca3af; font-size: 12px; margin: 0;">&copy; {{ date('Y') }} BharatBazaar India. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
