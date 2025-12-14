<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit;

use Dzly\DataTransferObjects\ContactGroupData;
use Dzly\Http\ApiResponse;
use Dzly\Resources\ContactGroups;
use Dzly\Tests\TestCase;

class ContactGroupsTest extends TestCase
{
    public function test_list_contact_groups(): void
    {
        $responseData = [
            'data' => [
                ['uuid' => 'uuid-1', 'name' => 'Customers'],
                ['uuid' => 'uuid-2', 'name' => 'Leads'],
            ],
            'meta' => ['total' => 2],
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/contact-groups', [])
            ->andReturn(ApiResponse::success($responseData));

        $groups = new ContactGroups($client);
        $result = $groups->list();

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals(2, $result->total());
    }

    public function test_list_contact_groups_with_query_parameters(): void
    {
        $query = ['page' => 2, 'per_page' => 5];
        $responseData = ['data' => [], 'meta' => ['total' => 0]];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/contact-groups', $query)
            ->andReturn(ApiResponse::success($responseData));

        $groups = new ContactGroups($client);
        $result = $groups->list($query);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertTrue($result->isEmpty());
    }

    public function test_create_contact_group_with_array(): void
    {
        $data = ['name' => 'New Group'];
        $responseData = ['id' => 'new-uuid', 'message' => 'Created'];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/contact-groups', $data)
            ->andReturn(ApiResponse::success($responseData));

        $groups = new ContactGroups($client);
        $result = $groups->create($data);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals('new-uuid', $result->id());
    }

    public function test_create_contact_group_with_dto(): void
    {
        $groupData = new ContactGroupData(name: 'VIP Customers');
        $responseData = ['id' => 'new-uuid', 'message' => 'Created'];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/contact-groups', ['name' => 'VIP Customers'])
            ->andReturn(ApiResponse::success($responseData));

        $groups = new ContactGroups($client);
        $result = $groups->create($groupData);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals('new-uuid', $result->id());
    }

    public function test_update_contact_group_with_array(): void
    {
        $uuid = 'test-uuid-123';
        $data = ['name' => 'Updated Group Name'];
        $responseData = ['id' => $uuid, 'message' => 'Updated'];

        $client = $this->createMockClient();
        $client->shouldReceive('put')
            ->once()
            ->with('/api/contact-groups/' . $uuid, $data)
            ->andReturn(ApiResponse::success($responseData));

        $groups = new ContactGroups($client);
        $result = $groups->update($uuid, $data);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals($uuid, $result->id());
    }

    public function test_update_contact_group_with_dto(): void
    {
        $uuid = 'test-uuid-123';
        $groupData = new ContactGroupData(name: 'Updated Name');
        $responseData = ['id' => $uuid, 'message' => 'Updated'];

        $client = $this->createMockClient();
        $client->shouldReceive('put')
            ->once()
            ->with('/api/contact-groups/' . $uuid, ['name' => 'Updated Name'])
            ->andReturn(ApiResponse::success($responseData));

        $groups = new ContactGroups($client);
        $result = $groups->update($uuid, $groupData);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals($uuid, $result->id());
    }

    public function test_delete_contact_group(): void
    {
        $uuid = 'test-uuid-123';
        $responseData = ['message' => 'Contact group deleted successfully'];

        $client = $this->createMockClient();
        $client->shouldReceive('delete')
            ->once()
            ->with('/api/contact-groups/' . $uuid)
            ->andReturn(ApiResponse::success($responseData));

        $groups = new ContactGroups($client);
        $result = $groups->delete($uuid);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals('Contact group deleted successfully', $result->message());
    }
}

