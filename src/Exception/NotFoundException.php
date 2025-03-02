<?php

namespace App\Exception;

class NotFoundException extends \RuntimeException
{
    public function __construct()
    {
        parent::__construct('Object not found!');
    }
}
