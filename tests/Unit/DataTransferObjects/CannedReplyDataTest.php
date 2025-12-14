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
            'name' => 'About Us',
            'trigger' => 'what do you do?',
            'match_criteria' => 'contains',
            'response_type' => 'text',
            'response' => 'We sell shoes and clothes',
        ];

        $reply = CannedReplyData::fromArray($data);

        $this->assertEquals('test-uuid', $reply->uuid);
        $this->assertEquals('About Us', $reply->name);
        $this->assertEquals('what do you do?', $reply->trigger);
        $this->assertEquals('contains', $reply->matchCriteria);
        $this->assertEquals('text', $reply->responseType);
        $this->assertEquals('We sell shoes and clothes', $reply->response);
    }

    public function test_from_array_with_missing_keys(): void
    {
        $data = ['name' => 'Quick Reply'];

        $reply = CannedReplyData::fromArray($data);

        $this->assertNull($reply->uuid);
        $this->assertEquals('Quick Reply', $reply->name);
        $this->assertNull($reply->trigger);
        $this->assertNull($reply->matchCriteria);
        $this->assertNull($reply->responseType);
        $this->assertNull($reply->response);
    }

    public function test_to_array_excludes_null_values(): void
    {
        $reply = new CannedReplyData(
            name: 'About Us',
            response: 'We sell shoes',
        );

        $array = $reply->toArray();

        $this->assertEquals([
            'name' => 'About Us',
            'response' => 'We sell shoes',
        ], $array);
        $this->assertArrayNotHasKey('uuid', $array);
        $this->assertArrayNotHasKey('trigger', $array);
    }

    public function test_to_array_includes_all_set_values(): void
    {
        $reply = new CannedReplyData(
            uuid: 'uuid-123',
            name: 'About Us',
            trigger: 'what do you do?',
            matchCriteria: 'contains',
            responseType: 'text',
            response: 'We sell shoes',
        );

        $array = $reply->toArray();

        $this->assertCount(6, $array);
        $this->assertArrayHasKey('uuid', $array);
        $this->assertArrayHasKey('name', $array);
        $this->assertArrayHasKey('trigger', $array);
        $this->assertArrayHasKey('match_criteria', $array);
        $this->assertArrayHasKey('response_type', $array);
        $this->assertArrayHasKey('response', $array);
    }
}
