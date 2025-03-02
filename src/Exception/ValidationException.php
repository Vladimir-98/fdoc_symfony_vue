<?php

namespace App\Exception;

use App\Helper\Lang;
use RuntimeException;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class ValidationException extends RuntimeException
{
    private ConstraintViolationListInterface $violations;

    public function __construct(ConstraintViolationListInterface $violations)
    {
        $this->violations = $violations;
        parent::__construct(Lang::trans('Validation failed'));
    }

    public function getViolations(): ConstraintViolationListInterface
    {
        return $this->violations;
    }
}