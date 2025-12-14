<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit;

use Dzly\DataTransferObjects\CannedReplyData;
use Dzly\Http\ApiResponse;
use Dzly\Resources\CannedReplies;
use Dzly\Tests\TestCase;

class CannedRepliesTest extends TestCase
{
    public function test_list_canned_replies(): void
    {
        $responseData = [
            'data' => [
                ['uuid' => 'uuid-1', 'name' => 'About Us', 'trigger' => 'what do you do?'],
                ['uuid' => 'uuid-2', 'name' => 'Greeting', 'trigger' => 'hello'],
            ],
            'meta' => ['total' => 2],
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/canned-replies', [])
            ->andReturn(ApiResponse::success($responseData));

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->list();

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals(2, $result->total());
    }

    public function test_list_canned_replies_with_query_parameters(): void
    {
        $query = ['page' => 2, 'per_page' => 5];
        $responseData = ['data' => [], 'meta' => ['total' => 0]];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/canned-replies', $query)
            ->andReturn(ApiResponse::success($responseData));

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->list($query);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertTrue($result->isEmpty());
    }

    public function test_create_canned_reply_with_array(): void
    {
        $data = [
            'name' => 'About Us',
            'trigger' => 'what do you do?',
            'match_criteria' => 'contains',
            'response_type' => 'text',
            'response' => 'We sell shoes and clothes',
        ];
        $responseData = ['id' => 'new-uuid', 'message' => 'Created'];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/canned-replies', $data)
            ->andReturn(ApiResponse::success($responseData));

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->create($data);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals('new-uuid', $result->id());
    }

    public function test_create_canned_reply_with_dto(): void
    {
        $replyData = new CannedReplyData(
            name: 'About Us',
            trigger: 'what do you do?',
            matchCriteria: 'contains',
            responseType: 'text',
            response: 'We sell shoes and clothes',
        );

        $expectedPayload = [
            'name' => 'About Us',
            'trigger' => 'what do you do?',
            'match_criteria' => 'contains',
            'response_type' => 'text',
            'response' => 'We sell shoes and clothes',
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/canned-replies', $expectedPayload)
            ->andReturn(ApiResponse::success(['id' => 'new-uuid', 'message' => 'Created']));

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->create($replyData);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals('new-uuid', $result->id());
    }

    public function test_update_canned_reply_with_array(): void
    {
        $uuid = 'test-uuid-123';
        $data = ['response' => 'Updated response'];
        $responseData = ['id' => $uuid, 'message' => 'Updated'];

        $client = $this->createMockClient();
        $client->shouldReceive('put')
            ->once()
            ->with('/api/canned-replies/' . $uuid, $data)
            ->andReturn(ApiResponse::success($responseData));

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->update($uuid, $data);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals($uuid, $result->id());
    }

    public function test_update_canned_reply_with_dto(): void
    {
        $uuid = 'test-uuid-123';
        $replyData = new CannedReplyData(
            name: 'Updated Name',
            response: 'Updated response content',
        );

        $client = $this->createMockClient();
        $client->shouldReceive('put')
            ->once()
            ->with('/api/canned-replies/' . $uuid, [
                'name' => 'Updated Name',
                'response' => 'Updated response content',
            ])
            ->andReturn(ApiResponse::success(['id' => $uuid, 'message' => 'Updated']));

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->update($uuid, $replyData);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals($uuid, $result->id());
    }

    public function test_delete_canned_reply(): void
    {
        $uuid = 'test-uuid-123';
        $responseData = ['message' => 'Canned reply deleted successfully'];

        $client = $this->createMockClient();
        $client->shouldReceive('delete')
            ->once()
            ->with('/api/canned-replies/' . $uuid)
            ->andReturn(ApiResponse::success($responseData));

        $cannedReplies = new CannedReplies($client);
        $result = $cannedReplies->delete($uuid);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals('Canned reply deleted successfully', $result->message());
    }
}

