<?php

namespace App\Http\Controllers;

use App\Services\OtpMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class EmailVerificationController extends Controller
{
    // OTP lives for 10 minutes (in seconds)
    private const OTP_TTL = 600;

    // 1 resend allowed per 60 seconds
    private const RESEND_THROTTLE = 60;

    // Max 5 wrong attempts per 10 minutes
    private const MAX_ATTEMPTS = 5;
    private const ATTEMPT_WINDOW = 600;

    /**
     * Cache key where OTP is stored for a user (NO database).
     */
    private function otpCacheKey(int $userId): string
    {
        return 'email_otp:' . $userId;
    }

    /**
     * Show the email verification page.
     */
    public function notice()
    {
        $user = Auth::user();

        if ($user->email_verified_at) {
            return $this->redirectBasedOnRole($user);
        }

        return view('auth.verify-email');
    }

    /**
     * Generate a 6-digit OTP, store it in file cache, and email it.
     * Nothing is written to the MySQL database.
     */
    public function sendOtp(Request $request)
    {
        $user = Auth::user();

        if ($user->email_verified_at) {
            return redirect()->back()->with('success', 'Your email is already verified.');
        }

        // Rate limit: max 1 send per 60 seconds
        $throttleKey = 'otp_send:' . $user->id;
        if (RateLimiter::tooManyAttempts($throttleKey, 1)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return redirect()->back()->withErrors([
                'otp' => "Please wait {$seconds} second(s) before requesting a new code.",
            ]);
        }

        // Generate cryptographically random 6-digit OTP
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store OTP in FILE CACHE — no database involved
        Cache::put($this->otpCacheKey($user->id), $otp, self::OTP_TTL);

        // Send via HTTPS mail API (Brevo) or configured SMTP
        try {
            app(OtpMailService::class)->sendVerificationOtp($user, $otp);
        } catch (\Throwable $e) {
            Log::error('Verification OTP mail failed for ' . $user->email . ': ' . $e->getMessage());
            Cache::forget($this->otpCacheKey($user->id));
            return redirect()->back()->withErrors([
                'otp' => 'Could not send email. Please check your mail settings (on Render Free hosting, configure BREVO_API_KEY over HTTPS). Error: ' . $e->getMessage(),
            ]);
        }

        RateLimiter::hit($throttleKey, self::RESEND_THROTTLE);

        return redirect()->back()->with('success',
            'A 6-digit verification code has been sent to ' . $user->email . '. Check your inbox and spam folder.'
        );
    }

    /**
     * Verify the OTP from file cache — no database lookup.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $user = Auth::user();

        if ($user->email_verified_at) {
            return $this->redirectBasedOnRole($user)
                ->with('success', 'Your email is already verified.');
        }

        // Rate limit wrong attempts
        $attemptsKey = 'otp_attempts:' . $user->id;
        if (RateLimiter::tooManyAttempts($attemptsKey, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($attemptsKey);
            return redirect()->back()->withErrors([
                'otp' => "Too many wrong attempts. Please wait {$seconds} second(s) and request a new code.",
            ]);
        }

        // Get OTP from FILE CACHE (no DB query)
        $cachedOtp = Cache::get($this->otpCacheKey($user->id));

        if (! $cachedOtp) {
            return redirect()->back()->withErrors([
                'otp' => 'Your verification code has expired. Please request a new one.',
            ]);
        }

        if ($request->otp !== $cachedOtp) {
            RateLimiter::hit($attemptsKey, self::ATTEMPT_WINDOW);
            $remaining = self::MAX_ATTEMPTS - RateLimiter::attempts($attemptsKey);
            return redirect()->back()->withErrors([
                'otp' => "Incorrect code. {$remaining} attempt(s) remaining.",
            ]);
        }

        // ✅ OTP is correct — mark email as verified
        $user->email_verified_at = now();
        $user->save();

        // Clean up cache and rate limiters
        Cache::forget($this->otpCacheKey($user->id));
        RateLimiter::clear('otp_send:' . $user->id);
        RateLimiter::clear('otp_attempts:' . $user->id);

        return $this->redirectBasedOnRole($user)
            ->with('success', '✅ Email verified successfully! Welcome to BharatBazaar.');
    }

    /**
     * Redirect after verification based on user role.
     */
    private function redirectBasedOnRole($user)
    {
        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }
        if ($user->isVendor()) {
            return redirect()->intended(route('vendor.dashboard'));
        }
        return redirect()->intended(route('customer.dashboard'));
    }
}
