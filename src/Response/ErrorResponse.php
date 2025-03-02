<?php

namespace App\Response;

use App\Model\ErrorDetails;

class ErrorResponse extends BaseResponse
{
    /**
     * @var ErrorDetails []|array
     */
    private ErrorDetails|array $errors;

    public function __construct(
        string $message,
        array|ErrorDetails $errors,
        bool $status = false
    )
    {
        $this->errors = $errors;
        parent::__construct($status, $message);
    }

    /**
     * @return bool
     */
    public function getStatus(): bool
    {
        return $this->status;
    }

    /**
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @return ErrorDetails []|array
     */
    public function getErrors(): ErrorDetails|array
    {
        return $this->errors;
    }

}
