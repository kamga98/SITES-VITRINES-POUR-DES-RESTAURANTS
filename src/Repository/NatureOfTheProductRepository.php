<?php

namespace App\Repository;

use App\Entity\NatureOfTheProduct;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NatureOfTheProduct>
 *
 * @method NatureOfTheProduct|null find($id, $lockMode = null, $lockVersion = null)
 * @method NatureOfTheProduct|null findOneBy(array $criteria, array $orderBy = null)
 * @method NatureOfTheProduct[]    findAll()
 * @method NatureOfTheProduct[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NatureOfTheProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, NatureOfTheProduct::class);
    }

//    /**
//     * @return NatureOfTheProduct[] Returns an array of NatureOfTheProduct objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('n.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?NatureOfTheProduct
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
