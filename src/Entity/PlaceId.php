<?php
/*
 * This file is part of the constellation/area package.
 *
 * (c) Constellation Web Services, LLC <http://www.constellationwebservices.com/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace App\Entity;

use App\Entity\MeetingProxyInterface;
use App\Entity\Meeting;
use App\Repository\MeetingLocationRepository;
use App\Entity\MeetingLocation;

/**
 * Class to represent place id to update meeting location
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
class PlaceId implements MeetingProxyInterface {

    private ?string $place_id = null;

    private ?MeetingLocation $location = null;


    public function __construct(Meeting|MeetingLocation $meeting = null)
    {
        if($meeting){
            if($meeting instanceof Meeting){
                $location = $meeting->getLocation();
            }else{
                $location = $meeting;
                $this->location = $location;
            }
            if($location){
                $this->place_id = $location->getPlaceId();
            }
        }
    }

    public function getPlaceId(): ?string
    {
        return $this->place_id;
    }

    public function setPlaceId(?string $place_id): static
    {
        $this->place_id = $place_id;

        return $this;
    }

    public function hydrate(Meeting $meeting): Meeting
    {

        $meeting->setLocation($this->location);

        return $meeting;
    }

    public function __serialize(): array
    {
        return ["placeId"=>$this->place_id];
    }

    public function __unserialize(array $data): void
    {
        $this->place_id = $data["placeId"];
    }
}

