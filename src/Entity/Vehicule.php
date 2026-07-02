<?php

namespace App\Entity;

use App\Enum\VehiculeStatut;
use App\Repository\VehiculeRepository;
use App\Traits\TimestampableTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[ORM\Entity(repositoryClass: VehiculeRepository::class)]
#[ORM\Table(name: 'vehicules')]
#[ORM\HasLifecycleCallbacks]
#[Vich\Uploadable]
class Vehicule
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'vehicules')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Modele $modele = null;

    #[ORM\Column(length: 50, unique: true)]
    private ?string $immatriculation = null;

    #[ORM\Column(length: 100, unique: true)]
    private ?string $numeroChassis = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $numeroMoteur = null;

    #[ORM\Column(length: 50)]
    private ?string $couleur = null;

    #[ORM\Column]
    private int $kilometrage = 0;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateAcquisition = null;

    #[ORM\Column]
    private float $prixAchat = 0;

    #[ORM\Column]
    private float $tarifJour = 0;

    #[ORM\Column]
    private float $tarifSemaine = 0;

    #[ORM\Column]
    private float $tarifMois = 0;

    #[ORM\Column]
    private float $caution = 0;

    #[ORM\Column(enumType: VehiculeStatut::class)]
    private VehiculeStatut $statut = VehiculeStatut::DISPONIBLE;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    #[Vich\UploadableField(mapping: 'vehicule_images', fileNameProperty: 'photo')]
    private ?File $photoFile = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $observations = null;

    /**
     * @var Collection<int, ContratLocation>
     */
    #[ORM\OneToMany(mappedBy: 'vehicule', targetEntity: ContratLocation::class)]
    private Collection $contrats;

    /**
     * @var Collection<int, Depense>
     */
    #[ORM\OneToMany(mappedBy: 'vehicule', targetEntity: Depense::class)]
    private Collection $depenses;

    /**
     * @var Collection<int, Assurance>
     */
    #[ORM\OneToMany(mappedBy: 'vehicule', targetEntity: Assurance::class)]
    private Collection $assurances;

    /**
     * @var Collection<int, VisiteTechnique>
     */
    #[ORM\OneToMany(mappedBy: 'vehicule', targetEntity: VisiteTechnique::class)]
    private Collection $visitesTechniques;

    public function __construct()
    {
        $this->contrats = new ArrayCollection();
        $this->depenses = new ArrayCollection();
        $this->assurances = new ArrayCollection();
        $this->visitesTechniques = new ArrayCollection();
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getModele(): ?Modele
    {
        return $this->modele;
    }

    public function setModele(?Modele $modele): static
    {
        $this->modele = $modele;

        return $this;
    }

    public function getImmatriculation(): ?string
    {
        return $this->immatriculation;
    }

    public function setImmatriculation(string $immatriculation): static
    {
        $this->immatriculation = strtoupper($immatriculation);

        return $this;
    }

    public function getNumeroChassis(): ?string
    {
        return $this->numeroChassis;
    }

    public function setNumeroChassis(string $numeroChassis): static
    {
        $this->numeroChassis = strtoupper($numeroChassis);

        return $this;
    }

    public function getNumeroMoteur(): ?string
    {
        return $this->numeroMoteur;
    }

    public function setNumeroMoteur(?string $numeroMoteur): static
    {
        $this->numeroMoteur = $numeroMoteur;

        return $this;
    }

    public function getCouleur(): ?string
    {
        return $this->couleur;
    }

    public function setCouleur(string $couleur): static
    {
        $this->couleur = ucfirst(strtolower($couleur));

        return $this;
    }

    public function getKilometrage(): int
    {
        return $this->kilometrage;
    }

    public function setKilometrage(int $kilometrage): static
    {
        $this->kilometrage = $kilometrage;

        return $this;
    }

    public function getDateAcquisition(): ?\DateTimeInterface
    {
        return $this->dateAcquisition;
    }

    public function setDateAcquisition(?\DateTimeInterface $dateAcquisition): static
    {
        $this->dateAcquisition = $dateAcquisition;

        return $this;
    }

    public function getPrixAchat(): float
    {
        return $this->prixAchat;
    }

    public function setPrixAchat(float $prixAchat): static
    {
        $this->prixAchat = $prixAchat;

        return $this;
    }

    public function getTarifJour(): float
    {
        return $this->tarifJour;
    }

    public function setTarifJour(float $tarifJour): static
    {
        $this->tarifJour = $tarifJour;

        return $this;
    }

    public function getTarifSemaine(): float
    {
        return $this->tarifSemaine;
    }

    public function setTarifSemaine(float $tarifSemaine): static
    {
        $this->tarifSemaine = $tarifSemaine;

        return $this;
    }

    public function getTarifMois(): float
    {
        return $this->tarifMois;
    }

    public function setTarifMois(float $tarifMois): static
    {
        $this->tarifMois = $tarifMois;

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

    public function getStatut(): VehiculeStatut
    {
        return $this->statut;
    }

    public function setStatut(VehiculeStatut $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): static
    {
        $this->photo = $photo;

        return $this;
    }

    public function getPhotoFile(): ?File
    {
        return $this->photoFile;
    }

    public function setPhotoFile(?File $photoFile): void
    {
        $this->photoFile = $photoFile;

        if ($photoFile !== null) {
            $this->setUpdatedAt(new \DateTimeImmutable());
        }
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
     * @return Collection<int, ContratLocation>
     */
    public function getContrats(): Collection
    {
        return $this->contrats;
    }

    public function addContrat(ContratLocation $contrat): static
    {
        if (!$this->contrats->contains($contrat)) {
            $this->contrats->add($contrat);
            $contrat->setVehicule($this);
        }

        return $this;
    }

    public function removeContrat(ContratLocation $contrat): static
    {
        if ($this->contrats->removeElement($contrat)) {
            if ($contrat->getVehicule() === $this) {
                $contrat->setVehicule(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Depense>
     */
    public function getDepenses(): Collection
    {
        return $this->depenses;
    }

    public function addDepense(Depense $depense): static
    {
        if (!$this->depenses->contains($depense)) {
            $this->depenses->add($depense);
            $depense->setVehicule($this);
        }

        return $this;
    }

    public function removeDepense(Depense $depense): static
    {
        if ($this->depenses->removeElement($depense)) {
            if ($depense->getVehicule() === $this) {
                $depense->setVehicule(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Assurance>
     */
    public function getAssurances(): Collection
    {
        return $this->assurances;
    }

    public function addAssurance(Assurance $assurance): static
    {
        if (!$this->assurances->contains($assurance)) {
            $this->assurances->add($assurance);
            $assurance->setVehicule($this);
        }

        return $this;
    }

    public function removeAssurance(Assurance $assurance): static
    {
        if ($this->assurances->removeElement($assurance)) {
            if ($assurance->getVehicule() === $this) {
                $assurance->setVehicule(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, VisiteTechnique>
     */
    public function getVisitesTechniques(): Collection
    {
        return $this->visitesTechniques;
    }

    public function addVisiteTechnique(VisiteTechnique $visiteTechnique): static
    {
        if (!$this->visitesTechniques->contains($visiteTechnique)) {
            $this->visitesTechniques->add($visiteTechnique);
            $visiteTechnique->setVehicule($this);
        }

        return $this;
    }

    public function removeVisiteTechnique(VisiteTechnique $visiteTechnique): static
    {
        if ($this->visitesTechniques->removeElement($visiteTechnique)) {
            if ($visiteTechnique->getVehicule() === $this) {
                $visiteTechnique->setVehicule(null);
            }
        }

        return $this;
    }

    /**
     * Retourne directement la marque du véhicule.
     */
    public function getMarque(): ?Marque
    {
        return $this->modele?->getMarque();
    }

    /**
     * Nombre total de contrats.
     */
    public function getNombreLocations(): int
    {
        return $this->contrats->count();
    }

    /**
     * Somme des dépenses.
     */
    public function getTotalDepenses(): float
    {
        return array_sum(
            $this->depenses
                ->map(fn (Depense $depense) => $depense->getMontant())
                ->toArray()
        );
    }

    /**
     * Chiffre d'affaires généré.
     */
    public function getChiffreAffaires(): float
    {
        return array_sum(
            $this->contrats
                ->map(fn (ContratLocation $contrat) => $contrat->getMontantLocation())
                ->toArray()
        );
    }

    /**
     * Bénéfice.
     */
    public function getBenefice(): float
    {
        return $this->getChiffreAffaires() - $this->getTotalDepenses();
    }

    /**
     * Rentabilité (%).
     */
    public function getRentabilite(): float
    {
        if ($this->prixAchat <= 0) {
            return 0;
        }

        return round(
            ($this->getBenefice() / $this->prixAchat) * 100,
            2
        );
    }

    /**
     * Âge du véhicule.
     */
    public function getAge(): int
    {
        return $this->dateAcquisition?->diff(new \DateTime())->y ?? 0;
    }

    public function estDisponible(): bool
    {
        return $this->statut === VehiculeStatut::DISPONIBLE;
    }

    public function estEnLocation(): bool
    {
        return $this->statut === VehiculeStatut::EN_LOCATION;
    }

    public function __toString(): string
    {
        return sprintf(
            '%s - %s',
            $this->immatriculation,
            $this->modele?->getNom()
        );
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
}
