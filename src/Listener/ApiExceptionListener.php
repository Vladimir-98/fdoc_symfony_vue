<?php

namespace App\Listener;

use Psr\Log\LoggerInterface;
use App\Response\ErrorResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\ExceptionHandler\ExceptionMapping;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use App\ExceptionHandler\ExceptionMappingResolver;
use Symfony\Component\Security\Core\Exception\AuthenticationException;

class ApiExceptionListener
{
    private ExceptionMappingResolver $resolver;
    private LoggerInterface $logger;
    private SerializerInterface $serializer;
    private bool $isDebug;

    public function __construct(
        ExceptionMappingResolver $resolver,
        LoggerInterface $logger,
        SerializerInterface $serializer,
        bool $isDebug
    )
    {
        $this->isDebug = $isDebug;
        $this->serializer = $serializer;
        $this->logger = $logger;
        $this->resolver = $resolver;
    }

    public function __invoke(ExceptionEvent $event): void
    {
        $throwable = $event->getThrowable();

        if ($this->isSecurityException($throwable)) {
            return;
        }

        $mapping = $this->resolver->resolve($throwable::class);
        if (null === $mapping) {
            $mapping = ExceptionMapping::fromCode(Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        if ($mapping->getCode() >= Response::HTTP_INTERNAL_SERVER_ERROR || $mapping->isLoggable()) {
            $this->logger->error($throwable->getMessage(), [
                'trace' => $throwable->getTraceAsString(),
                'previous' => null !== $throwable->getPrevious() ? $throwable->getPrevious()->getMessage() : '',
            ]);
        }

        $message = $mapping->isHidden() && !$this->isDebug
            ? Response::$statusTexts[$mapping->getCode()]
            : $throwable->getMessage();

        $errors = $this->isDebug ? ['trace' => $throwable->getTraceAsString()] : [];

        $data = $this->serializer->serialize(new ErrorResponse($message, $errors), JsonEncoder::FORMAT);

        $event->setResponse(new JsonResponse($data, $mapping->getCode(), [], true));
    }

    private function isSecurityException(\Throwable $throwable): bool
    {
        return $throwable instanceof AuthenticationException;
    }
}
