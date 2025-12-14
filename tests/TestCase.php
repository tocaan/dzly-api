<?php

declare(strict_types=1);

namespace Dzly\Tests;

use Dzly\Contracts\HttpClientInterface;
use Mockery;
use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Create a mock HTTP client.
     */
    protected function createMockClient(): HttpClientInterface|Mockery\MockInterface
    {
        return Mockery::mock(HttpClientInterface::class);
    }
}

