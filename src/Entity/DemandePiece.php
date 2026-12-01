<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\DemandePieceRepository;
use App\Enum\StatutDemandePiece;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: DemandePieceRepository::class)]
#[ORM\Table(name: 'demande_piece')]
#[UniqueEntity(fields: ['reference'], message: 'Cette valeur existe déjà.')]
class DemandePiece
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 50)]
    private ?string $reference = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    #[Assert\NotNull]
    private \DateTimeImmutable $dateDemande;

    #[ORM\Column]
    #[Assert\NotNull]
    #[Assert\Positive]
    private ?int $quantiteDemandee = null;

    #[ORM\Column(type: Types::STRING, length: 40, enumType: StatutDemandePiece::class)]
    #[Assert\NotNull]
    private StatutDemandePiece $statut = StatutDemandePiece::EN_ATTENTE;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateTraitement = null;

    #[ORM\ManyToOne(targetEntity: Intervention::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Intervention $intervention = null;

    #[ORM\ManyToOne(targetEntity: PieceRechange::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?PieceRechange $pieceRechange = null;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Utilisateur $demandeur = null;

    public function __construct()
    {
        $this->dateDemande = new \DateTimeImmutable();
    }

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

    public function getDateDemande(): \DateTimeImmutable
    {
        return $this->dateDemande;
    }

    public function setDateDemande(\DateTimeImmutable $dateDemande): static
    {
        $this->dateDemande = $dateDemande;

        return $this;
    }

    public function getQuantiteDemandee(): ?int
    {
        return $this->quantiteDemandee;
    }

    public function setQuantiteDemandee(int $quantiteDemandee): static
    {
        $this->quantiteDemandee = $quantiteDemandee;

        return $this;
    }

    public function getStatut(): StatutDemandePiece
    {
        return $this->statut;
    }

    public function setStatut(StatutDemandePiece $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getDateTraitement(): ?\DateTimeImmutable
    {
        return $this->dateTraitement;
    }

    public function setDateTraitement(?\DateTimeImmutable $dateTraitement): static
    {
        $this->dateTraitement = $dateTraitement;

        return $this;
    }

    public function getIntervention(): ?Intervention
    {
        return $this->intervention;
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

    public function getDemandeur(): ?Utilisateur
    {
        return $this->demandeur;
    }

    public function setDemandeur(Utilisateur $demandeur): static
    {
        $this->demandeur = $demandeur;

        return $this;
    }
}
