<?php

namespace App\Dtos\Auth;

class OtpDto
{
    private string $email;

    private string $otp;

    private string $type;

    private string $expires_at;

    public function __construct(array $data)
    {
        $this->setEmail($data['email'] ?? '');
        $this->setOtp($data['otp'] ?? '');
        $this->setType($data['type'] ?? 'email_verification');
        $this->setExpiresAt($data['expires_at'] ?? '');
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setOtp(string $otp): void
    {
        $this->otp = $otp;
    }

    public function getOtp(): string
    {
        return $this->otp;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setExpiresAt(string $expires_at): void
    {
        $this->expires_at = $expires_at;
    }

    public function getExpiresAt(): string
    {
        return $this->expires_at;
    }

    public function toArray(): array
    {
        return [
            'email' => $this->getEmail(),
            'otp' => $this->getOtp(),
            'type' => $this->getType(),
            'expires_at' => $this->getExpiresAt(),
        ];
    }
}
