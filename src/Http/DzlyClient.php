<?php

declare(strict_types=1);

namespace Dzly\Http;

use Dzly\Contracts\HttpClientInterface;
use Dzly\Exceptions\DzlyException;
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

    public function get(string $endpoint, array $query = []): ApiResponse
    {
        return $this->request('GET', $endpoint, ['query' => $query]);
    }

    public function post(string $endpoint, array $data = []): ApiResponse
    {
        return $this->request('POST', $endpoint, ['json' => $data]);
    }

    public function put(string $endpoint, array $data = []): ApiResponse
    {
        return $this->request('PUT', $endpoint, ['json' => $data]);
    }

    public function delete(string $endpoint): ApiResponse
    {
        return $this->request('DELETE', $endpoint);
    }

    protected function request(string $method, string $endpoint, array $options = []): ApiResponse
    {
        try {
            $response = $this->client->request($method, $endpoint, $options);
            $body = json_decode($response->getBody()->getContents(), true) ?? [];

            return ApiResponse::success($body);
        } catch (ClientException $e) {
            return $this->handleClientException($e);
        } catch (GuzzleException $e) {
            throw new DzlyException(
                'API request failed: ' . $e->getMessage(),
                $e->getCode()
            );
        }
    }

    protected function handleClientException(ClientException $e): ApiResponse
    {
        $response = $e->getResponse();
        $statusCode = $response->getStatusCode();
        $body = json_decode($response->getBody()->getContents(), true) ?? [];

        return match ($statusCode) {
            400, 422 => ApiResponse::validationError($body),
            401 => ApiResponse::authError($body),
            404 => ApiResponse::notFoundError($body),
            default => ApiResponse::error($statusCode, $body),
        };
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }
}

