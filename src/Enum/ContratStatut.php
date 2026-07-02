<?php

namespace App\Enum;

enum ContratStatut:string
{
    case BROUILLON='Brouillon';

    case CONFIRME='Confirmé';

    case EN_COURS='En cours';

    case TERMINE='Terminé';

    case ANNULE='Annulé';
}
