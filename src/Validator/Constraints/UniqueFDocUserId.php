<?php


namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class UniqueFDocUserId extends Constraint
{
    public string $message = 'This user is already assigned';
    public string $messageNoSuchUser = 'There is no such user';
}
