<?php

namespace App\Validator\Constraints;

use App\Repository\UserRepository;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

class LoginValidValidator extends ConstraintValidator
{
    private UserRepository $userRepository;
    private UserPasswordEncoderInterface $passwordEncoder;

    public function __construct(UserRepository $userRepository, UserPasswordEncoderInterface $passwordEncoder)
    {
        $this->userRepository = $userRepository;
        $this->passwordEncoder = $passwordEncoder;
    }

    public function validate($value, Constraint $constraint): void
    {
        if (!$constraint instanceof LoginValid) {
            throw new UnexpectedTypeException($constraint, LoginValid::class);
        }

        $email = $this->context->getObject()->email ?? null;
        $password = $this->context->getObject()->password ?? null;

        if (null === $value || '' === $value || !$email || !$password) {
            return;
        }

        $user = $this->userRepository->findOneBy(['email' => $email]);

        if (!$user || !$this->passwordEncoder->isPasswordValid($user, $password)) {
            $this->context->buildViolation($constraint->message)
                ->addViolation();
        }
    }
}


