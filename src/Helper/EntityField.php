<?php

namespace App\Helper;

use ReflectionClass;
use Doctrine\Common\Proxy\Proxy;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Common\Collections\Collection;

class EntityField
{

    public function __construct(private EntityManagerInterface $em)
    {
    }

    /**
     * Получить массив ключ значение: ['fdoc_client_field_lastName' => 'Admin']
     *
     * @param object $entity
     * @param array $requiredFields
     * @return array
     */
    public function entityToArray(object $entity, array $requiredFields = []): array
    {
        if (!$entity) return [];

        if ($entity instanceof Proxy) {
            $this->em->initializeObject($entity);
        }

        $className = (new ReflectionClass($entity))->getShortName();
        $prefix = strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $className));

        $reflectionClass = new ReflectionClass($entity);
        $properties = $reflectionClass->getProperties(\ReflectionProperty::IS_PRIVATE | \ReflectionProperty::IS_PROTECTED);

        $data = [];
        foreach ($properties as $property) {

            $name = $property->getName();

            if ($name == 'id' || (!empty($requiredFields) && !in_array($name, $requiredFields))) {
                continue;
            }

            $property->setAccessible(true);
            $value = $property->getValue($entity);

            if (is_object($value)) {
                if ($value instanceof Collection) {
                    continue;
                }

                if ($value instanceof \DateTimeInterface) {
                    $formattedDate = $value->format('d m Y');
                    $data[$prefix . '_' . $name] = $formattedDate;
                    continue;
                }

                continue;
            }

            $data[$prefix . '_' . $name] = $value;
        }

        return $data;
    }

    /**
     * Получить массив ключ и его перевод: ['fdoc_client_field_commissionCost' => 'Стоимость комиссии']
     *
     * @param object $entity
     * @param array $requiredFields
     * @return array
     */
    public function getFields(object $entity, array $requiredFields = []): array
    {
        $fields = $this->entityToArray($entity, $requiredFields);

        $data = [];
        foreach ($fields as $key => $value) {
            $data[$key] = Lang::trans($key);
        }

        return $data;
    }
}