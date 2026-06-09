<?php
/*
 * This file is part of the constellation/area package.
 *
 * (c) Constellation Web Services, LLC <http://www.constellationwebservices.com/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace App\Importer;

use App\Importer\MappingInterface;
use App\Repository\MeetingSlugRepository;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use App\Repository\MeetingRepository;
use App\Entity\MeetingFeed;
use App\Entity\Meeting;
use App\Entity\MeetingSlug;
use App\Entity\MeetingProxyInterface;
use App\Repository\TransactionsRepository;
use App\Entity\Transactions;
use App\Entity\PlaceId;
use App\Importer\MappingFactory;
use App\Entity\TransactionStatus;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\ImportErrors;

/**
 * Import unknown meetings, refresh existing meetings
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
class MeetingImporter {

    private MappingInterface $mapping;

    private MeetingFeed $feed;

    public function __construct(
        private MeetingSlugRepository $slug_repo,
        private HttpClientInterface $client,
        private MeetingRepository $meeting_repo,
        private MappingFactory $factory,
        private TransactionsRepository $transactions_repo,
        private EntityManagerInterface $entity_manager,
    )
    {
    }

    /**
     * import meetings from a feed
     *
     * @param MeetingFeed $feed
     *
     */
    public function import(MeetingFeed $feed) :void
    {
        $this->feed = $feed;

        $mappingClass = $feed->getImporter();
        $this->mapping = $this->factory->create($mappingClass);

        $data = json_decode($this->client->request(
            "GET",
            $feed->getUrl()
        )->getContent());

        foreach($data as $meeting){
            try{
                $this->process($meeting);
            }catch(\Exception $e){
                $importError = new ImportErrors();
                $importError->setError($e->getMessage());
                $importError->setMeeting(json_decode(json_encode($meeting), true));
                $importError->setFeed($this->feed);
                $this->entity_manager->persist($importError);
                $this->entity_manager->flush();
            }
        }
    }

    /**
     * match source and slug, find matching meeting
     * @param \StdClass $meeting
     */
    public function process(\StdClass $meeting): void
    {
        $this->mapping->setMeeting($meeting);

        if($feedMeeting = $this->slug_repo->findOneByFeedAndSlug($this->feed, $this->mapping->getSlug())){
            $meeting = $feedMeeting->getMeeting();
        }else{

            $feedMeeting = new MeetingSlug();
            $feedMeeting->setSlug($this->mapping->getSlug());
            $feedMeeting->setFeed($this->feed);

            $dt = $this->mapping->getDaysTimes();
            $location = $this->mapping->getLocation();
            //2025-07-29 can't check this way as some alano clubs have multiple meetings at the same time and location
            //if($meeting = $this->meeting_repo->findOneByDayTimeLocation($dt, $location)){
            //    $feedMeeting->setMaster(false);
            //}else{
                $meeting = new Meeting();
                $feedMeeting->setMaster(true);
            //}
            $feedMeeting->setMeeting($meeting);
        }

        $feedMeeting->setCheckedAt(new \DateTimeImmutable());
        $this->entity_manager->persist($feedMeeting);
        
        if(!$feedMeeting->isMaster()){
            $this->entity_manager->flush();
            return;
        } 

        foreach(MeetingProxyInterface::MEETING_CLASSES as $class){
            $existing = new $class($meeting);
            $parts = explode("\\", $class);
            $func = "get" . array_pop($parts);
            /** @var MeetingProxyInterface */
            $update = $this->mapping->$func();
            if(serialize($existing) != serialize($update)){
                $transaction = $this->createTransaction($meeting, $update);
                $update->hydrate($meeting);
                try{
                    $this->entity_manager->persist($meeting);
                    $transaction->setStatus(TransactionStatus::COMMITTED);
                }catch(\Exception $e){
                    $transaction->setStatus(TransactionStatus::ERROR);
                    $transaction->setError($e->getMessage());
                }
            }
        }
        $this->entity_manager->flush();
    }

    protected function createTransaction(Meeting $meeting, MeetingProxyInterface $update): Transactions
    {
        $transaction = new Transactions();
        $transaction
            ->setFeed($this->feed)
            ->setMeeting($meeting)
            ->setData(serialize($update));
        $this->entity_manager->persist($transaction);
        return $transaction;
    }
}

