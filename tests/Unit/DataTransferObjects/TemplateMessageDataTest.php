<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit\DataTransferObjects;

use Dzly\DataTransferObjects\TemplateMessageData;
use Dzly\Tests\TestCase;

class TemplateMessageDataTest extends TestCase
{
    public function test_from_array_creates_instance(): void
    {
        $data = [
            'phone' => '+1234567890',
            'template' => [
                'name' => 'welcome',
                'language' => ['code' => 'en'],
                'components' => [],
            ],
        ];

        $template = TemplateMessageData::fromArray($data);

        $this->assertEquals('+1234567890', $template->phone);
        $this->assertEquals('welcome', $template->template['name']);
    }

    public function test_to_array_returns_full_structure(): void
    {
        $template = new TemplateMessageData(
            phone: '+1234567890',
            template: [
                'name' => 'order_update',
                'language' => ['code' => 'en'],
                'components' => [
                    ['type' => 'body', 'parameters' => []],
                ],
            ],
        );

        $array = $template->toArray();

        $this->assertArrayHasKey('phone', $array);
        $this->assertArrayHasKey('template', $array);
        $this->assertArrayHasKey('name', $array['template']);
        $this->assertArrayHasKey('language', $array['template']);
        $this->assertArrayHasKey('components', $array['template']);
    }

    public function test_create_builds_template_structure(): void
    {
        $components = [
            [
                'type' => 'header',
                'parameters' => [
                    ['type' => 'image', 'image' => ['link' => 'https://example.com/img.jpg']],
                ],
            ],
            [
                'type' => 'body',
                'parameters' => [
                    ['type' => 'text', 'text' => 'Hello John'],
                ],
            ],
        ];

        $template = TemplateMessageData::create(
            phone: '+1234567890',
            templateName: 'greeting',
            languageCode: 'es',
            components: $components
        );

        $this->assertEquals('+1234567890', $template->phone);
        $this->assertEquals('greeting', $template->template['name']);
        $this->assertEquals('es', $template->template['language']['code']);
        $this->assertCount(2, $template->template['components']);
    }

    public function test_create_uses_default_language(): void
    {
        $template = TemplateMessageData::create(
            phone: '+1234567890',
            templateName: 'welcome'
        );

        $this->assertEquals('en', $template->template['language']['code']);
        $this->assertEmpty($template->template['components']);
    }
}

