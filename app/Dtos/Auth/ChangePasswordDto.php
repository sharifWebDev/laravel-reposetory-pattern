<?php

namespace App\Dtos\Auth;

class ChangePasswordDto
{
    private string $current_password;

    private string $new_password;

    private string $new_password_confirmation;

    public function __construct(array $data)
    {
        $this->setCurrentPassword($data['current_password'] ?? '');
        $this->setNewPassword($data['new_password'] ?? '');
        $this->setNewPasswordConfirmation($data['new_password_confirmation'] ?? '');
    }

    public function setCurrentPassword(string $current_password): void
    {
        $this->current_password = $current_password;
    }

    public function getCurrentPassword(): string
    {
        return $this->current_password;
    }

    public function setNewPassword(string $new_password): void
    {
        $this->new_password = $new_password;
    }

    public function getNewPassword(): string
    {
        return $this->new_password;
    }

    public function setNewPasswordConfirmation(string $new_password_confirmation): void
    {
        $this->new_password_confirmation = $new_password_confirmation;
    }

    public function getNewPasswordConfirmation(): string
    {
        return $this->new_password_confirmation;
    }

    public function toArray(): array
    {
        return [
            'current_password' => $this->getCurrentPassword(),
            'new_password' => $this->getNewPassword(),
        ];
    }
}
