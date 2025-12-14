<?php

declare(strict_types=1);

namespace Dzly;

use Dzly\Contracts\HttpClientInterface;
use Dzly\Http\DzlyClient;
use Dzly\Resources\CannedReplies;
use Dzly\Resources\ContactGroups;
use Dzly\Resources\Contacts;
use Dzly\Resources\Messages;
use Dzly\Resources\Templates;

class Dzly
{
    protected HttpClientInterface $client;
    protected ?Contacts $contacts = null;
    protected ?ContactGroups $contactGroups = null;
    protected ?Messages $messages = null;
    protected ?Templates $templates = null;
    protected ?CannedReplies $cannedReplies = null;

    public function __construct(string $baseUrl, string $token)
    {
        $this->client = new DzlyClient($baseUrl, $token);
    }

    /**
     * Create a new Dzly instance with a custom HTTP client.
     */
    public static function withClient(HttpClientInterface $client): self
    {
        $instance = new self('', '');
        $instance->client = $client;

        return $instance;
    }

    /**
     * Get the Contacts resource.
     */
    public function contacts(): Contacts
    {
        if ($this->contacts === null) {
            $this->contacts = new Contacts($this->client);
        }

        return $this->contacts;
    }

    /**
     * Get the Contact Groups resource.
     */
    public function contactGroups(): ContactGroups
    {
        if ($this->contactGroups === null) {
            $this->contactGroups = new ContactGroups($this->client);
        }

        return $this->contactGroups;
    }

    /**
     * Get the Messages resource.
     */
    public function messages(): Messages
    {
        if ($this->messages === null) {
            $this->messages = new Messages($this->client);
        }

        return $this->messages;
    }

    /**
     * Get the Templates resource.
     */
    public function templates(): Templates
    {
        if ($this->templates === null) {
            $this->templates = new Templates($this->client);
        }

        return $this->templates;
    }

    /**
     * Get the Canned Replies (Automated Replies) resource.
     */
    public function cannedReplies(): CannedReplies
    {
        if ($this->cannedReplies === null) {
            $this->cannedReplies = new CannedReplies($this->client);
        }

        return $this->cannedReplies;
    }

    /**
     * Get the HTTP client.
     */
    public function getClient(): HttpClientInterface
    {
        return $this->client;
    }
}

