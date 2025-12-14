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
            'header' => 'Test Header',
            'footer' => 'Test Footer',
            'buttons' => [
                ['id' => 'btn_1', 'title' => 'Yes'],
                ['id' => 'btn_2', 'title' => 'No'],
            ],
        ];

        $message = MessageData::fromArray($data);

        $this->assertEquals('+1234567890', $message->phone);
        $this->assertEquals('Hello World', $message->message);
        $this->assertEquals('Test Header', $message->header);
        $this->assertEquals('Test Footer', $message->footer);
        $this->assertCount(2, $message->buttons);
    }

    public function test_to_array_excludes_null_values(): void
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
        $this->assertArrayNotHasKey('header', $array);
        $this->assertArrayNotHasKey('footer', $array);
        $this->assertArrayNotHasKey('buttons', $array);
    }

    public function test_to_array_includes_all_set_values(): void
    {
        $message = new MessageData(
            phone: '+1234567890',
            message: 'Hello',
            header: 'Header',
            footer: 'Footer',
            buttons: [['id' => '1', 'title' => 'Click']],
        );

        $array = $message->toArray();

        $this->assertCount(5, $array);
        $this->assertArrayHasKey('buttons', $array);
    }
}

