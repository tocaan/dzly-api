<?php

declare(strict_types=1);

namespace Dzly\Resources;

class Templates extends Resource
{
    protected const ENDPOINT = '/api/templates';

    /**
     * Get a list of all templates.
     *
     * @param array $query Optional query parameters for filtering/pagination
     * @return array
     */
    public function list(array $query = []): array
    {
        return $this->client->get(self::ENDPOINT, $query);
    }
}

