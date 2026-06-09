<?php

namespace App\Repository;

use App\Entity\Meeting;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\DaysTimes;
use App\Entity\MeetingLocation;
use Doctrine\ORM\QueryBuilder;

/**
 * @extends ServiceEntityRepository<Meeting>
 *
 * @method Meeting|null find($id, $lockMode = null, $lockVersion = null)
 * @method Meeting|null findOneBy(array $criteria, array $orderBy = null)
 * @method Meeting[]    findAll()
 * @method Meeting[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class MeetingRepository extends ServiceEntityRepository
{

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Meeting::class);
    }

    public function persist(Meeting $meeting, bool $flush = false): void
    {
        $em = $this->getEntityManager();
        $em->persist($meeting);
        if($flush) $em->flush();
        return;
    }

    public function findOneByDayTimeLocation(DaysTimes $daytime, MeetingLocation $location): ?Meeting
    {
        $qb = $this->createQueryBuilder('m')
            ->andWhere('m.day = :day')
            ->andWhere('m.start = :start')
            ->andWhere('m.location = :location')
            ->setParameter('day', join(",", $daytime->getDay()))
            ->setParameter('start', $daytime->getStart())
            ->setParameter('location', $location);
        $query = $qb->getQuery();
        //echo $query->getSQL() . "\n";
        return $query->getOneOrNullResult();
    }

    /**
     * @return Meeting[]
     */
    public function todaysMeetings(\DateTime $dt){
        $dt->setTime(0,0);
        $qb = $this->baseQuery($dt);
        return $qb->getQuery()->getResult();
    }

    /**
     * @return Meeting[]
     */
    public function findMeetings(float $north, float $south, float $east, float $west, \DateTime $dt){
        $qb = $this->baseQuery($dt)
                   ->andWhere('l.longitude > :west')
                   ->andWhere('l.longitude < :east')
                   ->andWhere('l.latitude > :south')
                   ->andWhere('l.latitude < :north')
                   ->setParameter('west', $west)
                   ->setParameter('east', $east)
                   ->setParameter('south', $south)
                   ->setParameter('north', $north);
        return $qb->getQuery()->getResult();
    }

    /**
     * @return Meeting[]
     */
    public function findOnline(\DateTime $dt){
        $qb = $this->baseQuery($dt)
            ->andWhere('m.conference_url IS NOT null OR m.conference_phone IS NOT null');
        return $qb->getQuery()->getResult();
    }

    /**
     *
     * @return QueryBuilder
     */
    public function baseQuery(\DateTime $dt){
        $day = $dt->format('w');
        $qb = $this->createQueryBuilder('m')
                   ->join('m.location',  'l');
                   $qb->where($qb->expr()->like('m.day', ':day'))
                   ->andWhere('m.start >= :time')
                   ->setParameter('day', "%" . $day . "%")
                   ->setParameter('time', $dt)
                   ->orderBy('m.start');
               return $qb;
    }

    public function moveMeetings(MeetingLocation $from, MeetingLocation $to){
        return $this->createQueryBuilder('ml')
                    ->update(Meeting::class, 'm')
                    ->set('m.location', ':to')
                    ->where('m.location = :from')
                    ->setParameter(':from', $from)
                    ->setParameter(':to', $to)
                    ->getQuery()
                    ->getResult();

    }

    public function savedTypes(){
        $tps = $this->createQueryBuilder('m')
                    ->select('m.types')
                    ->distinct()
                    ->getQuery()
                    ->getResult();
        $ret = [];
        foreach($tps as $set){
            foreach($set['types'] as $type){
                $ret[$type] = true;
            }
        }
        $ret = array_keys($ret);
        asort($ret);
        return $ret;
    }

//    /**
//     * @return Meeting[] Returns an array of Meeting objects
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

//    public function findOneBySomeField($value): ?Meeting
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
