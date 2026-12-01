<?php

declare(strict_types=1);

namespace App\Enum;

enum RoleUtilisateur: string
{
    case ADMIN = 'ROLE_ADMIN';
    case RESPONSABLE_MAINTENANCE = 'ROLE_RESPONSABLE_MAINTENANCE';
    case TECHNICIEN = 'ROLE_TECHNICIEN';
    case RESPONSABLE_STOCK = 'ROLE_RESPONSABLE_STOCK';
}
