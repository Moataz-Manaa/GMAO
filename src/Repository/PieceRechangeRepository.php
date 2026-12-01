<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\PieceRechange;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<PieceRechange> */
class PieceRechangeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PieceRechange::class);
    }
}
