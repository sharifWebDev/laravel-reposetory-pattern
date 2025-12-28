<?php

namespace App\Dtos;

class ProductBrandDto implements \JsonSerializable
{
    private int $id;

    private string $name;

    private ?string $slug;

    private string $code;

    private ?int $supplier_id;

    private ?float $sequence;

    private ?string $image;

    private ?string $release_date;

    private ?string $release_time;

    private bool $is_active;

    private int $created_by;

    private ?int $updated_by;

    private string $created_at;

    private ?string $updated_at;

    public function __construct(array $data)
    {
        $this->setId($data['id'] ?? null);
        $this->setName($data['name'] ?? null);
        $this->setSlug($data['slug'] ?? null);
        $this->setCode($data['code'] ?? null);
        $this->setSupplierId($data['supplier_id'] ?? null);
        $this->setSequence($data['sequence'] ?? null);
        $this->setImage($data['image'] ?? null);
        $this->setReleaseDate($data['release_date'] ?? null);
        $this->setReleaseTime($data['release_time'] ?? null);
        $this->setIsActive($data['is_active'] ?? null);
        $this->setCreatedBy($data['created_by'] ?? null);
        $this->setUpdatedBy($data['updated_by'] ?? null);
        $this->setCreatedAt($data['created_at'] ?? null);
        $this->setUpdatedAt($data['updated_at'] ?? null);
    }

    public function setId(int $value): void
    {
        $this->id = $value;
    }

    public function getId(): int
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

    public function setSlug(?string $value): void
    {
        $this->slug = $value;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setCode(string $value): void
    {
        $this->code = $value;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function setSupplierId(?int $value): void
    {
        $this->supplier_id = $value;
    }

    public function getSupplierId(): ?int
    {
        return $this->supplier_id;
    }

    public function setSequence(?float $value): void
    {
        $this->sequence = $value;
    }

    public function getSequence(): ?float
    {
        return $this->sequence;
    }

    public function setImage(?string $value): void
    {
        $this->image = $value;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setReleaseDate(?string $value): void
    {
        $this->release_date = $value;
    }

    public function getReleaseDate(): ?string
    {
        return $this->release_date;
    }

    public function setReleaseTime(?string $value): void
    {
        $this->release_time = $value;
    }

    public function getReleaseTime(): ?string
    {
        return $this->release_time;
    }

    public function setIsActive(bool $value): void
    {
        $this->is_active = $value;
    }

    public function getIsActive(): bool
    {
        return $this->is_active;
    }

    public function setCreatedBy(int $value): void
    {
        $this->created_by = $value;
    }

    public function getCreatedBy(): int
    {
        return $this->created_by;
    }

    public function setUpdatedBy(?int $value): void
    {
        $this->updated_by = $value;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function setCreatedAt(string $value): void
    {
        $this->created_at = $value;
    }

    public function getCreatedAt(): ?string
    {
        if ($this->created_at instanceof \DateTimeInterface) {
            return $this->created_at->format('Y-m-d H:i:s');
        }

        if (is_string($this->created_at)) {
            $timestamp = strtotime($this->created_at);
            if ($timestamp !== false) {
                return date('Y-m-d H:i:s', $timestamp);
            }
        }

        return null;
    }

    public function setUpdatedAt(?string $value): void
    {
        $this->updated_at = $value;
    }

    public function getUpdatedAt(): ?string
    {
        if ($this->updated_at instanceof \DateTimeInterface) {
            return $this->updated_at->format('Y-m-d H:i:s');
        }

        if (is_string($this->updated_at)) {
            $timestamp = strtotime($this->updated_at);
            if ($timestamp !== false) {
                return date('Y-m-d H:i:s', $timestamp);
            }
        }

        return null;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'name' => $this->getName(),
            'slug' => $this->getSlug(),
            'code' => $this->getCode(),
            'supplier_id' => $this->getSupplierId(),
            'sequence' => $this->getSequence(),
            'image' => $this->getImage(),
            'release date' => $this->getReleaseDate(),
            'release time' => $this->getReleaseTime(),
            'is_active' => $this->getIsActive(),
            'created_by' => $this->getCreatedBy(),
            'updated_by' => $this->getUpdatedBy(),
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
