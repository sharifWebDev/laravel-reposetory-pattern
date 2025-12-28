<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Dtos\Auth\ChangePasswordDto;
use App\Dtos\Auth\LoginDto;
use App\Dtos\Auth\RegisterDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\ChangePasswordRequest;
use App\Http\Requests\Api\V1\Auth\ForgotPasswordRequest;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Http\Requests\Api\V1\Auth\RegisterRequest;
use App\Http\Requests\Api\V1\Auth\ResendOtpRequest;
use App\Http\Requests\Api\V1\Auth\ResetPasswordRequest;
use App\Http\Requests\Api\V1\Auth\UpdateProfileRequest;
use App\Http\Requests\Api\V1\Auth\VerifyOtpRequest;
use App\Services\AuthService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    /**
     * Register a new user
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $dto = new RegisterDto($request->validated());
            $result = $this->authService->register($dto);

            return success('Registration successful. Please verify your email with OTP.', $result);

        } catch (Exception $e) {
            Log::error('Registration failed: '.$e->getMessage());

            return error($e->getMessage());
        }
    }

    /**
     * Login user
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $dto = new LoginDto($request->validated());
            $result = $this->authService->login($dto);

            return success('Login successful.', $result);

        } catch (Exception $e) {
            Log::error('Login failed: '.$e->getMessage());
            $statusCode = $e->getCode() ?: 401;

            return error($e->getMessage(), $statusCode);
        }
    }

    /**
     * Logout user
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $this->authService->logout($request->user());

            return success('Logged out successfully.');
        } catch (Exception $e) {
            Log::error('Logout failed: '.$e->getMessage());

            return error('Logout failed. Please try again.');
        }
    }

    /**
     * Forgot password
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        try {
            $otp = $this->authService->forgotPassword($request->email);

            return success('OTP sent to your email for password reset.', [
                'otp' => config('app.env') === 'local' ? $otp : null,
            ]);

        } catch (Exception $e) {
            Log::error('Forgot password failed: '.$e->getMessage());

            return error($e->getMessage());
        }
    }

    /**
     * Reset password
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        try {
            $this->authService->resetPassword(
                $request->email,
                $request->otp,
                $request->password
            );

            return success('Password reset successful. Please login with new password.');

        } catch (Exception $e) {
            Log::error('Reset password failed: '.$e->getMessage());

            return error($e->getMessage());
        }
    }

    /**
     * Change password
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        try {
            $dto = new ChangePasswordDto($request->validated());
            $this->authService->changePassword($request->user()->id, $dto);

            return success('Password changed successfully.');

        } catch (Exception $e) {
            Log::error('Change password failed: '.$e->getMessage());

            return error($e->getMessage());
        }
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(VerifyOtpRequest $request): JsonResponse
    {
        try {
            $type = $request->type ?? 'email_verification';
            $this->authService->verifyOtp(
                $request->email,
                $request->otp,
                $type
            );

            $message = $type === 'email_verification'
                ? 'Email verified successfully.'
                : 'OTP verified successfully.';

            return success($message);

        } catch (Exception $e) {
            Log::error('OTP verification failed: '.$e->getMessage());

            return error($e->getMessage());
        }
    }

    /**
     * Resend OTP
     */
    public function resendOtp(ResendOtpRequest $request): JsonResponse
    {
        try {
            $type = $request->type ?? 'email_verification';
            $otp = $this->authService->resendOtp($request->email, $type);

            return success('OTP resent successfully.', [
                'otp' => config('app.env') === 'local' ? $otp : null,
            ]);

        } catch (Exception $e) {
            Log::error('Resend OTP failed: '.$e->getMessage());

            return error($e->getMessage());
        }
    }

    /**
     * Get my account/profile
     */
    public function myAccount(Request $request): JsonResponse
    {
        try {
            $user = $this->authService->getProfile($request->user()->id);

            return success('Profile retrieved successfully.', [
                'user' => $user,
            ]);
        } catch (Exception $e) {
            Log::error('Get profile failed: '.$e->getMessage());

            return error('Failed to retrieve profile.');
        }
    }

    /**
     * Update profile
     */
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        try {
            $user = $this->authService->updateProfile(
                $request->user()->id,
                $request->validated()
            );

            return success('Profile updated successfully.', [
                'user' => $user,
            ]);

        } catch (Exception $e) {
            Log::error('Update profile failed: '.$e->getMessage());

            return error($e->getMessage());
        }
    }
}
