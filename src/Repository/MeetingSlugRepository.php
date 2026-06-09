<?php

namespace App\Repository;

use App\Entity\MeetingSlug;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Meeting;
use App\Entity\MeetingFeed;

/**
 * @extends ServiceEntityRepository<MeetingSlug>
 *
 * @method MeetingSlug|null find($id, $lockMode = null, $lockVersion = null)
 * @method MeetingSlug|null findOneBy(array $criteria, array $orderBy = null)
 * @method MeetingSlug[]    findAll()
 * @method MeetingSlug[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class MeetingSlugRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MeetingSlug::class);
    }

//    /**
//     * @return MeetingSlug[] Returns an array of MeetingSlug objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('m.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

    public function persist(MeetingSlug $meeting_slug, $flush = false): void
    {
        $em = $this->getEntityManager();
        $em->persist($meeting_slug);
        if($flush) $em->flush();
        return;
    }

    public function findOneByFeedAndSlug(MeetingFeed $feed, string $slug): ?MeetingSlug
    {
        $meeting_slug = $this->createQueryBuilder('m')
            ->andWhere('m.feed = :feed')
            ->andWhere('m.slug = :slug')
            ->setParameter('feed', $feed)
            ->setParameter('slug', $slug)
            ->getQuery()
            ->getOneOrNullResult()
        ;
        return $meeting_slug;
    }
}
