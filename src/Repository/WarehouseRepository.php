<?php

namespace App\Repository;

use App\Entity\Warehouse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Warehouse>
 */
class WarehouseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Warehouse::class);
    }

    /**
     * Find all active warehouses
     *
     * @return Warehouse[]
     */
    public function findActiveWarehouses(): array
    {
        return $this->createQueryBuilder('w')
            ->andWhere('w.isActive = :active')
            ->setParameter('active', true)
            ->orderBy('w.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find warehouses with capacity greater than specified
     *
     * @return Warehouse[]
     */
    public function findByMinimumCapacity(int $minCapacity): array
    {
        return $this->createQueryBuilder('w')
            ->andWhere('w.capacity >= :capacity')
            ->setParameter('capacity', $minCapacity)
            ->orderBy('w.capacity', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find warehouses established after a certain date
     *
     * @return Warehouse[]
     */
    public function findEstablishedAfter(\DateTimeInterface $date): array
    {
        return $this->createQueryBuilder('w')
            ->andWhere('w.establishedDate >= :date')
            ->setParameter('date', $date)
            ->orderBy('w.establishedDate', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
