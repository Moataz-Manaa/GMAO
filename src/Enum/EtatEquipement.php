<?php

declare(strict_types=1);

namespace App\Enum;

enum EtatEquipement: string
{
    case EN_SERVICE = 'EN_SERVICE';
    case EN_PANNE = 'EN_PANNE';
    case EN_MAINTENANCE = 'EN_MAINTENANCE';
    case HORS_SERVICE = 'HORS_SERVICE';
}
