<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit;

use Dzly\Http\ApiResponse;
use Dzly\Http\DzlyClient;
use Dzly\Tests\TestCase;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use ReflectionClass;

class DzlyClientTest extends TestCase
{
    private function createClientWithMockHandler(array $responses): DzlyClient
    {
        $mock = new MockHandler($responses);
        $handlerStack = HandlerStack::create($mock);
        $guzzleClient = new Client(['handler' => $handlerStack]);

        $dzlyClient = new DzlyClient('https://api.example.com', 'test-token');

        // Use reflection to inject the mock client
        $reflection = new ReflectionClass($dzlyClient);
        $property = $reflection->getProperty('client');
        $property->setAccessible(true);
        $property->setValue($dzlyClient, $guzzleClient);

        return $dzlyClient;
    }

    public function test_get_request_returns_api_response(): void
    {
        $expectedData = ['data' => ['id' => 1, 'name' => 'Test']];
        $client = $this->createClientWithMockHandler([
            new Response(200, [], json_encode($expectedData)),
        ]);

        $result = $client->get('/api/test');

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertTrue($result->successful());
    }

    public function test_post_request_returns_api_response(): void
    {
        $expectedData = ['id' => 'new-123', 'message' => 'Created'];
        $client = $this->createClientWithMockHandler([
            new Response(201, [], json_encode($expectedData)),
        ]);

        $result = $client->post('/api/test', ['name' => 'Created']);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertTrue($result->successful());
        $this->assertEquals('new-123', $result->id());
    }

    public function test_put_request_returns_api_response(): void
    {
        $expectedData = ['id' => '1', 'message' => 'Updated'];
        $client = $this->createClientWithMockHandler([
            new Response(200, [], json_encode($expectedData)),
        ]);

        $result = $client->put('/api/test/1', ['name' => 'Updated']);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertTrue($result->successful());
    }

    public function test_delete_request_returns_api_response(): void
    {
        $expectedData = ['message' => 'Deleted successfully'];
        $client = $this->createClientWithMockHandler([
            new Response(200, [], json_encode($expectedData)),
        ]);

        $result = $client->delete('/api/test/1');

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertTrue($result->successful());
        $this->assertEquals('Deleted successfully', $result->message());
    }

    public function test_handles_authentication_error(): void
    {
        $client = $this->createClientWithMockHandler([
            new ClientException(
                'Unauthorized',
                new Request('GET', '/api/test'),
                new Response(401, [], json_encode(['error' => 'Unauthorized. Bearer Token is missing.']))
            ),
        ]);

        $result = $client->get('/api/test');

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertTrue($result->failed());
        $this->assertEquals(401, $result->statusCode());
    }

    public function test_handles_not_found_error(): void
    {
        $client = $this->createClientWithMockHandler([
            new ClientException(
                'Not Found',
                new Request('GET', '/api/test/999'),
                new Response(404, [], json_encode(['message' => 'Resource not found']))
            ),
        ]);

        $result = $client->get('/api/test/999');

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertTrue($result->failed());
        $this->assertEquals(404, $result->statusCode());
    }

    public function test_handles_validation_error(): void
    {
        $client = $this->createClientWithMockHandler([
            new ClientException(
                'Validation Error',
                new Request('POST', '/api/test'),
                new Response(400, [], json_encode([
                    'statusCode' => 400,
                    'message' => 'Validation failed',
                    'errors' => ['email' => ['Email is required']],
                ]))
            ),
        ]);

        $result = $client->post('/api/test', []);

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertTrue($result->failed());
        $this->assertEquals(400, $result->statusCode());
        $this->assertTrue($result->hasErrors());
        $this->assertEquals(['Email is required'], $result->getFieldErrors('email'));
    }

    public function test_handles_server_error(): void
    {
        $client = $this->createClientWithMockHandler([
            new ClientException(
                'Server Error',
                new Request('GET', '/api/test'),
                new Response(500, [], json_encode(['message' => 'Internal server error']))
            ),
        ]);

        $result = $client->get('/api/test');

        $this->assertInstanceOf(ApiResponse::class, $result);
        $this->assertTrue($result->failed());
        $this->assertEquals(500, $result->statusCode());
    }

    public function test_get_base_url_returns_configured_url(): void
    {
        $client = new DzlyClient('https://api.example.com/', 'test-token');

        $this->assertEquals('https://api.example.com', $client->getBaseUrl());
    }

    public function test_base_url_trailing_slash_is_trimmed(): void
    {
        $client = new DzlyClient('https://api.example.com///', 'test-token');

        $this->assertEquals('https://api.example.com', $client->getBaseUrl());
    }
}
