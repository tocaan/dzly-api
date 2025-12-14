<?php

declare(strict_types=1);

namespace Dzly\Resources;

use Dzly\DataTransferObjects\MediaMessageData;
use Dzly\DataTransferObjects\MessageData;
use Dzly\DataTransferObjects\TemplateMessageData;
use Dzly\Http\ApiResponse;

class Messages extends Resource
{
    private const ENDPOINT_SEND = '/api/send';
    private const ENDPOINT_MEDIA = '/api/send/media';
    private const ENDPOINT_TEMPLATE = '/api/send/template';

    public function send(MessageData|array $data): ApiResponse
    {
        $payload = $data instanceof MessageData ? $data->toArray() : $data;

        return $this->client->post(self::ENDPOINT_SEND, $payload);
    }

    public function sendMedia(MediaMessageData|array $data): ApiResponse
    {
        $payload = $data instanceof MediaMessageData ? $data->toArray() : $data;

        return $this->client->post(self::ENDPOINT_MEDIA, $payload);
    }

    public function sendImage(
        string $phone,
        string $imageUrl,
        ?string $caption = null,
        ?string $fileName = null,
    ): ApiResponse {
        return $this->sendMedia(new MediaMessageData(
            phone: $phone,
            mediaType: 'image',
            mediaUrl: $imageUrl,
            caption: $caption,
            fileName: $fileName,
        ));
    }

    public function sendVideo(
        string $phone,
        string $videoUrl,
        ?string $caption = null,
        ?string $fileName = null,
    ): ApiResponse {
        return $this->sendMedia(new MediaMessageData(
            phone: $phone,
            mediaType: 'video',
            mediaUrl: $videoUrl,
            caption: $caption,
            fileName: $fileName,
        ));
    }

    public function sendDocument(
        string $phone,
        string $documentUrl,
        ?string $caption = null,
        ?string $fileName = null,
    ): ApiResponse {
        return $this->sendMedia(new MediaMessageData(
            phone: $phone,
            mediaType: 'document',
            mediaUrl: $documentUrl,
            caption: $caption,
            fileName: $fileName,
        ));
    }

    public function sendAudio(
        string $phone,
        string $audioUrl,
        ?string $fileName = null,
    ): ApiResponse {
        return $this->sendMedia(new MediaMessageData(
            phone: $phone,
            mediaType: 'audio',
            mediaUrl: $audioUrl,
            fileName: $fileName,
        ));
    }

    public function sendTemplate(TemplateMessageData|array $data): ApiResponse
    {
        $payload = $data instanceof TemplateMessageData ? $data->toArray() : $data;

        return $this->client->post(self::ENDPOINT_TEMPLATE, $payload);
    }

    public function sendTemplateByName(
        string $phone,
        string $templateName,
        string $languageCode = 'en',
        array $components = [],
    ): ApiResponse {
        return $this->sendTemplate(
            TemplateMessageData::create(
                phone: $phone,
                templateName: $templateName,
                languageCode: $languageCode,
                components: $components,
            )
        );
    }
}

