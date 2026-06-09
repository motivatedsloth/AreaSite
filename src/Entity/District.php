<?php

namespace App\Entity;

use App\Repository\DistrictRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DistrictRepository::class)]
class District
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $url = null;

    #[ORM\Column(length: 10)]
    private ?string $district_number = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $meeting_day_time = null;

    #[ORM\ManyToOne]
    private ?MeetingLocation $location = null;

    #[ORM\ManyToOne]
    private ?User $contact = null;

    #[ORM\ManyToMany(targetEntity: Meeting::class, mappedBy: 'districts')]
    private Collection $meetings;

    /**
     * @var Collection<int, MeetingLocation>
     */
    #[ORM\ManyToMany(targetEntity: MeetingLocation::class, mappedBy: 'district')]
    private Collection $meetingLocations;

    public function __construct()
    {
        $this->meetings = new ArrayCollection();
        $this->meetingLocations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): static
    {
        $this->url = $url;

        return $this;
    }

    public function getDistrictNumber(): ?string
    {
        return $this->district_number;
    }

    public function setDistrictNumber(string $district_number): static
    {
        $this->district_number = $district_number;

        return $this;
    }

    public function getMeetingDayTime(): ?string
    {
        return $this->meeting_day_time;
    }

    public function setMeetingDayTime(?string $meeting_day_time): static
    {
        $this->meeting_day_time = $meeting_day_time;

        return $this;
    }

    public function getLocation(): ?MeetingLocation
    {
        return $this->location;
    }

    public function setLocation(?MeetingLocation $location): static
    {
        $this->location = $location;

        return $this;
    }

    public function getContact(): ?User
    {
        return $this->contact;
    }

    public function setContact(?User $contact): static
    {
        $this->contact = $contact;

        return $this;
    }

    /**
     * @return Collection<int, Meeting>
     */
    public function getMeetings(): Collection
    {
        return $this->meetings;
    }

    public function addMeeting(Meeting $meeting): static
    {
        if (!$this->meetings->contains($meeting)) {
            $this->meetings->add($meeting);
        }

        return $this;
    }

    public function removeMeeting(Meeting $meeting): static
    {
        $this->meetings->removeElement($meeting);

        return $this;
    }

    /**
     * @return Collection<int, MeetingLocation>
     */
    public function getMeetingLocations(): Collection
    {
        return $this->meetingLocations;
    }

    public function addMeetingLocation(MeetingLocation $meetingLocation): static
    {
        if (!$this->meetingLocations->contains($meetingLocation)) {
            $this->meetingLocations->add($meetingLocation);
            $meetingLocation->addDistrict($this);
        }

        return $this;
    }

    public function removeMeetingLocation(MeetingLocation $meetingLocation): static
    {
        if ($this->meetingLocations->removeElement($meetingLocation)) {
            $meetingLocation->removeDistrict($this);
        }

        return $this;
    }
}
