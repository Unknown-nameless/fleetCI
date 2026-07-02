<?php

namespace App\Service\Vehicule;

use App\Entity\Vehicule;
use App\Repository\VehiculeRepository;
use Doctrine\ORM\EntityManagerInterface;

class VehiculeService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly VehiculeRepository $vehiculeRepository,
    ) {
    }

    /**
     * Enregistrer un véhicule
     */
    public function save(Vehicule $vehicule): Vehicule
    {
        $this->entityManager->persist($vehicule);
        $this->entityManager->flush();

        return $vehicule;
    }

    /**
     * Supprimer un véhicule
     */
    public function delete(Vehicule $vehicule): void
    {
        $this->entityManager->remove($vehicule);
        $this->entityManager->flush();
    }

    /**
     * Retourne les statistiques du dashboard
     */
    public function getDashboardStats(): array
    {
        return $this->vehiculeRepository->getDashboardStats();
    }

    /**
     * Recherche
     */
    public function search(?string $motCle)
    {
        return $this->vehiculeRepository->search($motCle);
    }

    /**
     * Vérifie la disponibilité
     */
    public function estDisponible(Vehicule $vehicule): bool
    {
        return $vehicule->getStatut()->value === 'Disponible';
    }

    /**
     * Calcul des dépenses
     */
    public function getTotalDepenses(Vehicule $vehicule): float
    {
        return $vehicule->getTotalDepenses();
    }

    /**
     * Chiffre d'affaires
     */
    public function getChiffreAffaires(Vehicule $vehicule): float
    {
        return $vehicule->getChiffreAffaires();
    }

    /**
     * Rentabilité
     */
    public function getBenefice(Vehicule $vehicule): float
    {
        return $vehicule->getBenefice();
    }
}
