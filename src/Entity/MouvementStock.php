<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\MouvementStockRepository;
use App\Enum\TypeMouvementStock;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MouvementStockRepository::class)]
#[ORM\Table(name: 'mouvement_stock')]
class MouvementStock
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, length: 40, enumType: TypeMouvementStock::class)]
    #[Assert\NotNull]
    private ?TypeMouvementStock $type = null;

    #[ORM\Column]
    #[Assert\NotNull]
    #[Assert\Positive]
    private ?int $quantite = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    #[Assert\NotNull]
    private \DateTimeImmutable $dateMouvement;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private ?string $motif = null;

    #[ORM\ManyToOne(targetEntity: PieceRechange::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?PieceRechange $pieceRechange = null;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Utilisateur $enregistrePar = null;

    #[ORM\ManyToOne(targetEntity: DemandePiece::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?DemandePiece $demandePiece = null;

    public function __construct()
    {
        $this->dateMouvement = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getType(): ?TypeMouvementStock
    {
        return $this->type;
    }

    public function setType(TypeMouvementStock $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getQuantite(): ?int
    {
        return $this->quantite;
    }

    public function setQuantite(int $quantite): static
    {
        $this->quantite = $quantite;

        return $this;
    }

    public function getDateMouvement(): \DateTimeImmutable
    {
        return $this->dateMouvement;
    }

    public function setDateMouvement(\DateTimeImmutable $dateMouvement): static
    {
        $this->dateMouvement = $dateMouvement;

        return $this;
    }

    public function getMotif(): ?string
    {
        return $this->motif;
    }

    public function setMotif(string $motif): static
    {
        $this->motif = $motif;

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

    public function getEnregistrePar(): ?Utilisateur
    {
        return $this->enregistrePar;
    }

    public function setEnregistrePar(Utilisateur $enregistrePar): static
    {
        $this->enregistrePar = $enregistrePar;

        return $this;
    }

    public function getDemandePiece(): ?DemandePiece
    {
        return $this->demandePiece;
    }

    public function setDemandePiece(?DemandePiece $demandePiece): static
    {
        $this->demandePiece = $demandePiece;

        return $this;
    }
}
