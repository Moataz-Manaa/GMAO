<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\EcheanceMaintenanceRepository;
use App\Enum\StatutEcheance;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: EcheanceMaintenanceRepository::class)]
#[ORM\Table(name: 'echeance_maintenance')]
#[ORM\UniqueConstraint(name: 'uniq_plan_date_echeance', columns: ['plan_preventif_id', 'date_prevue'])]
#[UniqueEntity(fields: ['planPreventif', 'datePrevue'], message: 'Cette échéance existe déjà pour ce plan.')]
class EcheanceMaintenance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull]
    private ?\DateTimeImmutable $datePrevue = null;

    #[ORM\Column(type: Types::STRING, length: 40, enumType: StatutEcheance::class)]
    #[Assert\NotNull]
    private StatutEcheance $statut = StatutEcheance::A_PLANIFIER;

    #[ORM\ManyToOne(targetEntity: PlanPreventif::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?PlanPreventif $planPreventif = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDatePrevue(): ?\DateTimeImmutable
    {
        return $this->datePrevue;
    }

    public function setDatePrevue(\DateTimeImmutable $datePrevue): static
    {
        $this->datePrevue = $datePrevue;

        return $this;
    }

    public function getStatut(): StatutEcheance
    {
        return $this->statut;
    }

    public function setStatut(StatutEcheance $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getPlanPreventif(): ?PlanPreventif
    {
        return $this->planPreventif;
    }

    public function setPlanPreventif(PlanPreventif $planPreventif): static
    {
        $this->planPreventif = $planPreventif;

        return $this;
    }
}
