<?php

declare(strict_types=1);

namespace Dzly\DataTransferObjects;

class TemplateMessageData
{
    public function __construct(
        public readonly string $phone,
        public readonly array $template,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            phone: $data['phone'],
            template: $data['template'],
        );
    }

    public function toArray(): array
    {
        return [
            'phone' => $this->phone,
            'template' => $this->template,
        ];
    }

    /**
     * Create a template with common structure.
     */
    public static function create(
        string $phone,
        string $templateName,
        string $languageCode = 'en',
        array $components = []
    ): self {
        return new self(
            phone: $phone,
            template: [
                'name' => $templateName,
                'language' => [
                    'code' => $languageCode,
                ],
                'components' => $components,
            ]
        );
    }
}

