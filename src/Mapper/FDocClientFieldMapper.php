<?php


namespace App\Mapper;

use App\DTO\ClientDTO;
use App\Entity\FDocClientField;

class FDocClientFieldMapper
{

    public static function map(FDocClientField &$clientField, ClientDTO $clientDTO): void
    {
        $clientField
            ->setPropertyType($clientDTO->getPropertyType())
            ->setFirstName($clientDTO->getFirstName())
            ->setLastName($clientDTO->getLastName())
            ->setMiddleName($clientDTO->getMiddleName())
            ->setBirthDate(new \DateTime($clientDTO->getBirthDate()))
            ->setPassportSeriesNumber($clientDTO->getPassportSeriesNumber())
            ->setPassportIssuedDate(new \DateTime($clientDTO->getPassportIssuedDate()))
            ->setPassportDepartmentCode($clientDTO->getPassportDepartmentCode())
            ->setPassportIssuedBy($clientDTO->getPassportIssuedBy())
            ->setRegistrationAddress($clientDTO->getRegistrationAddress())
            ->setPhoneNumber($clientDTO->getPhoneNumber())
            ->setEmail($clientDTO->getEmail())
            ->setObjectAddress($clientDTO->getObjectAddress())
            ->setCadastralNumber($clientDTO->getCadastralNumber())
            ->setLandCadastralNumber($clientDTO->getLandCadastralNumber())
            ->setPropertyCost($clientDTO->getPropertyCost())
            ->setCommissionCost($clientDTO->getCommissionCost());
    }

}