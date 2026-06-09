<?php

namespace App\Entity;

use App\Repository\MeetingLocationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: MeetingLocationRepository::class)]
class MeetingLocation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 128, nullable: true)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $address = null;

    #[ORM\Column]
    private ?float $longitude = null;

    #[ORM\Column]
    private ?float $latitude = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

    #[ORM\Column(length: 256, unique: true)]
    private ?string $placeId = null;
    
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $validated = null;

    #[ORM\OneToMany(mappedBy: 'location', targetEntity: Meeting::class)]
    #[ORM\OrderBy(["day" => "ASC"])]
    private Collection $meetings;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $maps_uri = null;

    #[ORM\Column]
    private ?bool $locality = false;

    #[ORM\ManyToOne(inversedBy: 'meetingLocations')]
    private ?User $user = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $types = null;

    /**
     * @var Collection<int, District>
     */
    #[ORM\ManyToMany(targetEntity: District::class, inversedBy: 'meetingLocations')]
    private Collection $district;

    public function __construct()
    {
        $this->meetings = new ArrayCollection();
        $this->district = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(string $address): static
    {
        $this->address = $address;

        return $this;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function setLongitude(float $longitude): static
    {
        $this->longitude = $longitude;

        return $this;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function setLatitude(float $latitude): static
    {
        $this->latitude = $latitude;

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

    public function getPlaceId(): ?string
    {
        return $this->placeId;
    }

    public function setPlaceId(string $placeId): static
    {
        $this->placeId = $placeId;

        return $this;
    }

    public function getValidated(): ?\DateTimeInterface
    {
        return $this->validated;
    }

    public function setValidated(\DateTimeInterface $validated): static
    {
        $this->validated = $validated;

        return $this;
    }

    /**
     * @return Collection<int, Meeting>
     */
    public function getMeetings(): Collection
    {
        return $this->meetings;
    }

    public function addMeeting(Meeting $meeting): self
    {
        if (!$this->meetings->contains($meeting)) {
            $this->meetings->add($meeting);
            $meeting->setLocation($this);
        }

        return $this;
    }

    public function removeMeeting(Meeting $meeting): self
    {
        if ($this->meetings->removeElement($meeting)) {
            // set the owning side to null (unless already changed)
            if ($meeting->getLocation() === $this) {
                $meeting->setLocation(null);
            }
        }

        return $this;
    }

    public function getMapsUri(): ?string
    {
        return $this->maps_uri;
    }

    public function setMapsUri(?string $maps_uri): static
    {
        $this->maps_uri = $maps_uri;

        return $this;
    }

    public function isLocality(): ?bool
    {
        return $this->locality;
    }

    public function setLocality(bool $locality): static
    {
        $this->locality = $locality;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function __toString(): string{
        $name = $this->name ? $this->name . ", " : ""; 
        return "<span class=\"location\">" . $name . $this->address .  "</span>";
    }

    public function getTypes(): ?array
    {
        if(is_null($this->types)) return [];
        return $this->types;
    }

    public function setTypes(?array $types): static
    {
        $this->types = $types;

        return $this;
    }

    /**
     * @return Collection<int, District>
     */
    public function getDistrict(): Collection
    {
        return $this->district;
    }

    public function addDistrict(District $district): static
    {
        if (!$this->district->contains($district)) {
            $this->district->add($district);
        }

        return $this;
    }

    public function removeDistrict(District $district): static
    {
        $this->district->removeElement($district);

        return $this;
    }
}
