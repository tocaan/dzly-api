<?php

declare(strict_types=1);

namespace Dzly\DataTransferObjects;

class ContactData
{
    public function __construct(
        public readonly ?string $uuid = null,
        public readonly ?string $name = null,
        public readonly ?string $phone = null,
        public readonly ?string $email = null,
        public readonly ?string $company = null,
        public readonly ?string $address = null,
        public readonly ?string $notes = null,
        public readonly ?array $groups = null,
        public readonly ?array $customFields = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            uuid: $data['uuid'] ?? null,
            name: $data['name'] ?? null,
            phone: $data['phone'] ?? null,
            email: $data['email'] ?? null,
            company: $data['company'] ?? null,
            address: $data['address'] ?? null,
            notes: $data['notes'] ?? null,
            groups: $data['groups'] ?? null,
            customFields: $data['custom_fields'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'uuid' => $this->uuid,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'company' => $this->company,
            'address' => $this->address,
            'notes' => $this->notes,
            'groups' => $this->groups,
            'custom_fields' => $this->customFields,
        ], fn ($value) => $value !== null);
    }
}

