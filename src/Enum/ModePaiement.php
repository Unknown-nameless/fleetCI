<?php

namespace App\Enum;

enum ModePaiement:string
{
    case ESPECES='Espèces';

    case CHEQUE='Chèque';

    case VIREMENT='Virement';

    case ORANGE='Orange Money';

    case MTN='MTN Money';

    case MOOV='MOOV Money';

    case WAVE='Wave';

    case CARTE='Carte Bancaire';
}
