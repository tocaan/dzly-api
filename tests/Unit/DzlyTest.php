<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit;

use Dzly\Contracts\HttpClientInterface;
use Dzly\Dzly;
use Dzly\Resources\CannedReplies;
use Dzly\Resources\ContactGroups;
use Dzly\Resources\Contacts;
use Dzly\Resources\Messages;
use Dzly\Resources\Templates;
use Dzly\Tests\TestCase;
use Mockery;

class DzlyTest extends TestCase
{
    public function test_contacts_returns_contacts_resource(): void
    {
        $dzly = new Dzly('https://api.example.com', 'test-token');

        $this->assertInstanceOf(Contacts::class, $dzly->contacts());
    }

    public function test_contact_groups_returns_contact_groups_resource(): void
    {
        $dzly = new Dzly('https://api.example.com', 'test-token');

        $this->assertInstanceOf(ContactGroups::class, $dzly->contactGroups());
    }

    public function test_messages_returns_messages_resource(): void
    {
        $dzly = new Dzly('https://api.example.com', 'test-token');

        $this->assertInstanceOf(Messages::class, $dzly->messages());
    }

    public function test_templates_returns_templates_resource(): void
    {
        $dzly = new Dzly('https://api.example.com', 'test-token');

        $this->assertInstanceOf(Templates::class, $dzly->templates());
    }

    public function test_canned_replies_returns_canned_replies_resource(): void
    {
        $dzly = new Dzly('https://api.example.com', 'test-token');

        $this->assertInstanceOf(CannedReplies::class, $dzly->cannedReplies());
    }

    public function test_resources_are_cached(): void
    {
        $dzly = new Dzly('https://api.example.com', 'test-token');

        $contacts1 = $dzly->contacts();
        $contacts2 = $dzly->contacts();

        $this->assertSame($contacts1, $contacts2);
    }

    public function test_with_client_creates_instance_with_custom_client(): void
    {
        $mockClient = Mockery::mock(HttpClientInterface::class);
        $dzly = Dzly::withClient($mockClient);

        $this->assertInstanceOf(Dzly::class, $dzly);
        $this->assertSame($mockClient, $dzly->getClient());
    }

    public function test_get_client_returns_http_client(): void
    {
        $dzly = new Dzly('https://api.example.com', 'test-token');

        $this->assertInstanceOf(HttpClientInterface::class, $dzly->getClient());
    }
}

