<?php

namespace App\Entity;

use App\Repository\ImportErrorsRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

#[ORM\Entity(repositoryClass: ImportErrorsRepository::class)]
class ImportErrors
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'importErrors')]
    private ?MeetingFeed $feed = null;

    #[ORM\Column]
    private array $meeting = [];

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $error = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFeed(): ?MeetingFeed
    {
        return $this->feed;
    }

    public function setFeed(?MeetingFeed $feed): static
    {
        $this->feed = $feed;

        return $this;
    }

    public function getMeeting(): array
    {
        return $this->meeting;
    }

    public function setMeeting(array $meeting): static
    {
        $this->meeting = $meeting;

        return $this;
    }

    public function getError(): ?string
    {
        return $this->error;
    }

    public function setError(string $error): static
    {
        $this->error = $error;

        return $this;
    }
}
