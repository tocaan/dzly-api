<?php

declare(strict_types=1);

namespace Dzly\DataTransferObjects;

class MessageData
{
    public function __construct(
        public readonly string $phone,
        public readonly string $message,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            phone: $data['phone'],
            message: $data['message'],
        );
    }

    public function toArray(): array
    {
        return [
            'phone' => $this->phone,
            'message' => $this->message,
        ];
    }
}

