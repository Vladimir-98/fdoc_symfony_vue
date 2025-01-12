<?php

namespace App\Repository;

use App\Entity\FDocContractStatusHistory;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @method FDocContractStatusHistory|null find($id, $lockMode = null, $lockVersion = null)
 * @method FDocContractStatusHistory|null findOneBy(array $criteria, array $orderBy = null)
 * @method FDocContractStatusHistory[]    findAll()
 * @method FDocContractStatusHistory[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FDocContractStatusHistoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FDocContractStatusHistory::class);
    }

    /**
     * Поиск контрактов по интервалу времени и новому статусу
     *
     * @param int $minutes
     * @param int $newStatus
     * @return array
     */
    public function findContractsByIntervalAndStatus(int $minutes, int $newStatus): array
    {
        $now = new \DateTime();
        $to = (clone $now)->modify("-{$minutes} minutes");
        $from = (clone $to)->modify('-4 minute');

        return $this->createQueryBuilder('h')
            ->innerJoin('h.contract', 'f')
            ->andWhere('h.changedAt >= :from')
            ->andWhere('h.changedAt < :to')
            ->andWhere('h.newStatus = :newStatus')
            ->setParameter('from', $from)
            ->setParameter('to', $to)
            ->setParameter('newStatus', $newStatus)
            ->getQuery()
            ->getResult();
    }
}
