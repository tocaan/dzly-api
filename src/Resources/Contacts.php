<?php

declare(strict_types=1);

namespace Dzly\Resources;

use Dzly\DataTransferObjects\ContactData;

class Contacts extends Resource
{
    protected const ENDPOINT = '/api/contacts';

    /**
     * Get a list of all contacts.
     *
     * @param array $query Optional query parameters for filtering/pagination
     * @return array
     */
    public function list(array $query = []): array
    {
        return $this->client->get(self::ENDPOINT, $query);
    }

    /**
     * Get a single contact by UUID.
     *
     * @param string $uuid
     * @return array
     */
    public function get(string $uuid): array
    {
        return $this->client->get(self::ENDPOINT . '/' . $uuid, []);
    }

    /**
     * Create a new contact.
     *
     * @param ContactData|array $data
     * @return array
     */
    public function create(ContactData|array $data): array
    {
        $payload = $data instanceof ContactData ? $data->toArray() : $data;

        return $this->client->post(self::ENDPOINT, $payload);
    }

    /**
     * Update an existing contact.
     *
     * @param string $uuid
     * @param ContactData|array $data
     * @return array
     */
    public function update(string $uuid, ContactData|array $data): array
    {
        $payload = $data instanceof ContactData ? $data->toArray() : $data;

        return $this->client->put(self::ENDPOINT . '/' . $uuid, $payload);
    }

    /**
     * Delete a contact.
     *
     * @param string $uuid
     * @return array
     */
    public function delete(string $uuid): array
    {
        return $this->client->delete(self::ENDPOINT . '/' . $uuid);
    }
}

