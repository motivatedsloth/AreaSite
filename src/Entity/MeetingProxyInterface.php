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

use App\Entity\Meeting;
use App\Entity\MeetingInformation;
use App\Entity\DaysTimes;
use App\Entity\VirtualInfo;
use App\Entity\PlaceId;

/**
 * interface for meeting proxy classes
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
interface MeetingProxyInterface {
    
    /** @const array classes used for meeting transactions - used in MeetingImporter **/
    public const MEETING_CLASSES = [
        MeetingInformation::class,
        DaysTimes::class,
        VirtualInfo::class,
        PlaceId::class,
    ];

    public function __construct(Meeting $meeting = null);

    public function hydrate(Meeting $meeting): Meeting;
}

