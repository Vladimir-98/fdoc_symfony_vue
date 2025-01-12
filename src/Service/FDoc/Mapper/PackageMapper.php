<?php

namespace App\Service\FDoc\Mapper;

use DateTime;
use App\Entity\FDocContract;
use App\Service\FDoc\Model\Package;

class PackageMapper
{
    /**
     * @param FDocContract $fDocContract
     * @param Package $model
     * @return Package
     */
    public static function map(FDocContract $fDocContract, Package $model): Package
    {
        $date = new DateTime();
        $name = $fDocContract->getTemplate()->getName();

        $formattedDate = $date->format('d.m.Y');
        $name = str_replace('.pdf', '', $name) . ' от ' . $formattedDate;

        return $model
            ->setId($fDocContract->getContractNumber())
            ->setName($name);
    }
}