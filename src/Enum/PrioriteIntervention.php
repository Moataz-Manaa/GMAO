<?php

declare(strict_types=1);

namespace App\Enum;

enum PrioriteIntervention: string
{
    case BASSE = 'BASSE';
    case NORMALE = 'NORMALE';
    case HAUTE = 'HAUTE';
    case URGENTE = 'URGENTE';
}
