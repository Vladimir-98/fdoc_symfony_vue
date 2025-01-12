<?php

namespace App\Service\FDoc\Mapper;

use App\Entity\FDocClientField;
use App\Service\FDoc\Model\Client;

class ClientMapper
{
    /**
     * @param FDocClientField $client
     * @param Client $model
     */
    public static function map(FDocClientField $client, Client $model): Client
    {
        $name = $client->getLastName() . ' ' . $client->getFirstName() . ' ' . $client->getMiddleName();

        return $model
            ->setId($client->getId())
            ->setName($name)
            ->setPhone($client->getPhoneNumber());
    }
}