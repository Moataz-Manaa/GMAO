<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\EcheanceMaintenance;
use App\Entity\PlanPreventif;
use App\Enum\StatutEcheance;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<EcheanceMaintenance> */
class EcheanceMaintenanceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EcheanceMaintenance::class);
    }

    public function genererEcheances(PlanPreventif $plan): void
    {
        if (!$plan->isActif()) {
            return;
        }

        $derniere = $plan->getId() === null ? null : $this->findOneBy(
            ['planPreventif' => $plan],
            ['datePrevue' => 'DESC']
        );
        $aPlanifier = $plan->getId() === null ? 0 : $this->count([
            'planPreventif' => $plan,
            'statut' => StatutEcheance::A_PLANIFIER,
        ]);
        $date = $plan->getPremiereEcheance();
        if ($derniere) {
            $date = $derniere->getDatePrevue()->modify('+' . $plan->getFrequenceJours() . ' days');
        }

        for ($nombre = $aPlanifier; $nombre < 3; $nombre++) {
            $echeance = (new EcheanceMaintenance())->setDatePrevue($date)->setPlanPreventif($plan);
            $this->getEntityManager()->persist($echeance);
            $date = $date->modify('+' . $plan->getFrequenceJours() . ' days');
        }
    }
}
