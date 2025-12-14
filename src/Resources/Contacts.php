<?php

declare(strict_types=1);

namespace Dzly\Resources;

use Dzly\DataTransferObjects\ContactData;
use Dzly\Http\ApiResponse;

class Contacts extends Resource
{
    private const ENDPOINT = '/api/contacts';

    /**
     * List all contacts
     */
    public function list(array $query = []): ApiResponse
    {
        return $this->client->get(self::ENDPOINT, $query);
    }

    /**
     * Create a new contact
     */
    public function create(ContactData|array $data): ApiResponse
    {
        $payload = $data instanceof ContactData ? $data->toArray() : $data;

        return $this->client->post(self::ENDPOINT, $payload);
    }

    /**
     * Delete a contact
     */
    public function delete(string $uuid): ApiResponse
    {
        return $this->client->delete(self::ENDPOINT . '/' . $uuid);
    }
}

