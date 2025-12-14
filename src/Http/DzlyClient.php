<?php

declare(strict_types=1);

namespace Dzly\Http;

use Dzly\Contracts\HttpClientInterface;
use Dzly\Exceptions\AuthenticationException;
use Dzly\Exceptions\DzlyException;
use Dzly\Exceptions\NotFoundException;
use Dzly\Exceptions\ValidationException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\GuzzleException;

class DzlyClient implements HttpClientInterface
{
    protected Client $client;
    protected string $baseUrl;
    protected string $token;

    public function __construct(string $baseUrl, string $token)
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->token = $token;

        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'headers' => $this->getDefaultHeaders(),
            'timeout' => 30,
        ]);
    }

    protected function getDefaultHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->token,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    public function get(string $endpoint, array $query = []): array
    {
        return $this->request('GET', $endpoint, ['query' => $query]);
    }

    public function post(string $endpoint, array $data = []): array
    {
        return $this->request('POST', $endpoint, ['json' => $data]);
    }

    public function put(string $endpoint, array $data = []): array
    {
        return $this->request('PUT', $endpoint, ['json' => $data]);
    }

    public function delete(string $endpoint): array
    {
        return $this->request('DELETE', $endpoint);
    }

    protected function request(string $method, string $endpoint, array $options = []): array
    {
        try {
            $response = $this->client->request($method, $endpoint, $options);
            $body = $response->getBody()->getContents();

            return json_decode($body, true) ?? [];
        } catch (ClientException $e) {
            $this->handleClientException($e);
        } catch (GuzzleException $e) {
            throw new DzlyException(
                'API request failed: ' . $e->getMessage(),
                $e->getCode()
            );
        }
    }

    protected function handleClientException(ClientException $e): never
    {
        $response = $e->getResponse();
        $statusCode = $response->getStatusCode();
        $body = json_decode($response->getBody()->getContents(), true) ?? [];
        $message = $body['message'] ?? $e->getMessage();

        throw match ($statusCode) {
            401 => new AuthenticationException($message),
            404 => new NotFoundException($message),
            422 => new ValidationException($message, $body['errors'] ?? []),
            default => new DzlyException($message, $statusCode, null, $body),
        };
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }
}

