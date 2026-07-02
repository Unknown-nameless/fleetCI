<?php

namespace App\Service\Dashboard;

use App\Repository\VehiculeRepository;
use App\Repository\ChauffeurRepository;
use App\Repository\ClientRepository;
use App\Repository\ContratLocationRepository;
use App\Repository\DepenseRepository;
use App\Service\Base\BaseService;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\SecurityBundle\Security;

class DashboardService extends BaseService
{
    public function __construct(
        Security $security,
        LoggerInterface $logger,
        private readonly VehiculeRepository $vehiculeRepository,
        private readonly ChauffeurRepository $chauffeurRepository,
        private readonly ClientRepository $clientRepository,
        private readonly ContratLocationRepository $contratRepository,
        private readonly DepenseRepository $depenseRepository,

    ) {
        parent::__construct($security, $logger);
    }

    public function getStatistics(): array
    {
        return [
            'vehicules' => $this->vehiculeRepository->count([]),
            'chauffeurs' => $this->chauffeurRepository->count([]),
            'clients' => $this->clientRepository->count([]),
            'contrats' => $this->contratRepository->count([]),

            // Ces valeurs seront calculées dans le Sprint Finance
            'revenus' => 0,
            'depenses' => 0,
            'benefice' => 0,
        ];
    }
}
