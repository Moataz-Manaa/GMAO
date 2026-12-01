<?php

declare(strict_types=1);

namespace App\Enum;

enum Criticite: string
{
    case FAIBLE = 'FAIBLE';
    case MOYENNE = 'MOYENNE';
    case ELEVEE = 'ELEVEE';
    case CRITIQUE = 'CRITIQUE';
}
