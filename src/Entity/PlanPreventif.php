<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PlanPreventifRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PlanPreventifRepository::class)]
#[ORM\Table(name: 'plan_preventif')]
class PlanPreventif
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 150)]
    private ?string $libelle = null;

    #[ORM\Column]
    #[Assert\NotNull]
    #[Assert\Positive]
    private ?int $frequenceJours = null;

    #[ORM\Column]
    #[Assert\NotNull]
    #[Assert\Positive]
    private ?int $dureeEstimeeMinutes = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull]
    private ?\DateTimeImmutable $premiereEcheance = null;

    #[ORM\Column]
    private bool $actif = true;

    #[ORM\ManyToOne(targetEntity: Equipement::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Equipement $equipement = null;

    /** @var Collection<int, OperationPreventive> */
    #[ORM\OneToMany(mappedBy: 'planPreventif', targetEntity: OperationPreventive::class, cascade: ['persist'])]
    #[ORM\OrderBy(['ordre' => 'ASC'])]
    #[Assert\Count(min: 1, minMessage: 'Ajoutez au moins une opération au plan.')]
    #[Assert\Valid]
    private Collection $operations;

    public function __construct()
    {
        $this->operations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): static
    {
        $this->libelle = $libelle;

        return $this;
    }

    public function getFrequenceJours(): ?int
    {
        return $this->frequenceJours;
    }

    public function setFrequenceJours(int $frequenceJours): static
    {
        $this->frequenceJours = $frequenceJours;

        return $this;
    }

    public function getDureeEstimeeMinutes(): ?int
    {
        return $this->dureeEstimeeMinutes;
    }

    public function setDureeEstimeeMinutes(int $dureeEstimeeMinutes): static
    {
        $this->dureeEstimeeMinutes = $dureeEstimeeMinutes;

        return $this;
    }

    public function getPremiereEcheance(): ?\DateTimeImmutable
    {
        return $this->premiereEcheance;
    }

    public function setPremiereEcheance(\DateTimeImmutable $premiereEcheance): static
    {
        $this->premiereEcheance = $premiereEcheance;

        return $this;
    }

    public function isActif(): bool
    {
        return $this->actif;
    }

    public function setActif(bool $actif): static
    {
        $this->actif = $actif;

        return $this;
    }

    public function getEquipement(): ?Equipement
    {
        return $this->equipement;
    }

    public function setEquipement(Equipement $equipement): static
    {
        $this->equipement = $equipement;

        return $this;
    }

    /** @return Collection<int, OperationPreventive> */
    public function getOperations(): Collection
    {
        return $this->operations;
    }

    public function addOperation(OperationPreventive $operation): static
    {
        $operation->setPlanPreventif($this);

        return $this;
    }
}
