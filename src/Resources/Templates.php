<?php

declare(strict_types=1);

namespace Dzly\Resources;

use Dzly\Http\ApiResponse;

class Templates extends Resource
{
    private const ENDPOINT = '/api/templates';

    public function list(array $query = []): ApiResponse
    {
        return $this->client->get(self::ENDPOINT, $query);
    }
}

