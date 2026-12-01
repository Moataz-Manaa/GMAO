<?php

declare(strict_types=1);

namespace App\Enum;

enum StatutDemandePiece: string
{
    case EN_ATTENTE = 'EN_ATTENTE';
    case VALIDEE = 'VALIDEE';
    case REFUSEE = 'REFUSEE';
    case ANNULEE = 'ANNULEE';
}
