<?php

declare(strict_types=1);

namespace Dzly\Exceptions;

class NotFoundException extends DzlyException
{
    public function __construct(string $message = 'The requested resource was not found.')
    {
        parent::__construct($message, 404);
    }
}

