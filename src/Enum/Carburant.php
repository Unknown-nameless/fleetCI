<?php

namespace App\Enum;

enum Carburant: string
{
    case ESSENCE = 'Essence';
    case DIESEL = 'Diesel';
    case HYBRIDE = 'Hybride';
    case ELECTRIQUE = 'Electrique';
    case GPL = 'GPL';
}
