<?php

namespace App\Enum;

enum VehiculeStatut: string
{
    case DISPONIBLE = 'Disponible';
    case EN_LOCATION = 'En location';
    case EN_MAINTENANCE = 'En maintenance';
    case EN_PANNE = 'En panne';
    case HORS_SERVICE = 'Hors service';

    public function badge(): string
    {
        return match ($this) {
            self::DISPONIBLE => 'success',
            self::EN_LOCATION => 'primary',
            self::EN_MAINTENANCE => 'warning',
            self::EN_PANNE => 'danger',
            self::HORS_SERVICE => 'secondary',
        };
    }
}
