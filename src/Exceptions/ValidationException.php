<?php

declare(strict_types=1);

namespace Dzly\Exceptions;

class ValidationException extends DzlyException
{
    protected array $errors = [];

    public function __construct(string $message = 'Validation failed.', array $errors = [])
    {
        parent::__construct($message, 422, null, $errors);
        $this->errors = $errors;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}

