<?php

declare(strict_types=1);

namespace Dzly\Resources;

use Dzly\DataTransferObjects\MediaMessageData;
use Dzly\DataTransferObjects\MessageData;
use Dzly\DataTransferObjects\TemplateMessageData;

class Messages extends Resource
{
    protected const ENDPOINT_SEND = '/api/send';
    protected const ENDPOINT_MEDIA = '/api/send/media';
    protected const ENDPOINT_TEMPLATE = '/api/send/template';

    /**
     * Send a text message.
     *
     * @param MessageData|array $data
     * @return array
     */
    public function send(MessageData|array $data): array
    {
        $payload = $data instanceof MessageData ? $data->toArray() : $data;

        return $this->client->post(self::ENDPOINT_SEND, $payload);
    }

    /**
     * Send a text message with a simple interface.
     *
     * @param string $phone
     * @param string $message
     * @param string|null $header
     * @param string|null $footer
     * @param array|null $buttons
     * @return array
     */
    public function sendText(
        string $phone,
        string $message,
        ?string $header = null,
        ?string $footer = null,
        ?array $buttons = null
    ): array {
        $data = new MessageData(
            phone: $phone,
            message: $message,
            header: $header,
            footer: $footer,
            buttons: $buttons,
        );

        return $this->send($data);
    }

    /**
     * Send a media message.
     *
     * @param MediaMessageData|array $data
     * @return array
     */
    public function sendMedia(MediaMessageData|array $data): array
    {
        $payload = $data instanceof MediaMessageData ? $data->toArray() : $data;

        return $this->client->post(self::ENDPOINT_MEDIA, $payload);
    }

    /**
     * Send an image message.
     *
     * @param string $phone
     * @param string $imageUrl
     * @param string|null $caption
     * @param string|null $fileName
     * @return array
     */
    public function sendImage(
        string $phone,
        string $imageUrl,
        ?string $caption = null,
        ?string $fileName = null
    ): array {
        return $this->sendMedia(new MediaMessageData(
            phone: $phone,
            mediaType: 'image',
            mediaUrl: $imageUrl,
            caption: $caption,
            fileName: $fileName,
        ));
    }

    /**
     * Send a video message.
     *
     * @param string $phone
     * @param string $videoUrl
     * @param string|null $caption
     * @param string|null $fileName
     * @return array
     */
    public function sendVideo(
        string $phone,
        string $videoUrl,
        ?string $caption = null,
        ?string $fileName = null
    ): array {
        return $this->sendMedia(new MediaMessageData(
            phone: $phone,
            mediaType: 'video',
            mediaUrl: $videoUrl,
            caption: $caption,
            fileName: $fileName,
        ));
    }

    /**
     * Send a document message.
     *
     * @param string $phone
     * @param string $documentUrl
     * @param string|null $caption
     * @param string|null $fileName
     * @return array
     */
    public function sendDocument(
        string $phone,
        string $documentUrl,
        ?string $caption = null,
        ?string $fileName = null
    ): array {
        return $this->sendMedia(new MediaMessageData(
            phone: $phone,
            mediaType: 'document',
            mediaUrl: $documentUrl,
            caption: $caption,
            fileName: $fileName,
        ));
    }

    /**
     * Send an audio message.
     *
     * @param string $phone
     * @param string $audioUrl
     * @param string|null $fileName
     * @return array
     */
    public function sendAudio(
        string $phone,
        string $audioUrl,
        ?string $fileName = null
    ): array {
        return $this->sendMedia(new MediaMessageData(
            phone: $phone,
            mediaType: 'audio',
            mediaUrl: $audioUrl,
            fileName: $fileName,
        ));
    }

    /**
     * Send a template message.
     *
     * @param TemplateMessageData|array $data
     * @return array
     */
    public function sendTemplate(TemplateMessageData|array $data): array
    {
        $payload = $data instanceof TemplateMessageData ? $data->toArray() : $data;

        return $this->client->post(self::ENDPOINT_TEMPLATE, $payload);
    }

    /**
     * Send a template message with a simpler interface.
     *
     * @param string $phone
     * @param string $templateName
     * @param string $languageCode
     * @param array $components
     * @return array
     */
    public function sendTemplateByName(
        string $phone,
        string $templateName,
        string $languageCode = 'en',
        array $components = []
    ): array {
        $data = TemplateMessageData::create(
            phone: $phone,
            templateName: $templateName,
            languageCode: $languageCode,
            components: $components
        );

        return $this->sendTemplate($data);
    }
}

