<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use App\Mail\OtpMail;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * Step 1: Login with credentials and send OTP
     */
   public function login(Request $request)
{
    try {
        $request->merge([
            'email' => trim($request->email),
            'password' => trim($request->password),
        ]);

        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $throttleKey = 'login|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return response()->json(['error' => 'Too many login attempts. Please try again later.'], 429);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            Hash::check($request->password, 'dummy_hash_to_prevent_timing_attack_xxxxxxxxxxxxxxxxxxxxxxxxxxxxx');
            RateLimiter::hit($throttleKey, 60);
            return response()->json([
                'error' => 'Invalid credentials'
            ], 401);
        }

        if (!Hash::check($request->password, $user->password)) {
            RateLimiter::hit($throttleKey, 60);
            return response()->json([
                'error' => 'Invalid credentials'
            ], 401);
        }

        RateLimiter::clear($throttleKey);

        if (!$user->is_active) {
            return response()->json([
                'error' => 'Your account is currently inactive. Please reach out to the Management Team for support.'
            ], 403);
        }

        // Generate OTP
        $otp = (string) random_int(100000, 999999);

        Cache::put(
            "login_otp_{$user->id}",
            $otp,
            now()->addMinutes(10)
        );

        try {
            Mail::to($user->email)->send(new OtpMail($otp));
        } catch (\Exception $mailException) {
            return response()->json([
                'error'   => 'Failed to send OTP. Please check mail settings.',
                'message' => $mailException->getMessage()
            ], 500);
        }

        return response()->json([
            'message' => 'OTP sent to your email',
            'user_id' => $user->id
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {

        return response()->json([
            'error'   => 'Validation failed',
            'details' => $e->errors()
        ], 422);

    } catch (\Exception $e) {

        return response()->json([
            'error'   => 'Something went wrong',
            'message' => $e->getMessage()
        ], 500);
    }
}

    /**
     * Resend Login OTP
     */
    public function resendOtp(Request $request)
{
    try {
        $request->validate(['user_id' => 'required|exists:users,id']);

        $user = User::find($request->user_id);
        $otp = (string) random_int(100000, 999999);
        Cache::put("login_otp_{$user->id}", $otp, now()->addMinutes(10));

        Mail::to($user->email)->send(new OtpMail($otp));

        return response()->json(['message' => 'New verification code sent']);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'error'   => 'Validation failed',
            'details' => $e->errors()
        ], 422);

    } catch (\Illuminate\Database\QueryException $e) {
        return response()->json([
            'error' => 'Database error while processing request'
        ], 500);

    } catch (\Symfony\Component\Mailer\Exception\TransportException $e) {
        return response()->json([
            'error' => 'Failed to send OTP email'
        ], 500);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'An unexpected error occurred'
        ], 500);
    }
}

    /**
     * Step 2: Verify OTP and return JWT token
     */
   public function verifyOtp(Request $request)
{
    try {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'otp'     => 'required|string|size:6',
        ]);

        $throttleKey = 'verify_otp|' . $request->user_id;
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return response()->json(['error' => 'Too many attempts. Please try again later.'], 429);
        }

        $userId = $request->user_id;

        $storedOtp = Cache::get("login_otp_{$userId}");

        if (! $storedOtp) {
            RateLimiter::hit($throttleKey, 60);
            return response()->json([
                'error' => 'OTP expired or not found'
            ], 401);
        }

        if (! hash_equals((string) $storedOtp, (string) $request->otp)) {
            RateLimiter::hit($throttleKey, 60);
            return response()->json([
                'error' => 'Invalid OTP'
            ], 401);
        }

        // OTP correct
        RateLimiter::clear($throttleKey);
        Cache::forget("login_otp_{$userId}");

        $user = User::find($userId);

        if (! $user) {
            return response()->json([
                'error' => 'User not found'
            ], 404);
        }

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'message'      => 'Login successful',
            'access_token' => $token,
            'token_type'   => 'bearer',
            'user'         => $user,
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {

        return response()->json([
            'error'   => 'Validation failed',
            'details' => $e->errors(),
        ], 422);

    } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {

        return response()->json([
            'error' => 'Could not create token'
        ], 500);

    } catch (\Throwable $e) {

        return response()->json([
            'error'   => 'Something went wrong',
            'message' => $e->getMessage(), // remove in production if needed
        ], 500);
    }
}

    /**
     * Logout
     */
    public function logout()
    {
        Auth::guard('api')->logout();
        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Get authenticated user
     */
    public function me()
    {
        return response()->json(Auth::guard('api')->user());
    }

    /**
     * Forgot Password - Step 1: Send OTP
     */
  public function forgotPassword(Request $request)
{
    try {
        $request->validate([
            'email' => 'required|email'
        ]);

        // Check if user exists
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'error' => 'No account found with this email address'
            ], 404);
        }

        if (!$user->is_active) {
            return response()->json([
                'error' => 'Your account is inactive. Please contact Super Admin.'
            ], 403);
        }

        // Generate OTP
        $otp = (string) random_int(100000, 999999);

        // Store OTP in cache (15 min)
        Cache::put("password_reset_otp_{$user->id}", $otp, now()->addMinutes(15));

        // Send OTP email
        try {
            Mail::to($user->email)->send(new OtpMail($otp));
        } catch (\Exception $mailException) {
            return response()->json([
                'error'   => 'Failed to send reset code. Please check mail settings.',
                'message' => $mailException->getMessage()
            ], 500);
        }

        return response()->json([
            'message' => 'Password reset code sent to email',
            'user_id' => $user->id
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {

        return response()->json([
            'error'   => 'Validation failed',
            'details' => $e->errors()
        ], 422);

    } catch (\Exception $e) {

        \Log::error('Forgot password failed', [
            'email' => $request->email ?? null,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'error' => 'Something went wrong. Please try again later.'
        ], 500);
    }
}

    /**
     * Forgot Password - Step 2: Reset Password with OTP
     */
     public function resetPassword(Request $request)
{
    try {
        $request->validate([
            'email'                 => 'required|email|exists:users,email',
            'otp'                   => 'required|string|size:6',
            'password'              => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'error' => 'User not found'
            ], 404);
        }

        $throttleKey = 'reset_pass|' . $user->id;
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return response()->json(['error' => 'Too many attempts. Please try again later.'], 429);
        }

        // Get OTP from cache
        $cachedOtp = Cache::get("password_reset_otp_{$user->id}");

        // Check OTP exists and matches
        if (!$cachedOtp) {
            RateLimiter::hit($throttleKey, 60);
            return response()->json([
                'error' => 'OTP expired. Please request a new one.'
            ], 422);
        }

        if (!hash_equals((string) $cachedOtp, (string) $request->otp)) {
            RateLimiter::hit($throttleKey, 60);
            return response()->json([
                'error' => 'Invalid OTP'
            ], 422);
        }

        RateLimiter::clear($throttleKey);

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        // Clear OTP after success
        Cache::forget("password_reset_otp_{$user->id}");

        return response()->json([
            'message' => 'Password has been reset successfully'
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {

        return response()->json([
            'error'   => 'Validation failed',
            'details' => $e->errors()
        ], 422);

    } catch (\Exception $e) {

        \Log::error('Password reset failed', [
            'email' => $request->email ?? null,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'error' => 'Something went wrong. Please try again later.'
        ], 500);
    }
}
}
