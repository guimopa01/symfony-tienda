<?php

namespace App\Repository;

use App\Entity\Product;
use App\Service\CartService;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 */
class CartRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

   public function getFromCart(CartService $cart): array
    {
    $ids = array_keys($cart->getCart());

    if ($ids === []) {
        return [];
    }

    return $this->createQueryBuilder('p')
        ->andWhere('p.id IN (:ids)')
        ->setParameter('ids', $ids)
        ->getQuery()
        ->getResult();
    }

}
