<?php

declare(strict_types=1);

namespace App\Enum;

enum StatutIntervention: string
{
    case PLANIFIEE = 'PLANIFIEE';
    case EN_COURS = 'EN_COURS';
    case TERMINEE = 'TERMINEE';
    case CLOTUREE = 'CLOTUREE';
    case ANNULEE = 'ANNULEE';
}
