<?php

namespace App\Entity;

use App\Repository\MeetingFeedRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MeetingFeedRepository::class)]
class MeetingFeed
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $importer = null;

    #[ORM\Column(length: 255)]
    private ?string $url = null;

    #[ORM\Column]
    private ?bool $active = null;

    #[ORM\OneToMany(mappedBy: 'feed', targetEntity: ImportErrors::class)]
    private Collection $importErrors;

    public function __construct()
    {
        $this->importErrors = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getImporter(): ?string
    {
        return $this->importer;
    }

    public function setImporter(string $importer): static
    {
        $this->importer = $importer;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(string $url): static
    {
        $this->url = $url;

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->active;
    }

    public function setActive(bool $active): static
    {
        $this->active = $active;

        return $this;
    }

    /**
     * @return Collection<int, ImportErrors>
     */
    public function getImportErrors(): Collection
    {
        return $this->importErrors;
    }

    public function addImportError(ImportErrors $importError): static
    {
        if (!$this->importErrors->contains($importError)) {
            $this->importErrors->add($importError);
            $importError->setFeed($this);
        }

        return $this;
    }

    public function removeImportError(ImportErrors $importError): static
    {
        if ($this->importErrors->removeElement($importError)) {
            // set the owning side to null (unless already changed)
            if ($importError->getFeed() === $this) {
                $importError->setFeed(null);
            }
        }

        return $this;
    }
}
