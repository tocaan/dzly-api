<?php

declare(strict_types=1);

namespace Dzly\DataTransferObjects;

class MessageData
{
    public function __construct(
        public readonly string $phone,
        public readonly string $message,
        public readonly ?string $header = null,
        public readonly ?string $footer = null,
        public readonly ?array $buttons = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            phone: $data['phone'],
            message: $data['message'],
            header: $data['header'] ?? null,
            footer: $data['footer'] ?? null,
            buttons: $data['buttons'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'phone' => $this->phone,
            'message' => $this->message,
            'header' => $this->header,
            'footer' => $this->footer,
            'buttons' => $this->buttons,
        ], fn ($value) => $value !== null);
    }
}

