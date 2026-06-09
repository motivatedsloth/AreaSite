<?php
/*
 * This file is part of the constellation/area package.
 *
 * (c) Constellation Web Services, LLC <http://www.constellationwebservices.com/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace App\Importer\Mapping;

use App\Importer\MappingInterface;
use App\Entity\DaysTimes;
use App\Entity\MeetingInformation;
use App\Entity\VirtualInfo;
use App\Importer\MeetingLocationImporter;
use App\Entity\MeetingLocation;
use App\Entity\PlaceId;

/**
 * mapping for area meeting feed
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
class Area implements MappingInterface {

    private \StdClass $meeting;

    public function __construct(
        private MeetingLocationImporter $location_import,
    ){
    }

    public function getMeeting(): \StdClass
    {
        return $this->meeting;
    }

    public function setMeeting(\StdClass $meeting) :static
    {
        $this->meeting = $meeting;

        return $this;
    }

    public function getSlug(): string
    {
        return $this->meeting->slug;
    }

    public function getDaysTimes() :DaysTimes
    {
        $dt = new DaysTimes();
        $st = new \DateTime();
        $tm = explode(":", $this->meeting->time);
        $st->setTime($tm[0], $tm[1]);
        $dt->setDay($this->meeting->day);
        $dt->setStart($st);
        return $dt;
    }

    public function getMeetingInformation() :MeetingInformation
    {
        $mi = new MeetingInformation();
        $mi->setName($this->meeting->name);
        $mi->setDescription($this->meeting->notes);
        $mi->setGroupNumber($this->meeting->group_number);
        $mi->setTypes($this->meeting->types);
        return $mi;
    }

    public function getTextSearch() :string
    {
        return $this->meeting->address . ", " . $this->meeting->city . ", " . $this->meeting->state . ", " . $this->meeting->postal_code;
    }

    public function getLocationName() :string
    {
        return $this->meeting->location;
    }

    public  function  getLocation(): MeetingLocation
    {
        return $this->location_import->import($this->getTextSearch(), $this->getLocationName());
    }

    public  function getPlaceId(): PlaceId
    {
        return new PlaceId($this->getLocation());
    }

    public function getVirtualInfo() :VirtualInfo
    {
        $vi = new VirtualInfo();
        if(stripos($this->meeting->notes, "zoom") || stripos($this->meeting->notes, "meet.google")){
            $vi->setVirtualInfo($this->meeting->notes);
        }
        return $vi;
    }
}

