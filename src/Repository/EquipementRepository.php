<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Equipement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Equipement> */
class EquipementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Equipement::class);
    }

    public function searchByNom(string $motCle, ?string $etat = null): array
    {
        $dql = '
        SELECT e
        FROM App\Entity\Equipement e
        WHERE e.nom LIKE :motCle
          AND (:etat IS NULL OR e.etat = :etat)
        ORDER BY e.nom ASC
    ';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('motCle', '%' . $motCle . '%')
            ->setParameter('etat', $etat)
            ->getResult();
    }


}
