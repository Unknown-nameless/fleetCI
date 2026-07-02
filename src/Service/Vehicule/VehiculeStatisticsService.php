<?php

namespace App\Service\Vehicule;

use App\Repository\VehiculeRepository;

class VehiculeStatisticsService
{
    public function __construct(
        private readonly VehiculeRepository $repository
    ) {
    }

    public function dashboard(): array
    {
        return [

            'total' => $this->repository->count([]),

            'disponibles' => $this->repository->countDisponibles(),

            'enPanne' => $this->repository->countEnPanne(),

        ];
    }
}
