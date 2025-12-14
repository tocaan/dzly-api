<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit;

use Dzly\DataTransferObjects\ContactData;
use Dzly\Resources\Contacts;
use Dzly\Tests\TestCase;

class ContactsTest extends TestCase
{
    public function test_list_contacts_returns_array(): void
    {
        $expectedResponse = [
            'data' => [
                ['uuid' => 'uuid-1', 'name' => 'John Doe', 'phone' => '+1234567890'],
                ['uuid' => 'uuid-2', 'name' => 'Jane Doe', 'phone' => '+0987654321'],
            ],
            'meta' => ['total' => 2],
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/contacts', [])
            ->andReturn($expectedResponse);

        $contacts = new Contacts($client);
        $result = $contacts->list();

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_list_contacts_with_query_parameters(): void
    {
        $query = ['page' => 1, 'per_page' => 10];
        $expectedResponse = ['data' => [], 'meta' => ['total' => 0]];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/contacts', $query)
            ->andReturn($expectedResponse);

        $contacts = new Contacts($client);
        $result = $contacts->list($query);

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_get_contact_by_uuid(): void
    {
        $uuid = 'test-uuid-123';
        $expectedResponse = [
            'data' => [
                'uuid' => $uuid,
                'name' => 'John Doe',
                'phone' => '+1234567890',
            ],
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/contacts/' . $uuid, [])
            ->andReturn($expectedResponse);

        $contacts = new Contacts($client);
        $result = $contacts->get($uuid);

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_create_contact_with_array(): void
    {
        $data = [
            'name' => 'John Doe',
            'phone' => '+1234567890',
            'email' => 'john@example.com',
        ];
        $expectedResponse = [
            'data' => array_merge(['uuid' => 'new-uuid'], $data),
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/contacts', $data)
            ->andReturn($expectedResponse);

        $contacts = new Contacts($client);
        $result = $contacts->create($data);

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_create_contact_with_dto(): void
    {
        $contactData = new ContactData(
            name: 'John Doe',
            phone: '+1234567890',
            email: 'john@example.com',
        );

        $expectedPayload = [
            'name' => 'John Doe',
            'phone' => '+1234567890',
            'email' => 'john@example.com',
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/contacts', $expectedPayload)
            ->andReturn(['data' => ['uuid' => 'new-uuid']]);

        $contacts = new Contacts($client);
        $result = $contacts->create($contactData);

        $this->assertArrayHasKey('data', $result);
    }

    public function test_update_contact_with_array(): void
    {
        $uuid = 'test-uuid-123';
        $data = ['name' => 'John Updated'];
        $expectedResponse = [
            'data' => [
                'uuid' => $uuid,
                'name' => 'John Updated',
            ],
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('put')
            ->once()
            ->with('/api/contacts/' . $uuid, $data)
            ->andReturn($expectedResponse);

        $contacts = new Contacts($client);
        $result = $contacts->update($uuid, $data);

        $this->assertEquals($expectedResponse, $result);
    }

    public function test_update_contact_with_dto(): void
    {
        $uuid = 'test-uuid-123';
        $contactData = new ContactData(name: 'John Updated');

        $client = $this->createMockClient();
        $client->shouldReceive('put')
            ->once()
            ->with('/api/contacts/' . $uuid, ['name' => 'John Updated'])
            ->andReturn(['data' => ['uuid' => $uuid, 'name' => 'John Updated']]);

        $contacts = new Contacts($client);
        $result = $contacts->update($uuid, $contactData);

        $this->assertArrayHasKey('data', $result);
    }

    public function test_delete_contact(): void
    {
        $uuid = 'test-uuid-123';
        $expectedResponse = ['message' => 'Contact deleted successfully'];

        $client = $this->createMockClient();
        $client->shouldReceive('delete')
            ->once()
            ->with('/api/contacts/' . $uuid)
            ->andReturn($expectedResponse);

        $contacts = new Contacts($client);
        $result = $contacts->delete($uuid);

        $this->assertEquals($expectedResponse, $result);
    }
}

