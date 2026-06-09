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

use App\Entity\DaysTimes;
use App\Entity\MeetingInformation;
use App\Entity\VirtualInfo;
use App\Entity\LocationName;
use App\Entity\PlaceId;
use App\Entity\MeetingLocation;

/**
 * class Interface for importer mapping
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
interface MappingInterface 
{
    public function getMeeting(): \StdClass;
    
    public function setMeeting(\StdClass $meeting): static;

    public function getSlug(): string;

    public function getDaysTimes() :DaysTimes;

    public function getMeetingInformation() :MeetingInformation;

    public function getPlaceId(): PlaceId;

    public  function  getLocation(): MeetingLocation;

    public function getVirtualInfo() :VirtualInfo;
}

