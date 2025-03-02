<?php


namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class NotBlankStrict extends Constraint
{
    public string $message = 'This value should not be blank';
}