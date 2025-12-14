<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit;

use Dzly\DataTransferObjects\ContactGroupData;
use Dzly\Resources\ContactGroups;
use Dzly\Tests\TestCase;

class ContactGroupsTest extends TestCase
{
    public function test_list_contact_groups_returns_array(): void
    {
        $expectedResponse = [
            'data' => [
                ['uuid' => 'uuid-1', 'name' => 'Customers', 'contacts_count' => 10],
                ['uuid' => 'uuid-2', 'name' => 'Leads', 'contacts_count' => 25],
            ],
            'meta' => ['total' => 2],
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/contact-groups', [])
            ->andReturn($expectedResponse);

        $groups = new ContactGroups($client);
        $result = $groups->list();

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_list_contact_groups_with_query_parameters(): void
    {
        $query = ['page' => 2, 'per_page' => 5];
        $expectedResponse = ['data' => [], 'meta' => ['total' => 0]];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/contact-groups', $query)
            ->andReturn($expectedResponse);

        $groups = new ContactGroups($client);
        $result = $groups->list($query);

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_get_contact_group_by_uuid(): void
    {
        $uuid = 'test-uuid-123';
        $expectedResponse = [
            'data' => [
                'uuid' => $uuid,
                'name' => 'Customers',
                'description' => 'All customers',
                'contacts_count' => 50,
            ],
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/contact-groups/' . $uuid, [])
            ->andReturn($expectedResponse);

        $groups = new ContactGroups($client);
        $result = $groups->get($uuid);

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_create_contact_group_with_array(): void
    {
        $data = [
            'name' => 'New Group',
            'description' => 'A new contact group',
        ];
        $expectedResponse = [
            'data' => array_merge(['uuid' => 'new-uuid'], $data),
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/contact-groups', $data)
            ->andReturn($expectedResponse);

        $groups = new ContactGroups($client);
        $result = $groups->create($data);

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_create_contact_group_with_dto(): void
    {
        $groupData = new ContactGroupData(
            name: 'VIP Customers',
            description: 'Our VIP customers',
        );

        $expectedPayload = [
            'name' => 'VIP Customers',
            'description' => 'Our VIP customers',
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/contact-groups', $expectedPayload)
            ->andReturn(['data' => ['uuid' => 'new-uuid']]);

        $groups = new ContactGroups($client);
        $result = $groups->create($groupData);

        $this->assertArrayHasKey('data', $result);
    }

    public function test_update_contact_group_with_array(): void
    {
        $uuid = 'test-uuid-123';
        $data = ['name' => 'Updated Group Name'];
        $expectedResponse = [
            'data' => [
                'uuid' => $uuid,
                'name' => 'Updated Group Name',
            ],
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('put')
            ->once()
            ->with('/api/contact-groups/' . $uuid, $data)
            ->andReturn($expectedResponse);

        $groups = new ContactGroups($client);
        $result = $groups->update($uuid, $data);

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_update_contact_group_with_dto(): void
    {
        $uuid = 'test-uuid-123';
        $groupData = new ContactGroupData(
            name: 'Updated Name',
            description: 'Updated description',
        );

        $client = $this->createMockClient();
        $client->shouldReceive('put')
            ->once()
            ->with('/api/contact-groups/' . $uuid, [
                'name' => 'Updated Name',
                'description' => 'Updated description',
            ])
            ->andReturn(['data' => ['uuid' => $uuid]]);

        $groups = new ContactGroups($client);
        $result = $groups->update($uuid, $groupData);

        $this->assertArrayHasKey('data', $result);
    }

    public function test_delete_contact_group(): void
    {
        $uuid = 'test-uuid-123';
        $expectedResponse = ['message' => 'Contact group deleted successfully'];

        $client = $this->createMockClient();
        $client->shouldReceive('delete')
            ->once()
            ->with('/api/contact-groups/' . $uuid)
            ->andReturn($expectedResponse);

        $groups = new ContactGroups($client);
        $result = $groups->delete($uuid);

        $this->assertEquals($expectedResponse, $result);
    }
}

