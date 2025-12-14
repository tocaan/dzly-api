<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit;

use Dzly\Http\ApiResponse;
use Dzly\Resources\Templates;
use Dzly\Tests\TestCase;

class TemplatesTest extends TestCase
{
    public function test_list_templates(): void
    {
        $responseData = [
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
            ->andReturn(ApiResponse::success($responseData));

        $templates = new Templates($client);
        $result = $templates->list();

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals(2, $result->total());
    }

    public function test_list_templates_with_query_parameters(): void
    {
        $query = ['page' => 1, 'per_page' => 10, 'status' => 'approved'];
        $responseData = ['data' => [], 'meta' => ['total' => 0]];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/templates', $query)
            ->andReturn(ApiResponse::success($responseData));

        $templates = new Templates($client);
        $result = $templates->list($query);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertTrue($result->isEmpty());
    }
}
