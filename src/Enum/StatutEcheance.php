<?php

declare(strict_types=1);

namespace App\Enum;

enum StatutEcheance: string
{
    case A_PLANIFIER = 'A_PLANIFIER';
    case PLANIFIEE = 'PLANIFIEE';
    case REALISEE = 'REALISEE';
    case ANNULEE = 'ANNULEE';
}
