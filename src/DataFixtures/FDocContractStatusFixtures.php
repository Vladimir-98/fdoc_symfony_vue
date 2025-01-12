<?php

namespace App\DataFixtures;

use App\Entity\FDocContractStatus;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;

class FDocContractStatusFixtures extends Fixture implements FixtureGroupInterface
{
    /**
     * php bin/console doctrine:fixtures:load --env=dev --group=group_fd_contract__status --append -vvv
     * @return string[]
     */
    public static function getGroups(): array
    {
        return ['group_fd_contract__status'];
    }

    public function load(ObjectManager $manager): void
    {
        $names = ['создан', 'на проверке', 'отправлен', 'отклонен', 'подписан'];

        $fDCSRep = $manager->getRepository(FDocContractStatus::class);

        foreach ($names as $name) {

            if (!$fDCSRep->findOneBy(['name' => $name])) {

                $link = new FDocContractStatus();
                $link->setName($name);

                $manager->persist($link);
            }
        }

        $manager->flush();
    }
}