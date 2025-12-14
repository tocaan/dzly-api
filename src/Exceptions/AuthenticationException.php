<?php

declare(strict_types=1);

namespace Dzly\Exceptions;

class AuthenticationException extends DzlyException
{
    public function __construct(string $message = 'Authentication failed. Please check your API token.')
    {
        parent::__construct($message, 401);
    }
}

