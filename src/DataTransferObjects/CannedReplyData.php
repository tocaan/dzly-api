<?php

declare(strict_types=1);

namespace Dzly\DataTransferObjects;

class CannedReplyData
{
    public function __construct(
        public readonly ?string $uuid = null,
        public readonly ?string $name = null,
        public readonly ?string $shortcut = null,
        public readonly ?string $message = null,
        public readonly ?array $attachments = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            uuid: $data['uuid'] ?? null,
            name: $data['name'] ?? null,
            shortcut: $data['shortcut'] ?? null,
            message: $data['message'] ?? null,
            attachments: $data['attachments'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'uuid' => $this->uuid,
            'name' => $this->name,
            'shortcut' => $this->shortcut,
            'message' => $this->message,
            'attachments' => $this->attachments,
        ], fn ($value) => $value !== null);
    }
}

