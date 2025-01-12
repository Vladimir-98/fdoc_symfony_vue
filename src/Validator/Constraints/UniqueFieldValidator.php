<?php


namespace App\Validator\Constraints;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class UniqueFieldValidator extends ConstraintValidator
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function validate($value, Constraint $constraint)
    {
        if (!$constraint instanceof UniqueField) {
            throw new UnexpectedTypeException($constraint, UniqueField::class);
        }

        if (null === $value || '' === $value) {
            return;
        }

        $formEntity = $this->context->getRoot()->getData();

        $field = $this->context->getObject()->getName();
        $entityId = $formEntity->getId();
        $repository = $this->entityManager->getRepository(get_class($formEntity));

        $existingEntity = $repository->findOneBy([$field => $value]);

        if ($existingEntity && $existingEntity->getId() !== $entityId) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ key }}', $field)
                ->addViolation();
        }
    }
}
