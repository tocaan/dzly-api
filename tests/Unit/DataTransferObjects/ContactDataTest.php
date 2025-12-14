<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit\DataTransferObjects;

use Dzly\DataTransferObjects\ContactData;
use Dzly\Tests\TestCase;

class ContactDataTest extends TestCase
{
    public function test_from_array_creates_instance(): void
    {
        $data = [
            'uuid' => 'test-uuid',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'phone' => '+1234567890',
            'email' => 'john@example.com',
            'company' => 'ACME Inc',
            'address' => '123 Main St',
            'notes' => 'Important client',
            'groups' => ['group-1', 'group-2'],
            'custom_fields' => ['field1' => 'value1'],
        ];

        $contact = ContactData::fromArray($data);

        $this->assertEquals('test-uuid', $contact->uuid);
        $this->assertEquals('John', $contact->firstName);
        $this->assertEquals('Doe', $contact->lastName);
        $this->assertEquals('+1234567890', $contact->phone);
        $this->assertEquals('john@example.com', $contact->email);
        $this->assertEquals('ACME Inc', $contact->company);
        $this->assertEquals('123 Main St', $contact->address);
        $this->assertEquals('Important client', $contact->notes);
        $this->assertEquals(['group-1', 'group-2'], $contact->groups);
        $this->assertEquals(['field1' => 'value1'], $contact->customFields);
    }

    public function test_from_array_with_missing_keys(): void
    {
        $data = ['first_name' => 'John', 'last_name' => 'Doe'];

        $contact = ContactData::fromArray($data);

        $this->assertNull($contact->uuid);
        $this->assertEquals('John', $contact->firstName);
        $this->assertEquals('Doe', $contact->lastName);
        $this->assertNull($contact->phone);
    }

    public function test_to_array_excludes_null_values(): void
    {
        $contact = new ContactData(
            firstName: 'John',
            lastName: 'Doe',
            phone: '+1234567890',
        );

        $array = $contact->toArray();

        $this->assertEquals([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'phone' => '+1234567890',
        ], $array);
        $this->assertArrayNotHasKey('uuid', $array);
        $this->assertArrayNotHasKey('email', $array);
    }

    public function test_to_array_includes_all_set_values(): void
    {
        $contact = new ContactData(
            uuid: 'uuid-123',
            firstName: 'John',
            lastName: 'Doe',
            phone: '+1234567890',
            email: 'john@example.com',
            groups: ['group-1'],
            customFields: ['key' => 'value'],
        );

        $array = $contact->toArray();

        $this->assertArrayHasKey('uuid', $array);
        $this->assertArrayHasKey('first_name', $array);
        $this->assertArrayHasKey('last_name', $array);
        $this->assertArrayHasKey('phone', $array);
        $this->assertArrayHasKey('email', $array);
        $this->assertArrayHasKey('groups', $array);
        $this->assertArrayHasKey('custom_fields', $array);
    }
}
