<?php

namespace App\Repository;

use App\Entity\Marque;
use App\Entity\Vehicule;
use App\Enum\VehiculeStatut;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


class VehiculeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Vehicule::class);
    }

    /**
     * Tous les véhicules disponibles
     */
    public function findDisponibles(): array
    {
        return $this->createQueryBuilder('v')
            ->where('v.statut = :statut')
            ->setParameter('statut', VehiculeStatut::DISPONIBLE)
            ->orderBy('v.immatriculation')
            ->getQuery()
            ->getResult();
    }

    /**
     * Véhicules en location
     */
    public function findEnLocation(): array
    {
        return $this->createQueryBuilder('v')
            ->where('v.statut = :statut')
            ->setParameter('statut', VehiculeStatut::EN_LOCATION)
            ->orderBy('v.immatriculation')
            ->getQuery()
            ->getResult();
    }

    /**
     * Véhicules en maintenance
     */
    public function findEnMaintenance(): array
    {
        return $this->createQueryBuilder('v')
            ->where('v.statut = :statut')
            ->setParameter('statut', VehiculeStatut::EN_MAINTENANCE)
            ->getQuery()
            ->getResult();
    }

    /**
     * Véhicules en panne
     */
    public function findEnPanne(): array
    {
        return $this->createQueryBuilder('v')
            ->where('v.statut = :statut')
            ->setParameter('statut', VehiculeStatut::EN_PANNE)
            ->getQuery()
            ->getResult();
    }


    public function search(?string $q, ?Marque $marque, ?VehiculeStatut $statut)
    {
        $qb = $this->createQueryBuilder('v')
            ->leftJoin('v.modele', 'modele')
            ->addSelect('modele')
            ->leftJoin('modele.marque', 'marque')
            ->addSelect('marque');

        if ($q) {
            $qb->andWhere('
            v.immatriculation LIKE :q
            OR v.numeroChassis LIKE :q
            OR modele.nom LIKE :q
            OR marque.nom LIKE :q
        ')
                ->setParameter('q', '%'.$q.'%');
        }

        if ($marque) {
            $qb->andWhere('modele.marque = :marque')
                ->setParameter('marque', $marque);
        }

        if ($statut) {
            $qb->andWhere('v.statut = :statut')
                ->setParameter('statut', $statut);
        }

        return $qb
            ->orderBy('v.id', 'DESC')
            ->getQuery();
    }

    /**
     * Valeur totale du parc
     */
    public function getValeurParc(): float
    {
        return (float) $this->createQueryBuilder('v')
            ->select('SUM(v.prixAchat)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Nombre total
     */
    public function getNombreVehicules(): int
    {
        return $this->count([]);
    }

    /**
     * Nombre disponibles
     */
    public function getNombreDisponibles(): int
    {
        return count($this->findDisponibles());
    }

    /**
     * Nombre loués
     */
    public function getNombreLoues(): int
    {
        return count($this->findEnLocation());
    }

    /**
     * Nombre en maintenance
     */
    public function getNombreMaintenance(): int
    {
        return count($this->findEnMaintenance());
    }

    /**
     * Nombre en panne
     */
    public function getNombrePannes(): int
    {
        return count($this->findEnPanne());
    }

    /**
     * Statistiques Dashboard
     */

    public function getDashboardStats(): array
    {
        $qb = $this->createQueryBuilder('v');

        return [

            'total' => (int) $qb
                ->select('COUNT(v.id)')
                ->getQuery()
                ->getSingleScalarResult(),

            'disponibles' => (int) $this->createQueryBuilder('v')
                ->select('COUNT(v.id)')
                ->where('v.statut = :statut')
                ->setParameter('statut', VehiculeStatut::DISPONIBLE)
                ->getQuery()
                ->getSingleScalarResult(),

            'location' => (int) $this->createQueryBuilder('v')
                ->select('COUNT(v.id)')
                ->where('v.statut = :statut')
                ->setParameter('statut', VehiculeStatut::EN_LOCATION)
                ->getQuery()
                ->getSingleScalarResult(),

            'maintenance' => (int) $this->createQueryBuilder('v')
                ->select('COUNT(v.id)')
                ->where('v.statut = :statut')
                ->setParameter('statut', VehiculeStatut::EN_MAINTENANCE)
                ->getQuery()
                ->getSingleScalarResult(),

            'panne' => (int) $this->createQueryBuilder('v')
                ->select('COUNT(v.id)')
                ->where('v.statut = :statut')
                ->setParameter('statut', VehiculeStatut::EN_PANNE)
                ->getQuery()
                ->getSingleScalarResult(),

            'valeur' => (float) $this->createQueryBuilder('v')
                ->select('COALESCE(SUM(v.prixAchat),0)')
                ->getQuery()
                ->getSingleScalarResult(),

        ];
    }
}
