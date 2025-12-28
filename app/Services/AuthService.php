<?php

namespace App\Services;

use App\Dtos\Auth\ChangePasswordDto;
use App\Dtos\Auth\LoginDto;
use App\Dtos\Auth\OtpDto;
use App\Dtos\Auth\RegisterDto;
use App\Mail\SendOtpMail;
use App\Models\Otp;
use App\Models\User;
use App\Repositories\Contracts\OtpRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository,
        protected OtpRepositoryInterface $otpRepository
    ) {}

    /**
     * Register a new user
     */
    public function register(RegisterDto $dto): array
    {
        DB::beginTransaction();
        try {
            // Create user
            $user = $this->userRepository->create([
                'name' => $dto->getName(),
                'email' => $dto->getEmail(),
                'password' => Hash::make($dto->getPassword()),
                'email_verified_at' => null,
            ]);

            // Generate and send OTP
            $otp = $this->generateAndSendOtp($user->email, 'email_verification');

            // Create token
            $token = $user->createToken('auth_token')->plainTextToken;

            DB::commit();

            return [
                'user' => $user,
                'token' => $token,
                'otp' => config('app.env') === 'local' ? $otp : null,
            ];

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Login user
     */
    public function login(LoginDto $dto): array
    {
        $user = $this->userRepository->findByEmail($dto->getEmail());

        if (! $user || ! Hash::check($dto->getPassword(), $user->password)) {
            throw new \Exception('Invalid credentials');
        }

        // Check if email is verified
        if (! $user->email_verified_at) {
            // Resend OTP if not verified
            $this->generateAndSendOtp($user->email, 'email_verification');
            throw new \Exception('Please verify your email first. OTP has been resent.', 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * Forgot password
     */
    public function forgotPassword(string $email): string
    {
        $user = $this->userRepository->findByEmail($email);

        if (! $user) {
            throw new ModelNotFoundException('User not found');
        }

        // Generate and send OTP for password reset
        return $this->generateAndSendOtp($email, 'password_reset');
    }

    /**
     * Reset password
     */
    public function resetPassword(string $email, string $otp, string $password): bool
    {
        DB::beginTransaction();
        try {
            // Verify OTP
            $otpRecord = $this->otpRepository->findByEmailAndOtp($email, $otp, 'password_reset');

            if (! $otpRecord) {
                throw new \Exception('Invalid or expired OTP');
            }

            // Update password
            $user = $this->userRepository->findByEmail($email);
            if (! $user) {
                throw new ModelNotFoundException('User not found');
            }

            $this->userRepository->updatePassword($user->id, $password);

            // Delete used OTP
            $this->otpRepository->delete($otpRecord->id);

            // Invalidate all existing tokens
            $user->tokens()->delete();

            DB::commit();

            return true;

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Change password
     */
    public function changePassword(int $userId, ChangePasswordDto $dto): bool
    {
        $user = $this->userRepository->find($userId);

        if (! $user) {
            throw new ModelNotFoundException('User not found');
        }

        if (! Hash::check($dto->getCurrentPassword(), $user->password)) {
            throw new \Exception('Current password is incorrect');
        }

        return $this->userRepository->updatePassword($user->id, $dto->getNewPassword());
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(string $email, string $otp, string $type): bool
    {
        DB::beginTransaction();
        try {
            $otpRecord = $this->otpRepository->findByEmailAndOtp($email, $otp, $type);

            if (! $otpRecord) {
                throw new \Exception('Invalid or expired OTP');
            }

            $user = $this->userRepository->findByEmail($email);
            if (! $user) {
                throw new ModelNotFoundException('User not found');
            }

            if ($type === 'email_verification') {
                $this->userRepository->verifyEmail($user->id);
            }

            // Delete verified OTP
            $this->otpRepository->delete($otpRecord->id);

            DB::commit();

            return true;

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Resend OTP
     */
    public function resendOtp(string $email, string $type): string
    {
        $user = $this->userRepository->findByEmail($email);

        if (! $user) {
            throw new ModelNotFoundException('User not found');
        }

        // Check rate limiting
        if ($this->otpRepository->checkRecentOtp($email)) {
            throw new \Exception('Please wait before requesting a new OTP');
        }

        return $this->generateAndSendOtp($email, $type);
    }

    /**
     * Get user profile
     */
    public function getProfile(int $userId): ?User
    {
        return $this->userRepository->find($userId);
    }

    /**
     * Update user profile
     */
    public function updateProfile(int $userId, array $data): ?User
    {
        return $this->userRepository->update($userId, $data);
    }

    /**
     * Logout user
     */
    public function logout(User $user): bool
    {
        return $user->currentAccessToken()->delete();
    }

    /**
     * Generate and send OTP
     */
    private function generateAndSendOtp(string $email, string $type): string
    {
        // Delete existing OTPs for this email and type
        $this->otpRepository->deleteByEmailAndType($email, $type);

        // Generate 6-digit OTP
        $otp = rand(100000, 999999);

        // Store OTP in database
        $otpDto = new OtpDto([
            'email' => $email,
            'otp' => $otp,
            'type' => $type,
            'expires_at' => now()->addMinutes(10)->format('Y-m-d H:i:s'),
        ]);

        $this->otpRepository->create($otpDto->toArray());

        // Send OTP via email
        Mail::to($email)->send(new SendOtpMail($otp, $type));

        return $otp;
    }
}
