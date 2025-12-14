<?php

declare(strict_types=1);

namespace Dzly\Tests\Unit;

use Dzly\Exceptions\AuthenticationException;
use Dzly\Exceptions\DzlyException;
use Dzly\Exceptions\NotFoundException;
use Dzly\Exceptions\ValidationException;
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

    public function test_get_request_returns_json_response(): void
    {
        $expectedData = ['data' => ['id' => 1, 'name' => 'Test']];
        $client = $this->createClientWithMockHandler([
            new Response(200, [], json_encode($expectedData)),
        ]);

        $result = $client->get('/api/test');

        $this->assertEquals($expectedData, $result);
    }

    public function test_post_request_returns_json_response(): void
    {
        $expectedData = ['data' => ['id' => 1, 'name' => 'Created']];
        $client = $this->createClientWithMockHandler([
            new Response(201, [], json_encode($expectedData)),
        ]);

        $result = $client->post('/api/test', ['name' => 'Created']);

        $this->assertEquals($expectedData, $result);
    }

    public function test_put_request_returns_json_response(): void
    {
        $expectedData = ['data' => ['id' => 1, 'name' => 'Updated']];
        $client = $this->createClientWithMockHandler([
            new Response(200, [], json_encode($expectedData)),
        ]);

        $result = $client->put('/api/test/1', ['name' => 'Updated']);

        $this->assertEquals($expectedData, $result);
    }

    public function test_delete_request_returns_json_response(): void
    {
        $expectedData = ['message' => 'Deleted successfully'];
        $client = $this->createClientWithMockHandler([
            new Response(200, [], json_encode($expectedData)),
        ]);

        $result = $client->delete('/api/test/1');

        $this->assertEquals($expectedData, $result);
    }

    public function test_handles_authentication_exception(): void
    {
        $this->expectException(AuthenticationException::class);

        $client = $this->createClientWithMockHandler([
            new ClientException(
                'Unauthorized',
                new Request('GET', '/api/test'),
                new Response(401, [], json_encode(['message' => 'Invalid token']))
            ),
        ]);

        $client->get('/api/test');
    }

    public function test_handles_not_found_exception(): void
    {
        $this->expectException(NotFoundException::class);

        $client = $this->createClientWithMockHandler([
            new ClientException(
                'Not Found',
                new Request('GET', '/api/test/999'),
                new Response(404, [], json_encode(['message' => 'Resource not found']))
            ),
        ]);

        $client->get('/api/test/999');
    }

    public function test_handles_validation_exception(): void
    {
        $this->expectException(ValidationException::class);

        $client = $this->createClientWithMockHandler([
            new ClientException(
                'Validation Error',
                new Request('POST', '/api/test'),
                new Response(422, [], json_encode([
                    'message' => 'Validation failed',
                    'errors' => ['email' => ['Email is required']],
                ]))
            ),
        ]);

        $client->post('/api/test', []);
    }

    public function test_handles_generic_client_exception(): void
    {
        $this->expectException(DzlyException::class);

        $client = $this->createClientWithMockHandler([
            new ClientException(
                'Server Error',
                new Request('GET', '/api/test'),
                new Response(500, [], json_encode(['message' => 'Internal server error']))
            ),
        ]);

        $client->get('/api/test');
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

