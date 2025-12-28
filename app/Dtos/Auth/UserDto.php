<?php

namespace App\Dtos\Auth;

class UserDto implements \JsonSerializable
{
    private ?int $id;

    private string $name;

    private string $email;

    private ?string $password;

    private ?string $email_verified_at;

    private ?string $created_at;

    private ?string $updated_at;

    public function __construct(array $data)
    {
        $this->setId($data['id'] ?? null);
        $this->setName($data['name'] ?? '');
        $this->setEmail($data['email'] ?? '');
        $this->setPassword($data['password'] ?? null);
        $this->setEmailVerifiedAt($data['email_verified_at'] ?? null);
        $this->setCreatedAt($data['created_at'] ?? null);
        $this->setUpdatedAt($data['updated_at'] ?? null);
    }

    // Setters and Getters
    public function setId(?int $value): void
    {
        $this->id = $value;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setName(string $value): void
    {
        $this->name = $value;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setEmail(string $value): void
    {
        $this->email = $value;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setPassword(?string $value): void
    {
        $this->password = $value;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setEmailVerifiedAt(?string $value): void
    {
        $this->email_verified_at = $value;
    }

    public function getEmailVerifiedAt(): ?string
    {
        return $this->email_verified_at;
    }

    public function setCreatedAt(?string $value): void
    {
        $this->created_at = $value;
    }

    public function getCreatedAt(): ?string
    {
        return $this->created_at;
    }

    public function setUpdatedAt(?string $value): void
    {
        $this->updated_at = $value;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updated_at;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'name' => $this->getName(),
            'email' => $this->getEmail(),
            'email_verified_at' => $this->getEmailVerifiedAt(),
            'created_at' => $this->getCreatedAt(),
            'updated_at' => $this->getUpdatedAt(),
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    public function __toString(): string
    {
        return json_encode($this->toArray(), JSON_PRETTY_PRINT);
    }
}
