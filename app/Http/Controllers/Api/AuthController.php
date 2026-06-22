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
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Requests\Api\Auth\ResendOtpRequest;
use App\Http\Requests\Api\Auth\VerifyOtpRequest;
use App\Http\Requests\Api\Auth\ForgotPasswordRequest;
use App\Http\Requests\Api\Auth\ResetPasswordRequest;

class AuthController extends Controller
{
    /**
     * Step 1: Login with credentials and send OTP
     */
    public function login(LoginRequest $request)
    {
        try {
            $validated = $request->validated();
            
            $throttleKey = 'login|' . $request->ip();
            if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Too many login attempts. Please try again later.'
                ], 429);
            }

            $user = User::where('email', $validated['email'])->first();

            if (!$user) {
                Hash::check($validated['password'], '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
                RateLimiter::hit($throttleKey, 60);
                return response()->json([
                    'status'  => false,
                    'message' => 'Invalid credentials'
                ], 401);
            }

            if (!Hash::check($validated['password'], $user->password)) {
                RateLimiter::hit($throttleKey, 60);
                return response()->json([
                    'status'  => false,
                    'message' => 'Invalid credentials'
                ], 401);
            }

            RateLimiter::clear($throttleKey);

            if (!$user->is_active) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Your account is currently inactive. Please reach out to the Management Team for support.'
                ], 403);
            }

            // Generate OTP
            $otp = (string) random_int(100000, 999999);

            Cache::put("login_otp_{$user->id}", $otp, now()->addMinutes(10));

            try {
                Mail::to($user->email)->send(new OtpMail($otp));
            } catch (\Exception $mailException) {
                \Log::error('Mail exception', ['error' => $mailException->getMessage()]);
                return response()->json([
                    'status'  => false,
                    'message' => 'Failed to send OTP. Please check mail settings.'
                ], 500);
            }

            return response()->json([
                'status'  => true,
                'message' => 'OTP sent to your email',
                'data'    => [
                    'user_id' => $user->id
                ]
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Login failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }

    /**
     * Resend Login OTP
     */
    public function resendOtp(ResendOtpRequest $request)
    {
        try {
            $validated = $request->validated();

            $user = User::find($validated['user_id']);
            $otp = (string) random_int(100000, 999999);
            Cache::put("login_otp_{$user->id}", $otp, now()->addMinutes(10));

            Mail::to($user->email)->send(new OtpMail($otp));

            return response()->json([
                'status'  => true,
                'message' => 'New verification code sent'
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Resend OTP failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }

    /**
     * Step 2: Verify OTP and return JWT token
     */
    public function verifyOtp(VerifyOtpRequest $request)
    {
        try {
            $validated = $request->validated();
            $userId = $validated['user_id'];

            $throttleKey = 'verify_otp|' . $userId;
            if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Too many attempts. Please try again later.'
                ], 429);
            }

            $storedOtp = Cache::get("login_otp_{$userId}");

            if (!$storedOtp) {
                RateLimiter::hit($throttleKey, 60);
                return response()->json([
                    'status'  => false,
                    'message' => 'OTP expired or not found'
                ], 401);
            }

            if (!hash_equals((string) $storedOtp, (string) $validated['otp'])) {
                RateLimiter::hit($throttleKey, 60);
                return response()->json([
                    'status'  => false,
                    'message' => 'Invalid OTP'
                ], 401);
            }

            RateLimiter::clear($throttleKey);
            Cache::forget("login_otp_{$userId}");

            $user = User::find($userId);

            if (!$user) {
                return response()->json([
                    'status'  => false,
                    'message' => 'User not found'
                ], 404);
            }

            $token = JWTAuth::fromUser($user);

            return response()->json([
                'status'  => true,
                'message' => 'Login successful',
                'data'    => [
                    'access_token' => $token,
                    'token_type'   => 'bearer',
                    'user'         => [
                        'id'    => $user->id,
                        'name'  => $user->name,
                        'email' => $user->email,
                        'role'  => $user->getRoleNames()->first() ?? 'User',
                    ]
                ]
            ], 200);

        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            \Log::error('JWT Token creation failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Could not create token'
            ], 500);
        } catch (\Exception $e) {
            \Log::error('Verify OTP failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }

    /**
     * Refresh JWT Token
     */
    public function refresh()
    {
        try {
            $token = auth('api')->refresh();
            return response()->json([
                'status' => true,
                'token' => $token,
                'refresh_token' => $token,
                'message' => 'Token refreshed successfully.',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Token cannot be refreshed: ' . $e->getMessage()
            ], 401);
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        try {
            auth('api')->logout();
            return response()->json([
                'status'  => true,
                'message' => 'Successfully logged out'
            ], 200);
        } catch (\Exception $e) {
            \Log::error('Logout failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }

    /**
     * Get authenticated user
     */
    public function me()
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();
            if ($user) {
                $user->load(['student', 'faculty', 'school']);
            }
            return response()->json([
                'status'  => true,
                'message' => 'Fetched successfully.',
                'data'    => $user
            ], 200);
        } catch (\Exception $e) {
            \Log::error('Me failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }

    /**
     * Get unified profile data for mobile app
     */
    public function profile()
    {
        try {
            /** @var \App\Models\User|null $user */
            $user = auth('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated.'
                ], 401);
            }

            $user->load(['student.school', 'faculty.school', 'school']);
            $role = clone $user;
            $roleName = $role->getRoleNames()->first() ?? 'User';
            $roleLower = strtolower($roleName);

            $profile = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $roleName,
                'is_active' => $user->is_active,
            ];

            if ($roleLower === 'student' && $user->student) {
                $profile['phone'] = $user->student->mobile_number ?? $user->phone;
                $profile['organization'] = $user->student->school->name ?? '';
                $profile['institute_type'] = $user->student->institute ?? '';
                $profile['avatar'] = $user->student->image ?? $user->avatar;
            } elseif ($roleLower === 'faculty' && $user->faculty) {
                $profile['phone'] = $user->faculty->mobile ?? $user->phone;
                $profile['organization'] = $user->faculty->school->name ?? '';
                $profile['institute_type'] = $user->faculty->institute ?? '';
                $profile['avatar'] = $user->faculty->image ?? $user->avatar;
            } else {
                // Principals, Coordinators, Admins, etc.
                $profile['phone'] = $user->phone;
                $profile['organization'] = $user->school->name ?? '';
                $profile['institute_type'] = $user->institute ?? '';
                $profile['avatar'] = $user->avatar;
            }

            return response()->json([
                'status'  => true,
                'message' => 'Profile fetched successfully.',
                'data'    => $profile
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Profile fetch failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.'
            ], 500);
        }
    }

    /**
     * Forgot Password - Step 1: Send OTP
     */
    public function forgotPassword(ForgotPasswordRequest $request)
    {
        try {
            $validated = $request->validated();

            $user = User::where('email', $validated['email'])->first();

            if (!$user) {
                return response()->json([
                    'status'  => false,
                    'message' => 'No account found with this email address'
                ], 404);
            }

            if (!$user->is_active) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Your account is inactive. Please contact Super Admin.'
                ], 403);
            }

            $otp = (string) random_int(100000, 999999);
            Cache::put("password_reset_otp_{$user->id}", $otp, now()->addMinutes(15));

            try {
                Mail::to($user->email)->send(new OtpMail($otp));
            } catch (\Exception $mailException) {
                \Log::error('Forgot password mail failed', ['error' => $mailException->getMessage()]);
                return response()->json([
                    'status'  => false,
                    'message' => 'Failed to send reset code. Please check mail settings.'
                ], 500);
            }

            return response()->json([
                'status'  => true,
                'message' => 'Password reset code sent to email',
                'data'    => [
                    'user_id' => $user->id
                ]
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Forgot password failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again later.'
            ], 500);
        }
    }

    /**
     * Forgot Password - Step 2: Reset Password with OTP
     */
    public function resetPassword(ResetPasswordRequest $request)
    {
        try {
            $validated = $request->validated();

            $user = User::where('email', $validated['email'])->first();

            if (!$user) {
                return response()->json([
                    'status'  => false,
                    'message' => 'User not found'
                ], 404);
            }

            $throttleKey = 'reset_pass|' . $user->id;
            if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Too many attempts. Please try again later.'
                ], 429);
            }

            $cachedOtp = Cache::get("password_reset_otp_{$user->id}");

            if (!$cachedOtp) {
                RateLimiter::hit($throttleKey, 60);
                return response()->json([
                    'status'  => false,
                    'message' => 'OTP expired. Please request a new one.'
                ], 422);
            }

            if (!hash_equals((string) $cachedOtp, (string) $validated['otp'])) {
                RateLimiter::hit($throttleKey, 60);
                return response()->json([
                    'status'  => false,
                    'message' => 'Invalid OTP'
                ], 422);
            }

            RateLimiter::clear($throttleKey);

            $user->password = Hash::make($validated['password']);
            $user->save();

            Cache::forget("password_reset_otp_{$user->id}");

            return response()->json([
                'status'  => true,
                'message' => 'Password has been reset successfully',
                'data'    => null
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Password reset failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again later.'
            ], 500);
        }
    }
}

