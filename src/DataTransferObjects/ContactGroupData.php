<?php

declare(strict_types=1);

namespace Dzly\DataTransferObjects;

class ContactGroupData
{
    public function __construct(
        public readonly ?string $uuid = null,
        public readonly ?string $name = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            uuid: $data['uuid'] ?? null,
            name: $data['name'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'uuid' => $this->uuid,
            'name' => $this->name,
        ], fn ($value) => $value !== null);
    }
}

