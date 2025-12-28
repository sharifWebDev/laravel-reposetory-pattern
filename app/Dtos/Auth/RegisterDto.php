<?php

namespace App\Dtos\Auth;

class RegisterDto
{
    private string $name;

    private string $email;

    private string $password;

    private string $password_confirmation;

    public function __construct(array $data)
    {
        $this->setName($data['name'] ?? '');
        $this->setEmail($data['email'] ?? '');
        $this->setPassword($data['password'] ?? '');
        $this->setPasswordConfirmation($data['password_confirmation'] ?? '');
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPasswordConfirmation(string $password_confirmation): void
    {
        $this->password_confirmation = $password_confirmation;
    }

    public function getPasswordConfirmation(): string
    {
        return $this->password_confirmation;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->getName(),
            'email' => $this->getEmail(),
            'password' => $this->getPassword(),
        ];
    }
}
