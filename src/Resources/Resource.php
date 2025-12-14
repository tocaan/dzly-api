<?php

declare(strict_types=1);

namespace Dzly\Resources;

use Dzly\Contracts\HttpClientInterface;

abstract class Resource
{
    protected HttpClientInterface $client;

    public function __construct(HttpClientInterface $client)
    {
        $this->client = $client;
    }
}

