<?php

namespace App\Services;

use App\Mail\ResetPasswordOtp;
use App\Mail\VerifyEmailOtp;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class OtpMailService
{
    public function sendVerificationOtp(User $user, string $otp): void
    {
        $this->deliver(
            $user,
            'Your BharatBazaar Verification Code',
            'emails.verify-otp',
            $otp,
            new VerifyEmailOtp($user, $otp)
        );
    }

    public function sendPasswordResetOtp(User $user, string $otp): void
    {
        $this->deliver(
            $user,
            'Your Password Reset OTP - BharatBazaar',
            'emails.reset-password-otp',
            $otp,
            new ResetPasswordOtp($user, $otp)
        );
    }

    /**
     * Send via Brevo HTTPS API when BREVO_API_KEY is set (recommended for Render Free Tier
     * where outbound SMTP ports 25/465/587 are blocked), otherwise use Laravel's configured mailer.
     */
    protected function deliver(User $user, string $subject, string $view, string $otp, Mailable $mailable): void
    {
        $brevoKey = trim((string) config('services.brevo.key', ''));

        if ($brevoKey !== '') {
            $fromEmail = (string) config('mail.from.address', 'hello@example.com');
            $fromName = (string) config('mail.from.name', config('app.name', 'BharatBazaar'));
            $html = view($view, ['user' => $user, 'otp' => $otp])->render();

            $response = Http::withHeaders([
                'api-key' => $brevoKey,
                'accept'  => 'application/json',
            ])->timeout(12)->post('https://api.brevo.com/v3/smtp/email', [
                'sender'      => [
                    'name'  => $fromName,
                    'email' => $fromEmail,
                ],
                'to'          => [
                    [
                        'email' => $user->email,
                        'name'  => $user->name,
                    ],
                ],
                'subject'     => $subject,
                'htmlContent' => $html,
            ]);

            if (!$response->successful()) {
                $detail = $response->json('message') ?: $response->body();
                throw new RuntimeException('Brevo API error (' . $response->status() . '): ' . $detail);
            }

            return;
        }

        Mail::to($user->email)->send($mailable);
    }
}
