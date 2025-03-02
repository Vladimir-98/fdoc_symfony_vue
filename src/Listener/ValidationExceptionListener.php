<?php

namespace App\Listener;

use App\Response\ErrorResponse;
use App\Model\ErrorValidationDetails;
use App\Exception\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class ValidationExceptionListener
{
    private SerializerInterface $serializer;

    public function __construct(SerializerInterface $serializer)
    {
        $this->serializer = $serializer;
    }

    public function __invoke(ExceptionEvent $event): void
    {
        $throwable = $event->getThrowable();
        if (!($throwable instanceof ValidationException)) {
            return;
        }

        $data = $this->serializer->serialize(
            new ErrorResponse(
                $throwable->getMessage(),
                $this->formatViolations($throwable->getViolations())
            ), JsonEncoder::FORMAT,
        );

        $event->setResponse(new JsonResponse($data, Response::HTTP_BAD_REQUEST, [], true));
    }

    private function formatViolations(ConstraintViolationListInterface $violations): array
    {
        $details = [];

        /** @var ConstraintViolationInterface $violation */
        foreach ($violations as $violation) {
            $errorsValidationsDetails = new ErrorValidationDetails();
            $errorsValidationsDetails->addError($violation->getPropertyPath(), $violation->getMessage());
            $details[] = $errorsValidationsDetails->getError();
        }

        return $details;
    }
}
