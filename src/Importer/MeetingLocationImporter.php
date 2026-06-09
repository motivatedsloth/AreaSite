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

use App\Entity\MeetingLocation;
use App\Repository\MeetingLocationRepository;
use App\GeoCoding\LocationServiceInterface;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Class to turn an address or location into a MeetingLocation entity
 * Will save to database if a new location or return existing location if it
 * already exists
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
class MeetingLocationImporter {

    public function __construct(
        private LocationServiceInterface $locator,
        private MeetingLocationRepository $repository,
    ){
    }

    /**
     * Return a MeetingLocation entity for a provided address
     * provided name is saved with a new location only
     *
     * @param string $address
     * @param string $name
     * @return MeetingLocation
     */
    public function import(string $address, string $name = "") :MeetingLocation
    {
        try{
            $placeId = $this->locator->textSearch($address);
        }catch(\Exception $e){
            $placeId = $this->locator->textSearch($name . ", " . $address);
        }
        $location = $this->repository->findOneByPlaceId($placeId);
        if(!$location){
            $location = $this->importPlace($placeId);
        }
        return $location;
    }

    public function importPlace(string $placeid) :MeetingLocation
    {
            $place = $this->locator->placeDetail($placeid);
            $location = $this->hydrate($place, new MeetingLocation());
            $this->repository->persist($location, true);
            return $location;
    }

    /**
     * Refresh a MeetingLocation entity
     *
     * @param MeetingLocation $location
     * @return MeetingLocation
     */
    public function refresh(MeetingLocation $location) :MeetingLocation
    {
        $place = $this->locator->placeDetail($location->getPlaceId());
        $this->hydrate($place, $location);
        $this->manager->persist($location);
        $this->manager->flush();
        return $location;
    }

    protected function hydrate(\StdClass $place, MeetingLocation $location): MeetingLocation
    {
        $location->setPlaceId($place->id)
                 ->setAddress($place->formattedAddress)
                 ->setMapsUri($place->googleMapsUri)
                 ->setLatitude($place->location->latitude)
                 ->setLongitude($place->location->longitude)
                 ->setLocality(in_array("political", $place->types))
                 ->setValidated(new \DateTime());
        return $location;

    }
}

