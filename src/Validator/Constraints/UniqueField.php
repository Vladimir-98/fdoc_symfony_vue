<?php


namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

class UniqueField extends Constraint
{
    public string $message = 'This {{ key }} is already assigned';

    public string $field;

    public function validatedBy(): string
    {
        return static::class . 'Validator';
    }
}
