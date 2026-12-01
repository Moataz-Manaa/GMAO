<?php

declare(strict_types=1);

namespace App\Enum;

enum TypeMouvementStock: string
{
    case ENTREE = 'ENTREE';
    case SORTIE = 'SORTIE';
}
