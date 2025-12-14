<?php

declare(strict_types=1);

namespace Dzly\Resources;

use Dzly\DataTransferObjects\ContactGroupData;
use Dzly\Http\ApiResponse;

class ContactGroups extends Resource
{
    private const ENDPOINT = '/api/contact-groups';

    public function list(array $query = []): ApiResponse
    {
        return $this->client->get(self::ENDPOINT, $query);
    }

    public function create(ContactGroupData|array $data): ApiResponse
    {
        $payload = $data instanceof ContactGroupData ? $data->toArray() : $data;

        return $this->client->post(self::ENDPOINT, $payload);
    }

    public function update(string $uuid, ContactGroupData|array $data): ApiResponse
    {
        $payload = $data instanceof ContactGroupData ? $data->toArray() : $data;

        return $this->client->put(self::ENDPOINT . '/' . $uuid, $payload);
    }

    public function delete(string $uuid): ApiResponse
    {
        return $this->client->delete(self::ENDPOINT . '/' . $uuid);
    }
}

