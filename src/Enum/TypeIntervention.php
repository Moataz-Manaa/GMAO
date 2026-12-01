<?php

declare(strict_types=1);

namespace App\Enum;

enum TypeIntervention: string
{
    case PREVENTIVE = 'PREVENTIVE';
    case CORRECTIVE = 'CORRECTIVE';
}
