<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit;

use Dzly\DataTransferObjects\CannedReplyData;
use Dzly\Resources\CannedReplies;
use Dzly\Tests\TestCase;

class CannedRepliesTest extends TestCase
{
    public function test_list_canned_replies_returns_array(): void
    {
        $expectedResponse = [
            'data' => [
                ['uuid' => 'uuid-1', 'name' => 'Greeting', 'shortcut' => '/greet', 'message' => 'Hello!'],
                ['uuid' => 'uuid-2', 'name' => 'Goodbye', 'shortcut' => '/bye', 'message' => 'Goodbye!'],
            ],
            'meta' => ['total' => 2],
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/canned-replies', [])
            ->andReturn($expectedResponse);

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->list();

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_list_canned_replies_with_query_parameters(): void
    {
        $query = ['page' => 2, 'per_page' => 5];
        $expectedResponse = ['data' => [], 'meta' => ['total' => 0]];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/canned-replies', $query)
            ->andReturn($expectedResponse);

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->list($query);

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_get_canned_reply_by_uuid(): void
    {
        $uuid = 'test-uuid-123';
        $expectedResponse = [
            'data' => [
                'uuid' => $uuid,
                'name' => 'Greeting',
                'shortcut' => '/greet',
                'message' => 'Hello, how can I help you?',
            ],
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/canned-replies/' . $uuid, [])
            ->andReturn($expectedResponse);

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->get($uuid);

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_create_canned_reply_with_array(): void
    {
        $data = [
            'name' => 'Welcome',
            'shortcut' => '/welcome',
            'message' => 'Welcome to our service!',
        ];
        $expectedResponse = [
            'data' => array_merge(['uuid' => 'new-uuid'], $data),
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/canned-replies', $data)
            ->andReturn($expectedResponse);

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->create($data);

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_create_canned_reply_with_dto(): void
    {
        $replyData = new CannedReplyData(
            name: 'Thank You',
            shortcut: '/thanks',
            message: 'Thank you for contacting us!',
        );

        $expectedPayload = [
            'name' => 'Thank You',
            'shortcut' => '/thanks',
            'message' => 'Thank you for contacting us!',
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/canned-replies', $expectedPayload)
            ->andReturn(['data' => ['uuid' => 'new-uuid']]);

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->create($replyData);

        $this->assertArrayHasKey('data', $result);
    }

    public function test_update_canned_reply_with_array(): void
    {
        $uuid = 'test-uuid-123';
        $data = ['message' => 'Updated message'];
        $expectedResponse = [
            'data' => [
                'uuid' => $uuid,
                'message' => 'Updated message',
            ],
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('put')
            ->once()
            ->with('/api/canned-replies/' . $uuid, $data)
            ->andReturn($expectedResponse);

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->update($uuid, $data);

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_update_canned_reply_with_dto(): void
    {
        $uuid = 'test-uuid-123';
        $replyData = new CannedReplyData(
            name: 'Updated Name',
            message: 'Updated message content',
        );

        $client = $this->createMockClient();
        $client->shouldReceive('put')
            ->once()
            ->with('/api/canned-replies/' . $uuid, [
                'name' => 'Updated Name',
                'message' => 'Updated message content',
            ])
            ->andReturn(['data' => ['uuid' => $uuid]]);

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->update($uuid, $replyData);

        $this->assertArrayHasKey('data', $result);
    }

    public function test_delete_canned_reply(): void
    {
        $uuid = 'test-uuid-123';
        $expectedResponse = ['message' => 'Canned reply deleted successfully'];

        $client = $this->createMockClient();
        $client->shouldReceive('delete')
            ->once()
            ->with('/api/canned-replies/' . $uuid)
            ->andReturn($expectedResponse);

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->delete($uuid);

        $this->assertEquals($expectedResponse, $result);
    }
}

