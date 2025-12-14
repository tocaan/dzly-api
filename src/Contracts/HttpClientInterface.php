<?php

declare(strict_types=1);

namespace Dzly\Contracts;

interface HttpClientInterface
{
    /**
     * Send a GET request.
     */
    public function get(string $endpoint, array $query = []): array;

    /**
     * Send a POST request.
     */
    public function post(string $endpoint, array $data = []): array;

    /**
     * Send a PUT request.
     */
    public function put(string $endpoint, array $data = []): array;

    /**
     * Send a DELETE request.
     */
    public function delete(string $endpoint): array;
}

