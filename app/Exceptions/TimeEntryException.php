<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class TimeEntryException extends Exception
{
    /**
     * @param  array<string, array<int, string>>  $errors
     */
    public function __construct(
        string $message = 'Time entry validation failed',
        int $code = 422,
        ?Exception $previous = null,
        private readonly array $errors = []
    ) {
        parent::__construct($message, $code, $previous);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
