<?php

namespace App\Service\Marque;

use App\Entity\Marque;
use Doctrine\ORM\EntityManagerInterface;

class MarqueService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager
    ) {
    }

    public function save(Marque $marque): void
    {
        $this->entityManager->persist($marque);
        $this->entityManager->flush();
    }

    public function delete(Marque $marque): void
    {
        $this->entityManager->remove($marque);
        $this->entityManager->flush();
    }
}
