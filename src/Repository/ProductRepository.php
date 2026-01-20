<?php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    /**
     * Find all available products
     *
     * @return Product[]
     */
    public function findAvailableProducts(): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.isAvailable = :available')
            ->setParameter('available', true)
            ->orderBy('p.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find products by tag
     *
     * @return Product[]
     */
    public function findByTag(string $tag): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.tags LIKE :tag')
            ->setParameter('tag', '%' . $tag . '%')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find products with low stock
     *
     * @return Product[]
     */
    public function findLowStockProducts(int $threshold = 10): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.stockQuantity <= :threshold')
            ->andWhere('p.isAvailable = :available')
            ->setParameter('threshold', $threshold)
            ->setParameter('available', true)
            ->orderBy('p.stockQuantity', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
