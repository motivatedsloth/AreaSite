<?php

namespace App\Entity;

use App\Repository\MeetingRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[ORM\Entity(repositoryClass: MeetingRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Meeting
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $name = null;
  
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::SIMPLE_ARRAY)]
    private array $day = [];

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTimeInterface $start = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $stop = null;

    #[ORM\Column(type: Types::SIMPLE_ARRAY)]
    private array $types = [];

    #[ORM\ManyToOne(inversedBy: 'meetings')]
    private ?MeetingLocation $location = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $updated = null;

    #[ORM\Column(length: 128, nullable: true)]
    private ?string $group_number = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;

    #[ORM\ManyToMany(targetEntity: District::class, inversedBy: 'meetings')]
    private Collection $districts;

    #[ORM\ManyToMany(targetEntity: Intergroup::class, mappedBy: 'meetings')]
    private Collection $intergroups;

    #[ORM\ManyToOne(inversedBy: 'meetings')]
    private ?Group $organizing_group = null;

    #[ORM\Column]
    private ?bool $virtual_only = false;

    #[ORM\Column]
    private ?bool $disbanded = false;

    #[ORM\OneToMany(mappedBy: 'meeting', targetEntity: Transactions::class)]
    private Collection $transactions;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $conference_url = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $conference_url_notes = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $conference_phone = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $conference_phone_notes = null;

    
    public function __construct()
    {
        $this->districts = new ArrayCollection();
        $this->intergroups = new ArrayCollection();
        $this->transactions = new ArrayCollection();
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

    public function getDay(): array
    {
        return $this->day;
    }

    public function setDay(array $day): static
    {
        $this->day = $day;

        return $this;
    }

    public function getStart(): ?\DateTimeInterface
    {
        return $this->start;
    }

    public function setStart(\DateTimeInterface $start): static
    {
        $this->start = $start;

        return $this;
    }

    public function getStop(): ?\DateTimeInterface
    {
        return $this->stop;
    }

    public function setStop(?\DateTimeInterface $stop): static
    {
        $this->stop = $stop;

        return $this;
    }

    public function addType(string $type){
        if(array_search($type, $this->types) === false){
            $this->types[] = $type;
        }
        asort($this->types);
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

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

    public function getUpdated(): ?\DateTimeInterface
    {
        return $this->updated;
    }

    public function setUpdated(\DateTimeInterface $updated): static
    {
        $this->updated = $updated;

        return $this;
    }

    #[ORM\PrePersist]
    public function nowUpdated(): void
    {
        $this->updated = new \DateTime();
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

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }

    /**
     * @return Collection<int, District>
     */
    public function getDistricts(): Collection
    {
        return $this->districts;
    }

    public function addDistrict(District $district): static
    {
        if (!$this->districts->contains($district)) {
            $this->districts->add($district);
            $district->addMeeting($this);
        }

        return $this;
    }

    public function removeDistrict(District $district): static
    {
        if ($this->districts->removeElement($district)) {
            $district->removeMeeting($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Intergroup>
     */
    public function getIntergroups(): Collection
    {
        return $this->intergroups;
    }

    public function addIntergroup(Intergroup $intergroup): static
    {
        if (!$this->intergroups->contains($intergroup)) {
            $this->intergroups->add($intergroup);
            $intergroup->addMeeting($this);
        }

        return $this;
    }

    public function removeIntergroup(Intergroup $intergroup): static
    {
        if ($this->intergroups->removeElement($intergroup)) {
            $intergroup->removeMeeting($this);
        }

        return $this;
    }

    public function getOrganizingGroup(): ?Group
    {
        return $this->organizing_group;
    }

    public function setOrganizingGroup(?Group $organizing_group): static
    {
        $this->organizing_group = $organizing_group;

        return $this;
    }

    public function isVirtualOnly(): ?bool
    {
        return $this->virtual_only;
    }

    public function setVirtualOnly(bool $virtual_only): static
    {
        $this->virtual_only = $virtual_only;

        return $this;
    }

    public function isDisbanded(): ?bool
    {
        return $this->disbanded;
    }

    public function setDisbanded(bool $disbanded): static
    {
        $this->disbanded = $disbanded;

        return $this;
    }

    /**
     * @return Collection<int, Transactions>
     */
    public function getTransactions(): Collection
    {
        return $this->transactions;
    }

    public function addTransaction(Transactions $transaction): static
    {
        if (!$this->transactions->contains($transaction)) {
            $this->transactions->add($transaction);
            $transaction->setMeeting($this);
        }

        return $this;
    }

    public function removeTransaction(Transactions $transaction): static
    {
        if ($this->transactions->removeElement($transaction)) {
            // set the owning side to null (unless already changed)
            if ($transaction->getMeeting() === $this) {
                $transaction->setMeeting(null);
            }
        }

        return $this;
    }

    public function getConferenceUrl(): ?string
    {
        return $this->conference_url;
    }

    public function setConferenceUrl(?string $conference_url): static
    {
        $this->conference_url = $conference_url;

        return $this;
    }

    public function getConferenceUrlNotes(): ?string
    {
        return $this->conference_url_notes;
    }

    public function setConferenceUrlNotes(?string $conference_url_notes): static
    {
        $this->conference_url_notes = $conference_url_notes;

        return $this;
    }

    public function getConferencePhone(): ?string
    {
        return $this->conference_phone;
    }

    public function setConferencePhone(?string $conference_phone): static
    {
        $this->conference_phone = $conference_phone;

        return $this;
    }

    public function getConferencePhoneNotes(): ?string
    {
        return $this->conference_phone_notes;
    }

    public function setConferencePhoneNotes(?string $conference_phone_notes): static
    {
        $this->conference_phone_notes = $conference_phone_notes;

        return $this;
    }

    public function __toString(): string
    {
        return $this->name . " - " . $this->location->getName() . " - " . $this->location->getAddress();
    }
}
