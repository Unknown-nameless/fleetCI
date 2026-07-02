<?php

namespace App\Service\Modele;

use App\Entity\Modele;
use Doctrine\ORM\EntityManagerInterface;

class ModeleService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager
    ) {
    }

    public function save(Modele $modele): void
    {
        $this->entityManager->persist($modele);
        $this->entityManager->flush();
    }

    public function delete(Modele $modele): void
    {
        $this->entityManager->remove($modele);
        $this->entityManager->flush();
    }
}
