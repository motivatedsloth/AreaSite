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
use App\Entity\MeetingProxyInterface;

/**
 * class to represent basic meeting information
 *
 * @author Alan Buss <al@constellationwebservices.com>
 */
class MeetingInformation implements MeetingProxyInterface {

    private ?string $name = null;
  
    private ?string $description = null;

    private ?string $group_number = null;

    private array $types = [];

    public function __construct(Meeting $meeting = null)
    {
        if($meeting){
            $this->name = $meeting->getName();
            $this->description = $meeting->getDescription();
            $this->group_number = $meeting->getGroupNumber();
            $this->types = $meeting->getTypes();
        }
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getGroupNumber(): ?string
    {
        return $this->group_number;
    }

    public function setGroupNumber(?string $group_number): static
    {
        $this->group_number = $group_number;

        return $this;
    }

    public function getTypes(): array
    {
        return $this->types;
    }

    public function setTypes(array $types): static
    {
        $this->types = $types;

        return $this;
    }

    public function hydrate(Meeting $meeting): Meeting
    {
        $meeting->setName($this->name);
        $meeting->setDescription($this->description);
        $meeting->setGroupNumber($this->group_number);
        $meeting->setTypes($this->types);
        return $meeting;
    }
}

