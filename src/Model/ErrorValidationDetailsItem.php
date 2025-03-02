<?php

declare(strict_types=1);

namespace App\Model;

class ErrorValidationDetailsItem
{
    private string $field;
    private string $message;

    public function __construct(string $field, string $message)
    {
        $this->message = $message;
        $this->field = $field;
    }

    public function getField(): string
    {
        return $this->field;
    }

    public function getMessage(): string
    {
        return $this->message;
    }
}
