<?php

namespace App\Repository;

use App\Entity\MeetingLocation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MeetingLocation>
 *
 * @method MeetingLocation|null find($id, $lockMode = null, $lockVersion = null)
 * @method MeetingLocation|null findOneBy(array $criteria, array $orderBy = null)
 * @method MeetingLocation[]    findAll()
 * @method MeetingLocation[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class MeetingLocationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MeetingLocation::class);
    }

    //    /**
    //     * @return MeetingLocation[] Returns an array of MeetingLocation objects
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

    //Locations by distance from: SELECT *, ST_Distance_Sphere( point(-90.8058099, 43.4316089), point(longitude, latitude) ) as dst FROM `meeting_location` WHERE 1 ORDER BY dst;
    //https://www.doctrine-project.org/projects/doctrine-orm/en/3.5/cookbook/dql-user-defined-functions.html#dql-user-defined-functions
    //https://www.doctrine-project.org/projects/doctrine-orm/en/3.5/reference/native-sql.html
    //https://stackoverflow.com/questions/10053358/measuring-the-distance-between-two-coordinates-in-php

    public function persist(MeetingLocation $location, bool $flush = false): void 
    {
        $em = $this->getEntityManager();
        $em->persist($location);
        if($flush) $em->flush();
        return;
    }

    public function findLocationsWithoutMeetings(){
        return $this->createQueryBuilder('ml')
                    ->leftJoin('ml.meetings', 'm')
                    ->where('m is null')
                    ->getQuery()
                    ->getResult();
    }

    public function findOneByPlaceId($placeId): ?MeetingLocation
    {
        return $this->createQueryBuilder('m')
                    ->andWhere('m.placeId = :val')
                    ->setParameter('val', $placeId)
                    ->getQuery()
                    ->getOneOrNullResult()
                ;
    }
}
