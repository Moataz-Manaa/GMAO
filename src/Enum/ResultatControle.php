<?php

declare(strict_types=1);

namespace App\Enum;

enum ResultatControle: string
{
    case NON_VERIFIE = 'NON_VERIFIE';
    case CONFORME = 'CONFORME';
    case NON_CONFORME = 'NON_CONFORME';
    case NON_APPLICABLE = 'NON_APPLICABLE';
}
