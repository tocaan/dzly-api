<?php

declare(strict_types=1);

namespace Dzly\Http;

class ApiResponse
{
    public function __construct(
        private readonly int $statusCode,
        private readonly string $message,
        private readonly array $data = [],
        private readonly array $errors = [],
        private readonly array $meta = [],
        private readonly array $links = [],
        private readonly ?string $id = null,
        private readonly array $raw = [],
    ) {}

    /**
     * Create from successful response
     */
    public static function success(array $response): self
    {
        return new self(
            statusCode: $response['statusCode'] ?? 200,
            message: $response['message'] ?? 'Success',
            data: $response['data'] ?? [],
            errors: [],
            meta: $response['meta'] ?? [],
            links: $response['links'] ?? [],
            id: $response['id'] ?? $response['uuid'] ?? null,
            raw: $response,
        );
    }

    /**
     * Create from validation error response
     * {"statusCode": 400, "message": "...", "errors": {...}}
     */
    public static function validationError(array $response): self
    {
        return new self(
            statusCode: $response['statusCode'] ?? 400,
            message: $response['message'] ?? 'Validation failed.',
            data: [],
            errors: $response['errors'] ?? [],
            meta: [],
            links: [],
            id: null,
            raw: $response,
        );
    }

    /**
     * Create from authentication error response
     * {"error": "Unauthorized. Bearer Token is missing."}
     */
    public static function authError(array $response): self
    {
        return new self(
            statusCode: 401,
            message: $response['error'] ?? $response['message'] ?? 'Unauthorized.',
            data: [],
            errors: [],
            meta: [],
            links: [],
            id: null,
            raw: $response,
        );
    }

    /**
     * Create from not found error response
     */
    public static function notFoundError(array $response): self
    {
        return new self(
            statusCode: 404,
            message: $response['message'] ?? $response['error'] ?? 'Not found.',
            data: [],
            errors: [],
            meta: [],
            links: [],
            id: null,
            raw: $response,
        );
    }

    /**
     * Create from generic error response
     */
    public static function error(int $statusCode, array $response): self
    {
        return new self(
            statusCode: $statusCode,
            message: $response['message'] ?? $response['error'] ?? 'Error occurred.',
            data: [],
            errors: $response['errors'] ?? [],
            meta: [],
            links: [],
            id: null,
            raw: $response,
        );
    }

    // ========================================
    // Status
    // ========================================

    public function statusCode(): int
    {
        return $this->statusCode;
    }

    public function message(): string
    {
        return $this->message;
    }

    public function successful(): bool
    {
        return $this->statusCode >= 200 && $this->statusCode < 300 && $this->get('data.success', true);
    }

    public function failed(): bool
    {
        return !$this->successful();
    }

    // ========================================
    // Data Access
    // ========================================

    public function data(): array
    {
        return $this->data;
    }

    public function id(): ?string
    {
        return $this->id;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return data_get($this->raw, $key, $default);
    }

    public function toArray(): array
    {
        return $this->raw;
    }

    // ========================================
    // Errors
    // ========================================

    public function errors(): array
    {
        return $this->errors;
    }

    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }

    public function getFieldErrors(string $field): array
    {
        return $this->errors[$field] ?? [];
    }

    public function getFirstError(?string $field = null): ?string
    {
        if ($field !== null) {
            $errors = $this->getFieldErrors($field);
            return $errors[0] ?? null;
        }

        foreach ($this->errors as $fieldErrors) {
            if (!empty($fieldErrors)) {
                return is_array($fieldErrors) ? $fieldErrors[0] : $fieldErrors;
            }
        }

        return null;
    }

    // ========================================
    // Pagination
    // ========================================

    public function meta(): array
    {
        return $this->meta;
    }

    public function links(): array
    {
        return $this->links;
    }

    public function total(): int
    {
        return $this->meta['total'] ?? count($this->data);
    }

    public function currentPage(): int
    {
        return $this->meta['current_page'] ?? 1;
    }

    public function lastPage(): int
    {
        return $this->meta['last_page'] ?? 1;
    }

    public function perPage(): int
    {
        return $this->meta['per_page'] ?? 10;
    }

    public function hasMorePages(): bool
    {
        return $this->currentPage() < $this->lastPage();
    }

    public function nextPageUrl(): ?string
    {
        return $this->links['next'] ?? null;
    }

    public function previousPageUrl(): ?string
    {
        return $this->links['prev'] ?? null;
    }

    // ========================================
    // Collection
    // ========================================

    public function isEmpty(): bool
    {
        return empty($this->data);
    }

    public function isNotEmpty(): bool
    {
        return !$this->isEmpty();
    }

    public function count(): int
    {
        return count($this->data);
    }
}


