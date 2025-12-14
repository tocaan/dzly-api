<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit;

use Dzly\Resources\Templates;
use Dzly\Tests\TestCase;

class TemplatesTest extends TestCase
{
    public function test_list_templates_returns_array(): void
    {
        $expectedResponse = [
            'data' => [
                ['id' => 'template-1', 'name' => 'welcome_message', 'status' => 'approved'],
                ['id' => 'template-2', 'name' => 'order_confirmation', 'status' => 'approved'],
            ],
            'meta' => ['total' => 2],
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/templates', [])
            ->andReturn($expectedResponse);

        $templates = new Templates($client);
        $result = $templates->list();

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_list_templates_with_query_parameters(): void
    {
        $query = ['page' => 1, 'per_page' => 10, 'status' => 'approved'];
        $expectedResponse = ['data' => [], 'meta' => ['total' => 0]];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/templates', $query)
            ->andReturn($expectedResponse);

        $templates = new Templates($client);
        $result = $templates->list($query);

        $this->assertEquals($expectedResponse, $result);
    }
}

