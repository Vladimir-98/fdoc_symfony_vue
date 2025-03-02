<?php


namespace App\Validator\Constraints;

use App\Entity\FDoc;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class UniqueFDocUserIdValidator extends ConstraintValidator
{
    private RequestStack $requestStack;
    private EntityManagerInterface $entityManager;

    public function __construct(
        RequestStack $requestStack,
        EntityManagerInterface $entityManager
    )
    {
        $this->requestStack = $requestStack;
        $this->entityManager = $entityManager;
    }

    public function validate($value, Constraint $constraint)
    {
        if (null === $value || '' === $value) {
            return;
        }

        $request = $this->requestStack->getCurrentRequest();
        $id = $request->attributes->get('id') ?? null;

        if(!$user = $this->entityManager->getRepository(User::class)->findOneBy(['id' => $value])){
            $this->context->buildViolation($constraint->messageNoSuchUser)->addViolation();
        }

        if($this->entityManager->getRepository(FDoc::class)->findOneBy(['id' => $id, 'user' => $user])){
            return;
        }

        if ($this->entityManager->getRepository(FDoc::class)->findOneBy(['user' => $user])) {
            $this->context->buildViolation($constraint->message)->addViolation();
        }
    }
}
