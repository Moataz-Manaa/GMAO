<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PieceRechangeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: PieceRechangeRepository::class)]
#[ORM\Table(name: 'piece_rechange')]
#[UniqueEntity(fields: ['reference'], message: 'Cette référence est déjà utilisée.')]
class PieceRechange
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 50)]
    private ?string $reference = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 150)]
    private ?string $designation = null;

    #[ORM\Column]
    #[Assert\NotNull]
    #[Assert\PositiveOrZero]
    private int $quantiteStock = 0;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 3)]
    #[Assert\NotBlank]
    #[Assert\PositiveOrZero]
    #[Assert\Regex(pattern: '/^\d{1,7}(?:\.\d{1,3})?$/', message: 'Utilisez au maximum 7 chiffres et 3 décimales, avec un point.')]
    private string $coutUnitaire = '0.000';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(string $reference): static
    {
        $this->reference = $reference;

        return $this;
    }

    public function getDesignation(): ?string
    {
        return $this->designation;
    }

    public function setDesignation(string $designation): static
    {
        $this->designation = $designation;

        return $this;
    }

    public function getQuantiteStock(): int
    {
        return $this->quantiteStock;
    }

    public function setQuantiteStock(int $quantiteStock): static
    {
        $this->quantiteStock = $quantiteStock;

        return $this;
    }

    public function getCoutUnitaire(): string
    {
        return $this->coutUnitaire;
    }

    public function setCoutUnitaire(string $coutUnitaire): static
    {
        $this->coutUnitaire = $coutUnitaire;

        return $this;
    }
}
