<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ConsommationPieceRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ConsommationPieceRepository::class)]
#[ORM\Table(name: 'consommation_piece')]
class ConsommationPiece
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    #[Assert\NotNull]
    #[Assert\Positive]
    private ?int $quantiteUtilisee = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 3, nullable: true)]
    private ?string $coutUnitaire = null;

    #[ORM\ManyToOne(targetEntity: Intervention::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Intervention $intervention = null;

    #[ORM\ManyToOne(targetEntity: PieceRechange::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?PieceRechange $pieceRechange = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getQuantiteUtilisee(): ?int
    {
        return $this->quantiteUtilisee;
    }

    public function setQuantiteUtilisee(int $quantiteUtilisee): static
    {
        $this->quantiteUtilisee = $quantiteUtilisee;

        return $this;
    }

    public function getIntervention(): ?Intervention
    {
        return $this->intervention;
    }

    public function getCoutUnitaire(): ?string
    {
        return $this->coutUnitaire;
    }

    public function setCoutUnitaire(string $coutUnitaire): static
    {
        $this->coutUnitaire = $coutUnitaire;

        return $this;
    }

    public function getCoutTotal(): float
    {
        return (float) ($this->coutUnitaire ?? $this->pieceRechange?->getCoutUnitaire()) * $this->quantiteUtilisee;
    }

    public function setIntervention(Intervention $intervention): static
    {
        $this->intervention = $intervention;

        return $this;
    }

    public function getPieceRechange(): ?PieceRechange
    {
        return $this->pieceRechange;
    }

    public function setPieceRechange(PieceRechange $pieceRechange): static
    {
        $this->pieceRechange = $pieceRechange;

        return $this;
    }
}
