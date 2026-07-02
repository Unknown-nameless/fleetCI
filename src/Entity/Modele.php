<?php

namespace App\Entity;

use App\Enum\BoiteVitesse;
use App\Enum\Carburant;
use App\Enum\CategorieVehicule;
use App\Repository\ModeleRepository;
use App\Traits\TimestampableTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ModeleRepository::class)]
#[ORM\Table(name: 'modeles')]
#[ORM\HasLifecycleCallbacks]
class Modele
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 120)]
    private ?string $nom = null;

    #[ORM\ManyToOne(inversedBy: 'modeles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Marque $marque = null;

    #[ORM\Column(enumType: CategorieVehicule::class)]
    private ?CategorieVehicule $categorie = null;

    #[ORM\Column]
    private ?int $nombrePlaces = null;

    #[ORM\Column(enumType: Carburant::class)]
    private ?Carburant $carburant = null;

    #[ORM\Column(enumType: BoiteVitesse::class)]
    private ?BoiteVitesse $boiteVitesse = null;

    #[ORM\Column(nullable: true)]
    private ?float $capaciteReservoir = null;

    #[ORM\Column(nullable: true)]
    private ?float $consommationMoyenne = null;

    #[ORM\Column(nullable: true)]
    private ?float $chargeUtile = null;

    #[ORM\Column(nullable: true)]
    private ?float $poids = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private bool $actif = true;

    /**
     * @var Collection<int, Vehicule>
     */
    #[ORM\OneToMany(
        mappedBy: 'modele',
        targetEntity: Vehicule::class
    )]
    private Collection $vehicules;

    public function __construct()
    {
        $this->vehicules = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = strtoupper($nom);

        return $this;
    }

    public function getMarque(): ?Marque
    {
        return $this->marque;
    }

    public function setMarque(?Marque $marque): static
    {
        $this->marque = $marque;

        return $this;
    }

    public function getCategorie(): ?CategorieVehicule
    {
        return $this->categorie;
    }

    public function setCategorie(?CategorieVehicule $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    public function getNombrePlaces(): ?int
    {
        return $this->nombrePlaces;
    }

    public function setNombrePlaces(?int $nombrePlaces): static
    {
        $this->nombrePlaces = $nombrePlaces;

        return $this;
    }

    public function getCarburant(): ?Carburant
    {
        return $this->carburant;
    }

    public function setCarburant(?Carburant $carburant): static
    {
        $this->carburant = $carburant;

        return $this;
    }

    public function getBoiteVitesse(): ?BoiteVitesse
    {
        return $this->boiteVitesse;
    }

    public function setBoiteVitesse(?BoiteVitesse $boiteVitesse): static
    {
        $this->boiteVitesse = $boiteVitesse;

        return $this;
    }

    public function getCapaciteReservoir(): ?float
    {
        return $this->capaciteReservoir;
    }

    public function setCapaciteReservoir(?float $capaciteReservoir): static
    {
        $this->capaciteReservoir = $capaciteReservoir;

        return $this;
    }

    public function getConsommationMoyenne(): ?float
    {
        return $this->consommationMoyenne;
    }

    public function setConsommationMoyenne(?float $consommationMoyenne): static
    {
        $this->consommationMoyenne = $consommationMoyenne;

        return $this;
    }

    public function getChargeUtile(): ?float
    {
        return $this->chargeUtile;
    }

    public function setChargeUtile(?float $chargeUtile): static
    {
        $this->chargeUtile = $chargeUtile;

        return $this;
    }

    public function getPoids(): ?float
    {
        return $this->poids;
    }

    public function setPoids(?float $poids): static
    {
        $this->poids = $poids;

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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function isActif(): bool
    {
        return $this->actif;
    }

    public function setActif(bool $actif): static
    {
        $this->actif = $actif;

        return $this;
    }

    /**
     * @return Collection<int, Vehicule>
     */
    public function getVehicules(): Collection
    {
        return $this->vehicules;
    }

    public function addVehicule(Vehicule $vehicule): static
    {
        if (!$this->vehicules->contains($vehicule)) {
            $this->vehicules->add($vehicule);
            $vehicule->setModele($this);
        }

        return $this;
    }

    public function removeVehicule(Vehicule $vehicule): static
    {
        if ($this->vehicules->removeElement($vehicule)) {
            if ($vehicule->getModele() === $this) {
                $vehicule->setModele(null);
            }
        }

        return $this;
    }

    public function __toString(): string
    {
        if ($this->marque !== null) {
            return sprintf('%s %s', $this->marque->getNom(), $this->nom);
        }

        return $this->nom ?? '';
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
