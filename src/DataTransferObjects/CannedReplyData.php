<?php

declare(strict_types=1);

namespace Dzly\DataTransferObjects;

class CannedReplyData
{
    public function __construct(
        public readonly ?string $uuid = null,
        public readonly ?string $name = null,
        public readonly ?string $trigger = null,
        public readonly ?string $matchCriteria = null,
        public readonly ?string $responseType = null,
        public readonly ?string $response = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            uuid: $data['uuid'] ?? null,
            name: $data['name'] ?? null,
            trigger: $data['trigger'] ?? null,
            matchCriteria: $data['match_criteria'] ?? null,
            responseType: $data['response_type'] ?? null,
            response: $data['response'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'uuid' => $this->uuid,
            'name' => $this->name,
            'trigger' => $this->trigger,
            'match_criteria' => $this->matchCriteria,
            'response_type' => $this->responseType,
            'response' => $this->response,
        ], fn ($value) => $value !== null);
    }
}

