<?php

namespace App\Service\FDoc\Model;

use InvalidArgumentException;
use ReflectionClass;

class BaseModel
{
    /**
     * @return array
     */
    public function toArray(): array
    {
        $reflection = new ReflectionClass($this);
        $properties = $reflection->getProperties();
        $array = [];

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $array[$property->getName()] = $property->getValue($this);
        }

        return $array;
    }

    /**
     * @param $file
     */
    protected function checkedBase64($file)
    {
        $decodedFile = base64_decode($file, true);
        if ($decodedFile === false) {
            throw new InvalidArgumentException('Invalid Base64 string.');
        }

        if (strpos($decodedFile, '%PDF') !== 0) {
            throw new InvalidArgumentException('The provided file is not a valid PDF.');
        }
    }

    /**
     * @param $phone
     * @return string
     */
    protected function replacePhone($phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);

        return strlen($phone) === 11 ? '+7' . substr($phone, 1) : '';
    }
}
