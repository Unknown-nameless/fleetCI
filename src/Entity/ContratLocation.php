<?php

namespace App\Entity;

use App\Enum\ContratStatut;
use App\Repository\ContratLocationRepository;
use App\Traits\TimestampableTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ContratLocationRepository::class)]
#[ORM\Table(name: 'contrats')]
#[ORM\HasLifecycleCallbacks]
class ContratLocation
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id=null;

    #[ORM\Column(length:30,unique:true)]
    private ?string $numero=null;

    #[ORM\Column(type:Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateContrat=null;

    #[ORM\ManyToOne(inversedBy:'contrats')]
    #[ORM\JoinColumn(nullable:false)]
    private ?Client $client=null;

    #[ORM\ManyToOne(inversedBy:'contrats')]
    #[ORM\JoinColumn(nullable:false)]
    private ?Vehicule $vehicule=null;

    #[ORM\Column(type:Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateDepart=null;

    #[ORM\Column(type:Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateRetourPrevue=null;

    #[ORM\Column(type:Types::DATE_MUTABLE,nullable:true)]
    private ?\DateTimeInterface $dateRetourEffective=null;

    #[ORM\Column]
    private int $kmDepart=0;

    #[ORM\Column(nullable:true)]
    private ?int $kmRetour=null;

    #[ORM\Column]
    private float $prixJournalier=0;

    #[ORM\Column]
    private int $nombreJours=1;

    #[ORM\Column]
    private float $montantHT=0;

    #[ORM\Column]
    private float $remise=0;

    #[ORM\Column]
    private float $tva=18;

    #[ORM\Column]
    private float $montantTTC=0;

    #[ORM\Column]
    private float $caution=0;

    #[ORM\Column]
    private float $montantPaye=0;

    #[ORM\Column]
    private float $resteAPayer=0;

    #[ORM\Column(enumType:ContratStatut::class)]
    private ContratStatut $statut=ContratStatut::BROUILLON;

    #[ORM\Column(type:Types::TEXT,nullable:true)]
    private ?string $observations=null;

    /**
     * @var Collection<int,Paiement>
     */
    #[ORM\OneToMany(
        mappedBy:'contrat',
        targetEntity:Paiement::class
    )]
    private Collection $paiements;

    /**
     * @var Collection<int, ContratChauffeur>
     */
    #[ORM\OneToMany(
        mappedBy: 'contrat',
        targetEntity: ContratChauffeur::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $contratChauffeurs;

    public function __construct()
    {
        $this->paiements=new ArrayCollection();
        $this->contratChauffeurs = new ArrayCollection();
    }    public function getId(): ?int
{
    return $this->id;
}

    public function getNumero(): ?string
    {
        return $this->numero;
    }

    public function setNumero(string $numero): static
    {
        $this->numero = strtoupper($numero);

        return $this;
    }

    public function getDateContrat(): ?\DateTimeInterface
    {
        return $this->dateContrat;
    }

    public function setDateContrat(?\DateTimeInterface $dateContrat): static
    {
        $this->dateContrat = $dateContrat;

        return $this;
    }

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(?Client $client): static
    {
        $this->client = $client;

        return $this;
    }

    public function getVehicule(): ?Vehicule
    {
        return $this->vehicule;
    }

    public function setVehicule(?Vehicule $vehicule): static
    {
        $this->vehicule = $vehicule;

        return $this;
    }

    public function getDateDepart(): ?\DateTimeInterface
    {
        return $this->dateDepart;
    }

    public function setDateDepart(?\DateTimeInterface $dateDepart): static
    {
        $this->dateDepart = $dateDepart;

        return $this;
    }

    public function getDateRetourPrevue(): ?\DateTimeInterface
    {
        return $this->dateRetourPrevue;
    }

    public function setDateRetourPrevue(?\DateTimeInterface $dateRetourPrevue): static
    {
        $this->dateRetourPrevue = $dateRetourPrevue;

        return $this;
    }

    public function getDateRetourEffective(): ?\DateTimeInterface
    {
        return $this->dateRetourEffective;
    }

    public function setDateRetourEffective(?\DateTimeInterface $dateRetourEffective): static
    {
        $this->dateRetourEffective = $dateRetourEffective;

        return $this;
    }

    public function getKmDepart(): int
    {
        return $this->kmDepart;
    }

    public function setKmDepart(int $kmDepart): static
    {
        $this->kmDepart = $kmDepart;

        return $this;
    }

    public function getKmRetour(): ?int
    {
        return $this->kmRetour;
    }

    public function setKmRetour(?int $kmRetour): static
    {
        $this->kmRetour = $kmRetour;

        return $this;
    }

    public function getPrixJournalier(): float
    {
        return $this->prixJournalier;
    }

    public function setPrixJournalier(float $prixJournalier): static
    {
        $this->prixJournalier = $prixJournalier;

        return $this;
    }

    public function getNombreJours(): int
    {
        return $this->nombreJours;
    }

    public function setNombreJours(int $nombreJours): static
    {
        $this->nombreJours = max(1, $nombreJours);

        return $this;
    }

    public function getRemise(): float
    {
        return $this->remise;
    }

    public function setRemise(float $remise): static
    {
        $this->remise = $remise;

        return $this;
    }

    public function getTva(): float
    {
        return $this->tva;
    }

    public function setTva(float $tva): static
    {
        $this->tva = $tva;

        return $this;
    }

    public function getCaution(): float
    {
        return $this->caution;
    }

    public function setCaution(float $caution): static
    {
        $this->caution = $caution;

        return $this;
    }

    public function getStatut(): ContratStatut
    {
        return $this->statut;
    }

    public function setStatut(ContratStatut $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getObservations(): ?string
    {
        return $this->observations;
    }

    public function setObservations(?string $observations): static
    {
        $this->observations = $observations;

        return $this;
    }

    /**
     * @return Collection<int, Paiement>
     */
    public function getPaiements(): Collection
    {
        return $this->paiements;
    }

    public function addPaiement(Paiement $paiement): static
    {
        if (!$this->paiements->contains($paiement)) {
            $this->paiements->add($paiement);
            $paiement->setContrat($this);
        }

        return $this;
    }

    public function removePaiement(Paiement $paiement): static
    {
        if ($this->paiements->removeElement($paiement)) {
            if ($paiement->getContrat() === $this) {
                $paiement->setContrat(null);
            }
        }

        return $this;
    }

    /**
     * Nombre de jours de location.
     */
    public function calculerNombreJours(): int
    {
        if ($this->dateDepart === null || $this->dateRetourPrevue === null) {
            return 0;
        }

        return max(
            1,
            $this->dateDepart->diff($this->dateRetourPrevue)->days
        );
    }

    /**
     * Montant HT.
     */
    public function getMontantHT(): float
    {
        return ($this->prixJournalier * $this->calculerNombreJours()) - $this->remise;
    }

    /**
     * Montant TVA.
     */
    public function getMontantTVA(): float
    {
        return $this->getMontantHT() * ($this->tva / 100);
    }

    /**
     * Montant TTC.
     */
    public function getMontantTTC(): float
    {
        return $this->getMontantHT() + $this->getMontantTVA();
    }

    /**
     * Total payé.
     */
    public function getMontantPaye(): float
    {
        return array_sum(
            $this->paiements
                ->map(fn (Paiement $paiement) => $paiement->getMontant())
                ->toArray()
        );
    }

    /**
     * Solde restant.
     */
    public function getResteAPayer(): float
    {
        return $this->getMontantTTC() - $this->getMontantPaye();
    }

    public function estSolde(): bool
    {
        return $this->getResteAPayer() <= 0;
    }

    public function estEnCours(): bool
    {
        return $this->statut === ContratStatut::EN_COURS;
    }

    public function estTermine(): bool
    {
        return $this->statut === ContratStatut::TERMINE;
    }

    public function estAnnule(): bool
    {
        return $this->statut === ContratStatut::ANNULE;
    }

    public function estEnRetard(): bool
    {
        if ($this->dateRetourPrevue === null) {
            return false;
        }

        if ($this->dateRetourEffective !== null) {
            return $this->dateRetourEffective > $this->dateRetourPrevue;
        }

        return new \DateTime() > $this->dateRetourPrevue;
    }

    public function __toString(): string
    {
        return $this->numero ?? '';
    }

    #[ORM\PrePersist]
    public function prePersist(): void
    {
        if ($this->getCreatedAt() === null) {
            $this->setCreatedAt(new \DateTimeImmutable());
        }
    }

    #[ORM\PreUpdate]
    public function preUpdate(): void
    {
        $this->setUpdatedAt(new \DateTimeImmutable());
    }

    public function getContratChauffeurs(): Collection
    {
        return $this->contratChauffeurs;
    }

    public function addContratChauffeur(ContratChauffeur $contratChauffeur): static
    {
        if (!$this->contratChauffeurs->contains($contratChauffeur)) {
            $this->contratChauffeurs->add($contratChauffeur);
            $contratChauffeur->setContrat($this);
        }

        return $this;
    }

    public function removeContratChauffeur(ContratChauffeur $contratChauffeur): static
    {
        if ($this->contratChauffeurs->removeElement($contratChauffeur)) {
            if ($contratChauffeur->getContrat() === $this) {
                $contratChauffeur->setContrat(null);
            }
        }

        return $this;
    }
}
