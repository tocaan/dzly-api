<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit;

use Dzly\DataTransferObjects\ContactData;
use Dzly\Http\ApiResponse;
use Dzly\Resources\Contacts;
use Dzly\Tests\TestCase;

class ContactsTest extends TestCase
{
    public function test_list_contacts(): void
    {
        $responseData = [
            'data' => [
                ['uuid' => 'uuid-1', 'first_name' => 'John', 'last_name' => 'Doe'],
                ['uuid' => 'uuid-2', 'first_name' => 'Jane', 'last_name' => 'Doe'],
            ],
            'meta' => ['total' => 2],
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/contacts', [])
            ->andReturn(ApiResponse::success($responseData));

        $contacts = new Contacts($client);
        $result = $contacts->list();

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals(2, $result->total());
    }

    public function test_list_contacts_with_query_parameters(): void
    {
        $query = ['page' => 1, 'per_page' => 10];
        $responseData = ['data' => [], 'meta' => ['total' => 0]];

        $client = $this->createMockClient();
        $client->shouldReceive('get')
            ->once()
            ->with('/api/contacts', $query)
            ->andReturn(ApiResponse::success($responseData));

        $contacts = new Contacts($client);
        $result = $contacts->list($query);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertTrue($result->isEmpty());
    }

    public function test_create_contact_with_array(): void
    {
        $data = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'phone' => '+1234567890',
            'email' => 'john@example.com',
        ];
        $responseData = ['id' => 'new-uuid', 'message' => 'Created'];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/contacts', $data)
            ->andReturn(ApiResponse::success($responseData));

        $contacts = new Contacts($client);
        $result = $contacts->create($data);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals('new-uuid', $result->id());
    }

    public function test_create_contact_with_dto(): void
    {
        $contactData = new ContactData(
            firstName: 'John',
            lastName: 'Doe',
            email: 'john@example.com',
            phone: '+1234567890',
        );

        $expectedPayload = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '+1234567890',
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/contacts', $expectedPayload)
            ->andReturn(ApiResponse::success(['id' => 'new-uuid', 'message' => 'Created']));

        $contacts = new Contacts($client);
        $result = $contacts->create($contactData);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals('new-uuid', $result->id());
    }

    public function test_delete_contact(): void
    {
        $uuid = 'test-uuid-123';
        $responseData = ['message' => 'Contact deleted successfully'];

        $client = $this->createMockClient();
        $client->shouldReceive('delete')
            ->once()
            ->with('/api/contacts/' . $uuid)
            ->andReturn(ApiResponse::success($responseData));

        $contacts = new Contacts($client);
        $result = $contacts->delete($uuid);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals('Contact deleted successfully', $result->message());
    }
}

