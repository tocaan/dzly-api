<?php

declare(strict_types=1);

namespace Dzly\Resources;

use Dzly\DataTransferObjects\CannedReplyData;
use Dzly\Http\ApiResponse;

class CannedReplies extends Resource
{
    private const ENDPOINT = '/api/canned-replies';

    public function list(array $query = []): ApiResponse
    {
        return $this->client->get(self::ENDPOINT, $query);
    }

    public function create(CannedReplyData|array $data): ApiResponse
    {
        $payload = $data instanceof CannedReplyData ? $data->toArray() : $data;

        return $this->client->post(self::ENDPOINT, $payload);
    }

    public function update(string $uuid, CannedReplyData|array $data): ApiResponse
    {
        $payload = $data instanceof CannedReplyData ? $data->toArray() : $data;

        return $this->client->put(self::ENDPOINT . '/' . $uuid, $payload);
    }

    public function delete(string $uuid): ApiResponse
    {
        return $this->client->delete(self::ENDPOINT . '/' . $uuid);
    }
}

