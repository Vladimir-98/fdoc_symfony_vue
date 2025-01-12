<?php

namespace App\Repository;

use App\Entity\FDocTemplate;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @method FDocTemplate|null find($id, $lockMode = null, $lockVersion = null)
 * @method FDocTemplate|null findOneBy(array $criteria, array $orderBy = null)
 * @method FDocTemplate[]    findAll()
 * @method FDocTemplate[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FDocTemplateRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FDocTemplate::class);
    }

}
