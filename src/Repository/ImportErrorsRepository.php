<?php

namespace App\Repository;

use App\Entity\ImportErrors;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ImportErrors>
 *
 * @method ImportErrors|null find($id, $lockMode = null, $lockVersion = null)
 * @method ImportErrors|null findOneBy(array $criteria, array $orderBy = null)
 * @method ImportErrors[]    findAll()
 * @method ImportErrors[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ImportErrorsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ImportErrors::class);
    }

//    /**
//     * @return ImportErrors[] Returns an array of ImportErrors objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('i')
//            ->andWhere('i.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('i.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?ImportErrors
//    {
//        return $this->createQueryBuilder('i')
//            ->andWhere('i.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
