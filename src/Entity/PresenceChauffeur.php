<?php

namespace App\Entity;

use App\Repository\PresenceChauffeurRepository;
use App\Traits\TimestampableTrait;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PresenceChauffeurRepository::class)]
#[ORM\HasLifecycleCallbacks]
class PresenceChauffeur
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'presences')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Chauffeur $chauffeur = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $datePresence = null;

    #[ORM\Column]
    private bool $present = true;

    #[ORM\Column(nullable: true)]
    private ?float $montantJour = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $observation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getChauffeur(): ?Chauffeur
    {
        return $this->chauffeur;
    }

    public function setChauffeur(?Chauffeur $chauffeur): static
    {
        $this->chauffeur = $chauffeur;

        return $this;
    }

    public function getDatePresence(): ?\DateTimeInterface
    {
        return $this->datePresence;
    }

    public function setDatePresence(\DateTimeInterface $datePresence): static
    {
        $this->datePresence = $datePresence;

        return $this;
    }

    public function isPresent(): bool
    {
        return $this->present;
    }

    public function setPresent(bool $present): static
    {
        $this->present = $present;

        return $this;
    }

    public function getMontantJour(): ?float
    {
        return $this->montantJour;
    }

    public function setMontantJour(?float $montantJour): static
    {
        $this->montantJour = $montantJour;

        return $this;
    }

    public function getObservation(): ?string
    {
        return $this->observation;
    }

    public function setObservation(?string $observation): static
    {
        $this->observation = $observation;

        return $this;
    }

    public function __toString(): string
    {
        return sprintf(
            '%s - %s',
            $this->chauffeur?->getNomComplet(),
            $this->datePresence?->format('d/m/Y')
        );
    }
}
