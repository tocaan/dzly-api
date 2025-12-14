<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit\DataTransferObjects;

use Dzly\DataTransferObjects\MessageData;
use Dzly\Tests\TestCase;

class MessageDataTest extends TestCase
{
    public function test_from_array_creates_instance(): void
    {
        $data = [
            'phone' => '+1234567890',
            'message' => 'Hello World',
        ];

        $message = MessageData::fromArray($data);

        $this->assertEquals('+1234567890', $message->phone);
        $this->assertEquals('Hello World', $message->message);
    }

    public function test_to_array_returns_correct_structure(): void
    {
        $message = new MessageData(
            phone: '+1234567890',
            message: 'Hello',
        );

        $array = $message->toArray();

        $this->assertEquals([
            'phone' => '+1234567890',
            'message' => 'Hello',
        ], $array);
    }
}
