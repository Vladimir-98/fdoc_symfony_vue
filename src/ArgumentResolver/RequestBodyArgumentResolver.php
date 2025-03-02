<?php

namespace App\ArgumentResolver;

use App\DTO\RequestBodyDTO;
use App\Exception\RequestBodyConvertException;
use App\Exception\ValidationException;
use ReflectionClass;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ArgumentValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class RequestBodyArgumentResolver implements ArgumentValueResolverInterface
{
    public function __construct(
        private SerializerInterface $serializer,
        private ValidatorInterface $validator
    )
    {
    }

    public function supports(Request $request, ArgumentMetadata $argument)
    {
        try {
            $reflectionClass = new ReflectionClass($argument->getType());

            if ($reflectionClass->isSubclassOf(RequestBodyDTO::class)) {

                return true;
            }
        } catch (\ReflectionException $e) {
            return false;
        }
        return false;
    }

    public function resolve(Request $request, ArgumentMetadata $argument): array
    {
        try {
            $model = $this->serializer->deserialize(
                $request->getContent(),
                $argument->getType(),
                JsonEncoder::FORMAT
            );

        }catch (\Throwable $throwable){
            throw new RequestBodyConvertException($throwable);
        }

        $errors = $this->validator->validate($model);

        if (count($errors) > 0) {
            throw new ValidationException($errors);
        }

        return [$model];
    }
}
