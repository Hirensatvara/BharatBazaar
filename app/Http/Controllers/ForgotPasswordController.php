<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OtpMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class ForgotPasswordController extends Controller
{
    // OTP validity: 15 minutes (in seconds)
    private const OTP_TTL = 900;

    // Resend throttle: 1 resend per 60 seconds
    private const RESEND_THROTTLE = 60;

    // Max 5 invalid OTP attempts per 15 minutes
    private const MAX_ATTEMPTS = 5;

    /**
     * Show form to request password reset OTP.
     */
    public function showForgotForm()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.forgot-password');
    }

    /**
     * Validate email, generate 6-digit OTP, store it, and dispatch email.
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Please enter your registered email address.',
            'email.email'    => 'Please enter a valid email address.',
            'email.exists'   => 'We could not find an account matching that email address.',
        ]);

        $email = strtolower(trim($request->email));
        $throttleKey = 'pwd_otp_send:' . $email;

        if (RateLimiter::tooManyAttempts($throttleKey, 1)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return redirect()->back()
                ->withInput()
                ->withErrors(['email' => "Please wait {$seconds} second(s) before requesting another OTP."]);
        }

        // Generate 6-digit numeric OTP
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store OTP in database password_reset_tokens table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token'      => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        // Also cache plaintext OTP for high-performance instant verification
        Cache::put('pwd_otp:' . $email, $otp, self::OTP_TTL);

        // Record rate limit hit
        RateLimiter::hit($throttleKey, self::RESEND_THROTTLE);

        // Save email in session
        session(['password_reset_email' => $email]);

        // Dispatch Email
        $user = User::where('email', $email)->first();
        try {
            app(OtpMailService::class)->sendPasswordResetOtp($user, $otp);
        } catch (\Throwable $e) {
            Log::error("Password reset OTP mail failed for {$email}: " . $e->getMessage());
            RateLimiter::clear($throttleKey);
            return redirect()->back()
                ->withInput()
                ->withErrors(['email' => 'Could not send OTP email. Please check mail settings (on Render Free hosting, configure BREVO_API_KEY over HTTPS).']);
        }

        return redirect()->route('password.reset')
            ->with('success', "A 6-digit verification code (OTP) has been sent to {$email}. Please check your inbox and spam folder.");
    }

    /**
     * Show the OTP entry and new password reset form.
     */
    public function showResetForm(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        $email = session('password_reset_email') ?: $request->query('email');

        if (!$email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Please enter your registered email address first.']);
        }

        return view('auth.reset-password', compact('email'));
    }

    /**
     * Verify the 6-digit OTP, validate new password confirmation, and update password.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'                 => 'required|email|exists:users,email',
            'otp'                   => 'required|digits:6',
            'password'              => 'required|string|min:8|confirmed',
        ], [
            'email.required'        => 'Email address is required.',
            'otp.required'          => 'Please enter the 6-digit OTP sent to your email.',
            'otp.digits'            => 'The OTP must be exactly 6 digits.',
            'password.required'     => 'Please enter a new password.',
            'password.min'          => 'Password must be at least 8 characters.',
            'password.confirmed'    => 'Password confirmation does not match.',
        ]);

        $email = strtolower(trim($request->email));
        $attemptsKey = 'pwd_otp_attempts:' . $email;

        // Check rate limiting on invalid OTP guesses
        if (RateLimiter::tooManyAttempts($attemptsKey, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($attemptsKey);
            return redirect()->back()
                ->withInput()
                ->withErrors(['otp' => "Too many incorrect OTP attempts. Please wait {$seconds} second(s) or request a new code."]);
        }

        $isValid = false;

        // 1. Check Fast Memory Cache
        $cachedOtp = Cache::get('pwd_otp:' . $email);
        if ($cachedOtp && $cachedOtp === $request->otp) {
            $isValid = true;
        }

        // 2. Check Database Table Fallback
        if (!$isValid) {
            $tokenRecord = DB::table('password_reset_tokens')->where('email', $email)->first();
            if ($tokenRecord) {
                $createdAt = \Carbon\Carbon::parse($tokenRecord->created_at);
                $isExpired = now()->diffInSeconds($createdAt) > self::OTP_TTL;

                if (!$isExpired && Hash::check($request->otp, $tokenRecord->token)) {
                    $isValid = true;
                }
            }
        }

        if (!$isValid) {
            RateLimiter::hit($attemptsKey, self::OTP_TTL);
            return redirect()->back()
                ->withInput()
                ->withErrors(['otp' => 'Invalid or expired verification code (OTP). Please check the code or request a new one.']);
        }

        // OTP is valid! Update User Password
        $user = User::where('email', $email)->firstOrFail();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Clean up reset records and rate limits
        DB::table('password_reset_tokens')->where('email', $email)->delete();
        Cache::forget('pwd_otp:' . $email);
        RateLimiter::clear($attemptsKey);
        session()->forget('password_reset_email');

        return redirect()->route('login')
            ->with('success', 'Your password has been reset successfully! Please sign in with your new password.');
    }

    /**
     * Resend fresh OTP to the user's email.
     */
    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $email = strtolower(trim($request->email));
        $throttleKey = 'pwd_otp_send:' . $email;

        if (RateLimiter::tooManyAttempts($throttleKey, 1)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return redirect()->back()
                ->withErrors(['resend' => "Please wait {$seconds} second(s) before requesting another OTP."]);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token'      => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        Cache::put('pwd_otp:' . $email, $otp, self::OTP_TTL);
        RateLimiter::hit($throttleKey, self::RESEND_THROTTLE);
        session(['password_reset_email' => $email]);

        $user = User::where('email', $email)->first();
        try {
            app(OtpMailService::class)->sendPasswordResetOtp($user, $otp);
        } catch (\Throwable $e) {
            Log::error("Password reset OTP resend failed for {$email}: " . $e->getMessage());
            RateLimiter::clear($throttleKey);
            return redirect()->back()
                ->withErrors(['resend' => 'Could not send OTP email. Please check mail settings (on Render Free hosting, configure BREVO_API_KEY over HTTPS).']);
        }

        return redirect()->back()
            ->with('success', "A fresh 6-digit OTP code has been sent to {$email}.");
    }
}
