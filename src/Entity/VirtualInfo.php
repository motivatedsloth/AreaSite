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

/**
 * Class to represent virtual meeting data
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
class VirtualInfo implements MeetingProxyInterface {

    private ?string $virtual_info = null;

    public function __construct(Meeting $meeting = null)
    {
        if($meeting){
            $this->virtual_info = $meeting->getVirtualInfo();
        }
    }

    public function getVirtualInfo(): ?string
    {
        return $this->virtual_info;
    }

    public function setVirtualInfo(?string $virtual_info): static
    {
        $this->virtual_info = $virtual_info;

        return $this;
    }

    public function hydrate(Meeting $meeting): Meeting
    {
        $meeting->setVirtualInfo($this->virtual_info);

        return $meeting;
    }

}

