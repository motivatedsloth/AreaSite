<?php

namespace App\Repository;

use App\Entity\MeetingFeed;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MeetingFeed>
 *
 * @method MeetingFeed|null find($id, $lockMode = null, $lockVersion = null)
 * @method MeetingFeed|null findOneBy(array $criteria, array $orderBy = null)
 * @method MeetingFeed[]    findAll()
 * @method MeetingFeed[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class MeetingFeedRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MeetingFeed::class);
    }

    /**
     * @param string $value feed name to return
     *
     * @return MeetingFeed[] Returns an array of MeetingFeed objects
     */
    public function findByName($value): array
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.name = :val')
            ->setParameter('val', $value)
            ->orderBy('m.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }

//    public function findOneBySomeField($value): ?MeetingFeed
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
