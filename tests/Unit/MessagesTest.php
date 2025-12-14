<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit;

use Dzly\DataTransferObjects\MediaMessageData;
use Dzly\DataTransferObjects\MessageData;
use Dzly\DataTransferObjects\TemplateMessageData;
use Dzly\Http\ApiResponse;
use Dzly\Resources\Messages;
use Dzly\Tests\TestCase;

class MessagesTest extends TestCase
{
    public function test_send_message_with_array(): void
    {
        $data = [
            'phone' => '+1234567890',
            'message' => 'Hello, World!',
        ];
        $responseData = ['id' => 'msg-123', 'message' => 'Sent'];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/send', $data)
            ->andReturn(ApiResponse::success($responseData));

        $messages = new Messages($client);
        $result = $messages->send($data);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals('msg-123', $result->id());
    }

    public function test_send_message_with_dto(): void
    {
        $messageData = new MessageData(
            phone: '+1234567890',
            message: 'Hello, World!',
        );

        $expectedPayload = [
            'phone' => '+1234567890',
            'message' => 'Hello, World!',
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/send', $expectedPayload)
            ->andReturn(ApiResponse::success(['id' => 'msg-123', 'message' => 'Sent']));

        $messages = new Messages($client);
        $result = $messages->send($messageData);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals('msg-123', $result->id());
    }

    public function test_send_media_with_array(): void
    {
        $data = [
            'phone' => '+1234567890',
            'media_type' => 'image',
            'media_url' => 'https://example.com/image.jpg',
            'caption' => 'Check this out!',
            'file_name' => 'photo.jpg',
        ];
        $responseData = ['id' => 'msg-123', 'message' => 'Sent'];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/send/media', $data)
            ->andReturn(ApiResponse::success($responseData));

        $messages = new Messages($client);
        $result = $messages->sendMedia($data);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals('msg-123', $result->id());
    }

    public function test_send_media_with_dto(): void
    {
        $mediaData = new MediaMessageData(
            phone: '+1234567890',
            mediaType: 'image',
            mediaUrl: 'https://example.com/image.jpg',
            caption: 'Beautiful picture',
            fileName: 'photo.jpg',
        );

        $expectedPayload = [
            'phone' => '+1234567890',
            'media_type' => 'image',
            'media_url' => 'https://example.com/image.jpg',
            'caption' => 'Beautiful picture',
            'file_name' => 'photo.jpg',
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/send/media', $expectedPayload)
            ->andReturn(ApiResponse::success(['id' => 'msg-123', 'message' => 'Sent']));

        $messages = new Messages($client);
        $result = $messages->sendMedia($mediaData);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals('msg-123', $result->id());
    }

    public function test_send_image_helper(): void
    {
        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/send/media', [
                'phone' => '+1234567890',
                'media_type' => 'image',
                'media_url' => 'https://example.com/image.jpg',
                'caption' => 'My image',
                'file_name' => 'photo.jpg',
            ])
            ->andReturn(ApiResponse::success(['id' => 'msg-123', 'message' => 'Sent']));

        $messages = new Messages($client);
        $result = $messages->sendImage(
            '+1234567890',
            'https://example.com/image.jpg',
            'My image',
            'photo.jpg'
        );

        $this->assertInstanceOf(ApiResponse::class, $result);
    }

    public function test_send_video_helper(): void
    {
        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/send/media', [
                'phone' => '+1234567890',
                'media_type' => 'video',
                'media_url' => 'https://example.com/video.mp4',
                'caption' => 'My video',
            ])
            ->andReturn(ApiResponse::success(['id' => 'msg-123', 'message' => 'Sent']));

        $messages = new Messages($client);
        $result = $messages->sendVideo(
            '+1234567890',
            'https://example.com/video.mp4',
            'My video'
        );

        $this->assertInstanceOf(ApiResponse::class, $result);
    }

    public function test_send_document_helper(): void
    {
        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/send/media', [
                'phone' => '+1234567890',
                'media_type' => 'document',
                'media_url' => 'https://example.com/doc.pdf',
                'caption' => 'Invoice',
                'file_name' => 'invoice.pdf',
            ])
            ->andReturn(ApiResponse::success(['id' => 'msg-123', 'message' => 'Sent']));

        $messages = new Messages($client);
        $result = $messages->sendDocument(
            '+1234567890',
            'https://example.com/doc.pdf',
            'Invoice',
            'invoice.pdf'
        );

        $this->assertInstanceOf(ApiResponse::class, $result);
    }

    public function test_send_audio_helper(): void
    {
        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/send/media', [
                'phone' => '+1234567890',
                'media_type' => 'audio',
                'media_url' => 'https://example.com/audio.mp3',
                'file_name' => 'song.mp3',
            ])
            ->andReturn(ApiResponse::success(['id' => 'msg-123', 'message' => 'Sent']));

        $messages = new Messages($client);
        $result = $messages->sendAudio(
            '+1234567890',
            'https://example.com/audio.mp3',
            'song.mp3'
        );

        $this->assertInstanceOf(ApiResponse::class, $result);
    }

    public function test_send_template_with_array(): void
    {
        $data = [
            'phone' => '+1234567890',
            'template' => [
                'name' => 'welcome_message',
                'language' => ['code' => 'en'],
                'components' => [],
            ],
        ];
        $responseData = ['id' => 'msg-123', 'message' => 'Sent'];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/send/template', $data)
            ->andReturn(ApiResponse::success($responseData));

        $messages = new Messages($client);
        $result = $messages->sendTemplate($data);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertEquals('msg-123', $result->id());
    }

    public function test_send_template_with_dto(): void
    {
        $templateData = new TemplateMessageData(
            phone: '+1234567890',
            template: [
                'name' => 'order_confirmation',
                'language' => ['code' => 'en'],
                'components' => [
                    [
                        'type' => 'body',
                        'parameters' => [
                            ['type' => 'text', 'text' => 'Order #12345'],
                        ],
                    ],
                ],
            ],
        );

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/send/template', $templateData->toArray())
            ->andReturn(ApiResponse::success(['id' => 'msg-123', 'message' => 'Sent']));

        $messages = new Messages($client);
        $result = $messages->sendTemplate($templateData);

        $this->assertInstanceOf(ApiResponse::class, $result);
    }

    public function test_send_template_by_name_helper(): void
    {
        $components = [
            [
                'type' => 'header',
                'parameters' => [
                    ['type' => 'image', 'image' => ['link' => 'https://example.com/image.jpg']],
                ],
            ],
            [
                'type' => 'body',
                'parameters' => [
                    ['type' => 'text', 'text' => 'John Doe'],
                ],
            ],
        ];

        $expectedPayload = [
            'phone' => '+1234567890',
            'template' => [
                'name' => 'car_insurance',
                'language' => ['code' => 'en'],
                'components' => $components,
            ],
        ];

        $client = $this->createMockClient();
        $client->shouldReceive('post')
            ->once()
            ->with('/api/send/template', $expectedPayload)
            ->andReturn(ApiResponse::success(['id' => 'msg-123', 'message' => 'Sent']));

        $messages = new Messages($client);
        $result = $messages->sendTemplateByName(
            '+1234567890',
            'car_insurance',
            'en',
            $components
        );

        $this->assertInstanceOf(ApiResponse::class, $result);
    }
}

