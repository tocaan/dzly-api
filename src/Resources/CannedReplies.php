<?php

declare(strict_types=1);

namespace Dzly\Resources;

use Dzly\DataTransferObjects\CannedReplyData;

class CannedReplies extends Resource
{
    protected const ENDPOINT = '/api/canned-replies';

    /**
     * Get a list of all canned replies (automated replies).
     *
     * @param array $query Optional query parameters for filtering/pagination
     * @return array
     */
    public function list(array $query = []): array
    {
        return $this->client->get(self::ENDPOINT, $query);
    }

    /**
     * Get a single canned reply by UUID.
     *
     * @param string $uuid
     * @return array
     */
    public function get(string $uuid): array
    {
        return $this->client->get(self::ENDPOINT . '/' . $uuid, []);
    }

    /**
     * Create a new canned reply.
     *
     * @param CannedReplyData|array $data
     * @return array
     */
    public function create(CannedReplyData|array $data): array
    {
        $payload = $data instanceof CannedReplyData ? $data->toArray() : $data;

        return $this->client->post(self::ENDPOINT, $payload);
    }

    /**
     * Update an existing canned reply.
     *
     * @param string $uuid
     * @param CannedReplyData|array $data
     * @return array
     */
    public function update(string $uuid, CannedReplyData|array $data): array
    {
        $payload = $data instanceof CannedReplyData ? $data->toArray() : $data;

        return $this->client->put(self::ENDPOINT . '/' . $uuid, $payload);
    }

    /**
     * Delete a canned reply.
     *
     * @param string $uuid
     * @return array
     */
    public function delete(string $uuid): array
    {
        return $this->client->delete(self::ENDPOINT . '/' . $uuid);
    }
}

