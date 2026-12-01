<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PanneRepository;
use App\Enum\Criticite;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: PanneRepository::class)]
#[ORM\Table(name: 'panne')]
#[UniqueEntity(fields: ['reference'], message: 'Cette valeur existe déjà.')]
class Panne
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
    private \DateTimeImmutable $dateSignalement;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private ?string $description = null;

    #[ORM\Column(type: Types::STRING, length: 40, enumType: Criticite::class)]
    #[Assert\NotNull]
    private Criticite $criticite = Criticite::MOYENNE;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $impact = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $debutArret = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $remiseEnService = null;

    #[ORM\ManyToOne(targetEntity: Equipement::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Equipement $equipement = null;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Utilisateur $declareePar = null;

    public function __construct()
    {
        $this->dateSignalement = new \DateTimeImmutable();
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

    public function getDateSignalement(): \DateTimeImmutable
    {
        return $this->dateSignalement;
    }

    public function setDateSignalement(\DateTimeImmutable $dateSignalement): static
    {
        $this->dateSignalement = $dateSignalement;

        return $this;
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

    public function getCriticite(): Criticite
    {
        return $this->criticite;
    }

    public function setCriticite(Criticite $criticite): static
    {
        $this->criticite = $criticite;

        return $this;
    }

    public function getImpact(): ?string
    {
        return $this->impact;
    }

    public function setImpact(?string $impact): static
    {
        $this->impact = $impact;

        return $this;
    }

    public function getDebutArret(): ?\DateTimeImmutable
    {
        return $this->debutArret;
    }

    public function setDebutArret(?\DateTimeImmutable $debutArret): static
    {
        $this->debutArret = $debutArret;

        return $this;
    }

    public function getRemiseEnService(): ?\DateTimeImmutable
    {
        return $this->remiseEnService;
    }

    public function setRemiseEnService(?\DateTimeImmutable $remiseEnService): static
    {
        $this->remiseEnService = $remiseEnService;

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

    public function getDeclareePar(): ?Utilisateur
    {
        return $this->declareePar;
    }

    public function setDeclareePar(Utilisateur $declareePar): static
    {
        $this->declareePar = $declareePar;

        return $this;
    }
}
