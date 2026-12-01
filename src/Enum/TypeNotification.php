<?php

declare(strict_types=1);

namespace App\Enum;

enum TypeNotification: string
{
    case INFORMATION = 'INFORMATION';
    case ALERTE = 'ALERTE';
    case SUCCES = 'SUCCES';
}
