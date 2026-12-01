<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\OperationPreventiveRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: OperationPreventiveRepository::class)]
#[ORM\Table(name: 'operation_preventive')]
class OperationPreventive
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private ?string $description = null;

    #[ORM\Column]
    #[Assert\NotNull]
    #[Assert\Positive]
    private ?int $ordre = null;

    #[ORM\ManyToOne(targetEntity: PlanPreventif::class, inversedBy: 'operations')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?PlanPreventif $planPreventif = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getOrdre(): ?int
    {
        return $this->ordre;
    }

    public function setOrdre(int $ordre): static
    {
        $this->ordre = $ordre;

        return $this;
    }

    public function getPlanPreventif(): ?PlanPreventif
    {
        return $this->planPreventif;
    }

    public function setPlanPreventif(PlanPreventif $planPreventif): static
    {
        if ($this->planPreventif === $planPreventif) {
            return $this;
        }

        $this->planPreventif?->getOperations()->removeElement($this);
        $this->planPreventif = $planPreventif;
        if (!$planPreventif->getOperations()->contains($this)) {
            $planPreventif->getOperations()->add($this);
        }

        return $this;
    }
}
