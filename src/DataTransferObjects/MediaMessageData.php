<?php

declare(strict_types=1);

namespace Dzly\DataTransferObjects;

class MediaMessageData
{
    public function __construct(
        public readonly string $phone,
        public readonly string $mediaType,
        public readonly string $mediaUrl,
        public readonly ?string $caption = null,
        public readonly ?string $fileName = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            phone: $data['phone'],
            mediaType: $data['media_type'],
            mediaUrl: $data['media_url'],
            caption: $data['caption'] ?? null,
            fileName: $data['file_name'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'phone' => $this->phone,
            'media_type' => $this->mediaType,
            'media_url' => $this->mediaUrl,
            'caption' => $this->caption,
            'file_name' => $this->fileName,
        ], fn ($value) => $value !== null);
    }
}

