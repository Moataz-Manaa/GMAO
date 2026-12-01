<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\InterventionRepository;
use App\Enum\PrioriteIntervention;
use App\Enum\StatutIntervention;
use App\Enum\TypeIntervention;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: InterventionRepository::class)]
#[ORM\Table(name: 'intervention')]
#[UniqueEntity(fields: ['reference'], message: 'Cette valeur existe déjà.')]
class Intervention
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 50)]
    private ?string $reference = null;

    #[ORM\Column(type: Types::STRING, length: 40, enumType: TypeIntervention::class)]
    #[Assert\NotNull]
    private TypeIntervention $type = TypeIntervention::PREVENTIVE;

    #[ORM\Column(type: Types::STRING, length: 40, enumType: PrioriteIntervention::class)]
    #[Assert\NotNull]
    private PrioriteIntervention $priorite = PrioriteIntervention::NORMALE;

    #[ORM\Column(type: Types::STRING, length: 40, enumType: StatutIntervention::class)]
    #[Assert\NotNull]
    private StatutIntervention $statut = StatutIntervention::PLANIFIEE;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    #[Assert\NotNull]
    private ?\DateTimeImmutable $datePrevue = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateDebut = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateFin = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateCloture = null;

    #[ORM\Column(nullable: true)]
    #[Assert\PositiveOrZero]
    private ?int $tempsPasseMinutes = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $diagnostic = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $causeProbable = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $actionsRealisees = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $commentaire = null;

    #[ORM\ManyToOne(targetEntity: Equipement::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Equipement $equipement = null;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Utilisateur $technicien = null;

    #[ORM\ManyToOne(targetEntity: Panne::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Panne $panne = null;

    #[ORM\OneToOne(targetEntity: EcheanceMaintenance::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?EcheanceMaintenance $echeanceMaintenance = null;

    /** @var Collection<int, ControleOperation> */
    #[ORM\OneToMany(mappedBy: 'intervention', targetEntity: ControleOperation::class, cascade: ['persist'])]
    #[Assert\Valid]
    private Collection $controles;

    public function __construct()
    {
        $this->controles = new ArrayCollection();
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

    public function getType(): TypeIntervention
    {
        return $this->type;
    }

    public function setType(TypeIntervention $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getPriorite(): PrioriteIntervention
    {
        return $this->priorite;
    }

    public function setPriorite(PrioriteIntervention $priorite): static
    {
        $this->priorite = $priorite;

        return $this;
    }

    public function getStatut(): StatutIntervention
    {
        return $this->statut;
    }

    public function setStatut(StatutIntervention $statut): static
    {
        $this->statut = $statut;

        return $this;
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

    public function getDateDebut(): ?\DateTimeImmutable
    {
        return $this->dateDebut;
    }

    public function setDateDebut(?\DateTimeImmutable $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTimeImmutable
    {
        return $this->dateFin;
    }

    public function setDateFin(?\DateTimeImmutable $dateFin): static
    {
        $this->dateFin = $dateFin;

        return $this;
    }

    public function getDateCloture(): ?\DateTimeImmutable
    {
        return $this->dateCloture;
    }

    public function setDateCloture(?\DateTimeImmutable $dateCloture): static
    {
        $this->dateCloture = $dateCloture;

        return $this;
    }

    public function getTempsPasseMinutes(): ?int
    {
        return $this->tempsPasseMinutes;
    }

    public function setTempsPasseMinutes(?int $tempsPasseMinutes): static
    {
        $this->tempsPasseMinutes = $tempsPasseMinutes;

        return $this;
    }

    public function getDiagnostic(): ?string
    {
        return $this->diagnostic;
    }

    public function setDiagnostic(?string $diagnostic): static
    {
        $this->diagnostic = $diagnostic;

        return $this;
    }

    public function getCauseProbable(): ?string
    {
        return $this->causeProbable;
    }

    public function setCauseProbable(?string $causeProbable): static
    {
        $this->causeProbable = $causeProbable;

        return $this;
    }

    public function getActionsRealisees(): ?string
    {
        return $this->actionsRealisees;
    }

    public function setActionsRealisees(?string $actionsRealisees): static
    {
        $this->actionsRealisees = $actionsRealisees;

        return $this;
    }

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(?string $commentaire): static
    {
        $this->commentaire = $commentaire;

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

    public function getTechnicien(): ?Utilisateur
    {
        return $this->technicien;
    }

    public function setTechnicien(?Utilisateur $technicien): static
    {
        $this->technicien = $technicien;

        return $this;
    }

    public function getPanne(): ?Panne
    {
        return $this->panne;
    }

    public function setPanne(?Panne $panne): static
    {
        $this->panne = $panne;

        return $this;
    }

    public function getEcheanceMaintenance(): ?EcheanceMaintenance
    {
        return $this->echeanceMaintenance;
    }

    public function setEcheanceMaintenance(?EcheanceMaintenance $echeanceMaintenance): static
    {
        $this->echeanceMaintenance = $echeanceMaintenance;

        return $this;
    }

    /** @return Collection<int, ControleOperation> */
    public function getControles(): Collection
    {
        return $this->controles;
    }

    public function addControle(ControleOperation $controle): static
    {
        $controle->setIntervention($this);

        return $this;
    }
}
