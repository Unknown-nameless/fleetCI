<?php

namespace App\Entity;

use App\Repository\CategorieDepenseRepository;
use App\Traits\TimestampableTrait;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategorieDepenseRepository::class)]
#[ORM\HasLifecycleCallbacks]
class CategorieDepense
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length:100, unique:true)]
    private ?string $nom = null;

    #[ORM\Column(nullable:true)]
    private ?string $description = null;

    #[ORM\Column]
    private bool $actif = true;

    public function __toString(): string
    {
        return $this->nom ?? '';
    }
}
