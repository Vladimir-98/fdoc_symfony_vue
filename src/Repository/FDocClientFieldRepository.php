<?php

namespace App\Repository;

use App\Entity\FDocClientField;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @method FDocClientField|null find($id, $lockMode = null, $lockVersion = null)
 * @method FDocClientField|null findOneBy(array $criteria, array $orderBy = null)
 * @method FDocClientField[]    findAll()
 * @method FDocClientField[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FDocClientFieldRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FDocClientField::class);
    }
}
