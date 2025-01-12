<?php

namespace App\Repository;

use App\Entity\FDoc;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @method FDoc|null find($id, $lockMode = null, $lockVersion = null)
 * @method FDoc|null findOneBy(array $criteria, array $orderBy = null)
 * @method FDoc[]    findAll()
 * @method FDoc[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FDocRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FDoc::class);
    }

}
