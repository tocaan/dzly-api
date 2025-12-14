<?php

declare(strict_types=1);

namespace Dzly\DataTransferObjects;

class ContactData
{
    public function __construct(
        public readonly ?string $uuid = null,
        public readonly ?string $firstName = null,
        public readonly ?string $lastName = null,
        public readonly ?string $email = null,
        public readonly ?string $phone = null,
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
            firstName: $data['first_name'] ?? null,
            lastName: $data['last_name'] ?? null,
            email: $data['email'] ?? null,
            phone: $data['phone'] ?? null,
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
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->company,
            'address' => $this->address,
            'notes' => $this->notes,
            'groups' => $this->groups,
            'custom_fields' => $this->customFields,
        ], fn ($value) => $value !== null);
    }
}

