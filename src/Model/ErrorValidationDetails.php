<?php

namespace App\Model;

class ErrorValidationDetails
{
    /**
     * @var ErrorValidationDetailsItem
     */
    private ErrorValidationDetailsItem $error;

    public function addError(string $field, string $message): void
    {
        $this->error = new ErrorValidationDetailsItem($field, $message);
    }

    /**
     * @return ErrorValidationDetailsItem
     */
    public function getError(): ErrorValidationDetailsItem
    {
        return $this->error;
    }
}
