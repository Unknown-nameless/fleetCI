<?php

namespace App\Entity;

use App\Repository\ChauffeurRepository;
use App\Traits\TimestampableTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ChauffeurRepository::class)]
#[ORM\Table(name: 'chauffeurs')]
#[ORM\HasLifecycleCallbacks]
class Chauffeur
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 150)]
    private ?string $prenom = null;

    #[ORM\Column(length: 30)]
    private ?string $telephone = null;

    #[ORM\Column(length: 180, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adresse = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateNaissance = null;

    #[ORM\Column(length: 100)]
    private ?string $numeroPermis = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateExpirationPermis = null;

    #[ORM\Column(length: 20)]
    private ?string $categoriePermis = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateEmbauche = null;

    #[ORM\Column]
    private float $salaireJournalier = 0;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $pieceIdentite = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $observations = null;

    #[ORM\Column]
    private bool $actif = true;

    /**
     * @var Collection<int, ContratChauffeur>
     */
    #[ORM\OneToMany(
        mappedBy: 'chauffeur',
        targetEntity: ContratChauffeur::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $contratChauffeurs;


    /**
     * @var Collection<int, PresenceChauffeur>
     */
    #[ORM\OneToMany(
        mappedBy: 'chauffeur',
        targetEntity: PresenceChauffeur::class
    )]
    private Collection $presences;

    /**
     * @var Collection<int, SalaireChauffeur>
     */
    #[ORM\OneToMany(
        mappedBy: 'chauffeur',
        targetEntity: SalaireChauffeur::class
    )]
    private Collection $salaires;

    public function __construct()
    {
        $this->contratChauffeurs = new ArrayCollection();
        $this->presences = new ArrayCollection();
        $this->salaires = new ArrayCollection();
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

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = ucwords(strtolower($prenom));

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getDateNaissance(): ?\DateTimeInterface
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(?\DateTimeInterface $dateNaissance): static
    {
        $this->dateNaissance = $dateNaissance;

        return $this;
    }

    public function getNumeroPermis(): ?string
    {
        return $this->numeroPermis;
    }

    public function setNumeroPermis(string $numeroPermis): static
    {
        $this->numeroPermis = strtoupper($numeroPermis);

        return $this;
    }

    public function getDateExpirationPermis(): ?\DateTimeInterface
    {
        return $this->dateExpirationPermis;
    }

    public function setDateExpirationPermis(?\DateTimeInterface $dateExpirationPermis): static
    {
        $this->dateExpirationPermis = $dateExpirationPermis;

        return $this;
    }

    public function getCategoriePermis(): ?string
    {
        return $this->categoriePermis;
    }

    public function setCategoriePermis(string $categoriePermis): static
    {
        $this->categoriePermis = strtoupper($categoriePermis);

        return $this;
    }

    public function getDateEmbauche(): ?\DateTimeInterface
    {
        return $this->dateEmbauche;
    }

    public function setDateEmbauche(?\DateTimeInterface $dateEmbauche): static
    {
        $this->dateEmbauche = $dateEmbauche;

        return $this;
    }

    public function getSalaireJournalier(): float
    {
        return $this->salaireJournalier;
    }

    public function setSalaireJournalier(float $salaireJournalier): static
    {
        $this->salaireJournalier = $salaireJournalier;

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

    public function getPieceIdentite(): ?string
    {
        return $this->pieceIdentite;
    }

    public function setPieceIdentite(?string $pieceIdentite): static
    {
        $this->pieceIdentite = $pieceIdentite;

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
     * @return Collection<int, ContratChauffeur>
     */
    public function getContratChauffeurs(): Collection
    {
        return $this->contratChauffeurs;
    }

    public function addContratChauffeur(ContratChauffeur $contratChauffeur): static
    {
        if (!$this->contratChauffeurs->contains($contratChauffeur)) {
            $this->contratChauffeurs->add($contratChauffeur);
            $contratChauffeur->setChauffeur($this);
        }

        return $this;
    }

    public function removeContratChauffeur(ContratChauffeur $contratChauffeur): static
    {
        if ($this->contratChauffeurs->removeElement($contratChauffeur)) {
            if ($contratChauffeur->getChauffeur() === $this) {
                $contratChauffeur->setChauffeur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, PresenceChauffeur>
     */
    public function getPresences(): Collection
    {
        return $this->presences;
    }

    /**
     * @return Collection<int, SalaireChauffeur>
     */
    public function getSalaires(): Collection
    {
        return $this->salaires;
    }

    public function getNomComplet(): string
    {
        return trim($this->prenom.' '.$this->nom);
    }

    public function permisExpire(): bool
    {
        if ($this->dateExpirationPermis === null) {
            return false;
        }

        return $this->dateExpirationPermis < new \DateTime();
    }

    public function joursAvantExpirationPermis(): int
    {
        if ($this->dateExpirationPermis === null) {
            return 0;
        }

        return (int) (new \DateTime())->diff($this->dateExpirationPermis)->format('%r%a');
    }

    public function __toString(): string
    {
        return $this->getNomComplet();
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
