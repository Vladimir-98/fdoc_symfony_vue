<?php

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;


/**
 * @Annotation
 */
class LoginValid extends Constraint
{
    public string $message = 'Invalid credentials';
}
