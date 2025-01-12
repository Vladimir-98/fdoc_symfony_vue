<?php

namespace App\Exception;

use RuntimeException;
use Throwable;

class RequestBodyConvertException extends RuntimeException
{
    public function __construct(Throwable $prev)
    {
        parent::__construct('Error request body', 0, $prev);
    }
}