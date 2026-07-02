<?php

namespace App\Service\Vehicule;

use App\Entity\Vehicule;

class VehiculeCalculator
{
    public function chiffreAffaires(Vehicule $vehicule): float
    {
        return $vehicule->getChiffreAffaires();
    }

    public function depenses(Vehicule $vehicule): float
    {
        return $vehicule->getTotalDepenses();
    }

    public function benefice(Vehicule $vehicule): float
    {
        return $vehicule->getBenefice();
    }

    public function rentabilite(Vehicule $vehicule): float
    {
        return $vehicule->getRentabilite();
    }
}
