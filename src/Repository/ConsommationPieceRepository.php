<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\ConsommationPiece;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<ConsommationPiece> */
class ConsommationPieceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ConsommationPiece::class);
    }
}
