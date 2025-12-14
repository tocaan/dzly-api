<?php

declare(strict_types=1);

namespace Dzly\Resources;

use Dzly\DataTransferObjects\ContactGroupData;

class ContactGroups extends Resource
{
    protected const ENDPOINT = '/api/contact-groups';

    /**
     * Get a list of all contact groups.
     *
     * @param array $query Optional query parameters for filtering/pagination
     * @return array
     */
    public function list(array $query = []): array
    {
        return $this->client->get(self::ENDPOINT, $query);
    }

    /**
     * Get a single contact group by UUID.
     *
     * @param string $uuid
     * @return array
     */
    public function get(string $uuid): array
    {
        return $this->client->get(self::ENDPOINT . '/' . $uuid, []);
    }

    /**
     * Create a new contact group.
     *
     * @param ContactGroupData|array $data
     * @return array
     */
    public function create(ContactGroupData|array $data): array
    {
        $payload = $data instanceof ContactGroupData ? $data->toArray() : $data;

        return $this->client->post(self::ENDPOINT, $payload);
    }

    /**
     * Update an existing contact group.
     *
     * @param string $uuid
     * @param ContactGroupData|array $data
     * @return array
     */
    public function update(string $uuid, ContactGroupData|array $data): array
    {
        $payload = $data instanceof ContactGroupData ? $data->toArray() : $data;

        return $this->client->put(self::ENDPOINT . '/' . $uuid, $payload);
    }

    /**
     * Delete a contact group.
     *
     * @param string $uuid
     * @return array
     */
    public function delete(string $uuid): array
    {
        return $this->client->delete(self::ENDPOINT . '/' . $uuid);
    }
}

