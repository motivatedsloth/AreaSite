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
 * Class to represent the meetings day and time
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
class DaysTimes implements MeetingProxyInterface {

    /** @var array $days **/
    public const DAYS = [
        "Sunday",
        "Monday",
        "Tuesday",
        "Wednesday",
        "Thursday",
        "Friday",
        "Saturday"
    ];

    private string $day;

    private string $start;

    private string $stop;

    public function __construct(Meeting $meeting = null)
    {
        if($meeting){
            $this->setDay($meeting->getDay());
            $this->setStart($meeting->getStart());
            $this->setStop($this->getStop());
        }
    }

    public function getDay(): array
    {
        return explode(",", $this->day);
    }

    public function setDay(array $day): static
    {
        $this->day = join(",", $day);

        return $this;
    }

    public function getStart(): ?\DateTimeInterface
    {
        if(isset($this->start)){
            return $this->getDateTime()->setTime(...explode(":", $this->start));
        }
        return null;
    }

    public function setStart(?\DateTimeInterface $start): static
    {

        if($start){
            $this->start = $start->format("H:i");
        }

        return $this;
    }

    public function getStop(): ?\DateTimeInterface
    {
        if(isset($this->stop)){
            return $this->getDateTime()->setTime(...explode(":", $this->stop));
        }
        return null;
    }

    public function setStop(?\DateTimeInterface $stop): static
    {
        if($stop){
            $this->stop = $stop->format("H:i");
        }

        return $this;
    }

    private function getDateTime(): \DateTime
    {
        $dt = new \DateTime();
        $dt->setDate(2000, 1, 1);
        return $dt;
    }

    public function hydrate(Meeting $meeting): Meeting
    {
        $meeting->setDay($this->getDay());
        $meeting->setStart($this->getStart());
        $meeting->setStop($this->getStop());
        return $meeting;
    }
}

