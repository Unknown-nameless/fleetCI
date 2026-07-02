<?php

namespace App\Enum;

enum TypeDepense: string
{
    case CARBURANT = 'Carburant';
    case ENTRETIEN = 'Entretien';
    case REPARATION = 'Réparation';
    case ASSURANCE = 'Assurance';
    case VISITE_TECHNIQUE = 'Visite technique';
    case PNEUMATIQUE = 'Pneumatique';
    case LAVAGE = 'Lavage';
    case AUTRE = 'Autre';
}
