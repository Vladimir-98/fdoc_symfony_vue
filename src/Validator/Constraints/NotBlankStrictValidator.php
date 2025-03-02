<?php

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class NotBlankStrictValidator extends ConstraintValidator
{
    public function validate($value, Constraint $constraint)
    {
        if (!$constraint instanceof NotBlankStrict) {
            throw new UnexpectedTypeException($constraint, NotBlankStrict::class);
        }

        if (null === $value || '' === $value || $value === 0 || $value === [] || $value === '0') {
            $this->context->buildViolation($constraint->message)
                ->addViolation();
        }
    }
}