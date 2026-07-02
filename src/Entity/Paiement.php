<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Paiement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'paiements')]
    private ?ContratLocation $contrat = null;

    #[ORM\Column]
    private float $montant = 0;

    public function getMontant(): float
    {
        return $this->montant;
    }

    public function setContrat(?ContratLocation $contrat): static
    {
        $this->contrat = $contrat;
        return $this;
    }
}
