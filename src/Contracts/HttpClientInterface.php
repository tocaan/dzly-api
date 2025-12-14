<?php

declare(strict_types=1);

namespace Dzly\Contracts;

use Dzly\Http\ApiResponse;

interface HttpClientInterface
{
    /**
     * Send a GET request.
     */
    public function get(string $endpoint, array $query = []): ApiResponse;

    /**
     * Send a POST request.
     */
    public function post(string $endpoint, array $data = []): ApiResponse;

    /**
     * Send a PUT request.
     */
    public function put(string $endpoint, array $data = []): ApiResponse;

    /**
     * Send a DELETE request.
     */
    public function delete(string $endpoint): ApiResponse;
}

