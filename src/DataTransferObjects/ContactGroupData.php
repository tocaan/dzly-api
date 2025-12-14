<?php

declare(strict_types=1);

namespace Dzly\DataTransferObjects;

class ContactGroupData
{
    public function __construct(
        public readonly ?string $uuid = null,
        public readonly ?string $name = null,
        public readonly ?string $description = null,
        public readonly ?int $contactsCount = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            uuid: $data['uuid'] ?? null,
            name: $data['name'] ?? null,
            description: $data['description'] ?? null,
            contactsCount: $data['contacts_count'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'uuid' => $this->uuid,
            'name' => $this->name,
            'description' => $this->description,
        ], fn ($value) => $value !== null);
    }
}

