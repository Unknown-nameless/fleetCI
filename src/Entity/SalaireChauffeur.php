<?php

namespace App\Entity;

use App\Repository\SalaireChauffeurRepository;
use App\Traits\TimestampableTrait;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SalaireChauffeurRepository::class)]
#[ORM\HasLifecycleCallbacks]
class SalaireChauffeur
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'salaires')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Chauffeur $chauffeur = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $periode = null;

    #[ORM\Column]
    private int $joursTravailles = 0;

    #[ORM\Column]
    private float $montant = 0;

    #[ORM\Column(nullable: true)]
    private ?float $prime = 0;

    #[ORM\Column(nullable: true)]
    private ?float $retenue = 0;

    #[ORM\Column(nullable: true)]
    private ?float $netAPayer = 0;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $observation = null;

    public function getId(): ?int { return $this->id; }

    public function getChauffeur(): ?Chauffeur { return $this->chauffeur; }

    public function setChauffeur(?Chauffeur $chauffeur): static
    {
        $this->chauffeur = $chauffeur;
        return $this;
    }

    public function getPeriode(): ?\DateTimeInterface { return $this->periode; }

    public function setPeriode(?\DateTimeInterface $periode): static
    {
        $this->periode = $periode;
        return $this;
    }

    public function getJoursTravailles(): int { return $this->joursTravailles; }

    public function setJoursTravailles(int $jours): static
    {
        $this->joursTravailles = $jours;
        return $this;
    }

    public function getMontant(): float { return $this->montant; }

    public function setMontant(float $montant): static
    {
        $this->montant = $montant;
        return $this;
    }

    public function getPrime(): ?float { return $this->prime; }

    public function setPrime(?float $prime): static
    {
        $this->prime = $prime;
        return $this;
    }

    public function getRetenue(): ?float { return $this->retenue; }

    public function setRetenue(?float $retenue): static
    {
        $this->retenue = $retenue;
        return $this;
    }

    public function getNetAPayer(): float
    {
        return ($this->montant + ($this->prime ?? 0)) - ($this->retenue ?? 0);
    }

    public function getObservation(): ?string { return $this->observation; }

    public function setObservation(?string $observation): static
    {
        $this->observation = $observation;
        return $this;
    }
}
