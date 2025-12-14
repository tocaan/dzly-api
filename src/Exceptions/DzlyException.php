<?php

declare(strict_types=1);

namespace Dzly\Exceptions;

use Exception;

class DzlyException extends Exception
{
    protected array $responseData = [];

    public function __construct(string $message = '', int $code = 0, ?Exception $previous = null, array $responseData = [])
    {
        parent::__construct($message, $code, $previous);
        $this->responseData = $responseData;
    }

    public function getResponseData(): array
    {
        return $this->responseData;
    }
}

