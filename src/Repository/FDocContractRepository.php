<?php

namespace App\Repository;

use App\Entity\FDocContract;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @method FDocContract|null find($id, $lockMode = null, $lockVersion = null)
 * @method FDocContract|null findOneBy(array $criteria, array $orderBy = null)
 * @method FDocContract[]    findAll()
 * @method FDocContract[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FDocContractRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FDocContract::class);
    }
}
