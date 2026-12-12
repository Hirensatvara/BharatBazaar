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
     * Deliver OTP emails via:
     * 1. Google Apps Script HTTPS Web App (free Gmail sender over HTTPS port 443)
     * 2. Brevo HTTPS API (if BREVO_API_KEY is set)
     * 3. Standard Laravel Mailer (SMTP locally / Resend)
     */
    protected function deliver(User $user, string $subject, string $view, string $otp, Mailable $mailable): void
    {
        $googleWebhookUrl = trim((string) config('services.google_mail.url', ''));
        if ($googleWebhookUrl !== '') {
            $html = view($view, ['user' => $user, 'otp' => $otp])->render();
            $response = Http::acceptJson()
                ->timeout(15)
                ->post($googleWebhookUrl, [
                    'token'   => (string) config('services.google_mail.token', ''),
                    'to'      => $user->email,
                    'subject' => $subject,
                    'html'    => $html,
                    'name'    => (string) config('mail.from.name', config('app.name', 'BharatBazaar')),
                ]);

            $json = $response->json();
            if (!$response->successful() || (is_array($json) && isset($json['ok']) && $json['ok'] === false)) {
                $detail = is_array($json) ? ($json['error'] ?? $response->body()) : $response->body();
                throw new RuntimeException('Google Mail relay failed (' . $response->status() . '): ' . $detail);
            }

            return;
        }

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
