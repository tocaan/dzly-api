<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit\DataTransferObjects;

use Dzly\DataTransferObjects\CannedReplyData;
use Dzly\Tests\TestCase;

class CannedReplyDataTest extends TestCase
{
    public function test_from_array_creates_instance(): void
    {
        $data = [
            'uuid' => 'test-uuid',
            'name' => 'Greeting',
            'shortcut' => '/greet',
            'message' => 'Hello, how can I help you?',
            'attachments' => ['file1.jpg', 'file2.pdf'],
        ];

        $reply = CannedReplyData::fromArray($data);

        $this->assertEquals('test-uuid', $reply->uuid);
        $this->assertEquals('Greeting', $reply->name);
        $this->assertEquals('/greet', $reply->shortcut);
        $this->assertEquals('Hello, how can I help you?', $reply->message);
        $this->assertEquals(['file1.jpg', 'file2.pdf'], $reply->attachments);
    }

    public function test_from_array_with_missing_keys(): void
    {
        $data = ['name' => 'Quick Reply'];

        $reply = CannedReplyData::fromArray($data);

        $this->assertNull($reply->uuid);
        $this->assertEquals('Quick Reply', $reply->name);
        $this->assertNull($reply->shortcut);
        $this->assertNull($reply->message);
        $this->assertNull($reply->attachments);
    }

    public function test_to_array_excludes_null_values(): void
    {
        $reply = new CannedReplyData(
            name: 'Welcome',
            message: 'Welcome message',
        );

        $array = $reply->toArray();

        $this->assertEquals([
            'name' => 'Welcome',
            'message' => 'Welcome message',
        ], $array);
        $this->assertArrayNotHasKey('uuid', $array);
        $this->assertArrayNotHasKey('shortcut', $array);
        $this->assertArrayNotHasKey('attachments', $array);
    }

    public function test_to_array_includes_all_set_values(): void
    {
        $reply = new CannedReplyData(
            uuid: 'uuid-123',
            name: 'Greeting',
            shortcut: '/greet',
            message: 'Hello!',
            attachments: ['image.jpg'],
        );

        $array = $reply->toArray();

        $this->assertCount(5, $array);
        $this->assertArrayHasKey('uuid', $array);
        $this->assertArrayHasKey('name', $array);
        $this->assertArrayHasKey('shortcut', $array);
        $this->assertArrayHasKey('message', $array);
        $this->assertArrayHasKey('attachments', $array);
    }
}

