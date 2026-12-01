<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\EquipementRepository;
use App\Enum\Criticite;
use App\Enum\EtatEquipement;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: EquipementRepository::class)]
#[ORM\Table(name: 'equipement')]
#[UniqueEntity(fields: ['code'], message: 'Ce code est déjà utilisé.')]
class Equipement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 50)]
    private ?string $code = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 150)]
    private ?string $nom = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    private ?string $marque = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    private ?string $modele = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    private ?string $numeroSerie = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 150)]
    private ?string $localisation = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateInstallation = null;

    #[ORM\Column(type: Types::STRING, length: 40, enumType: EtatEquipement::class)]
    #[Assert\NotNull]
    private EtatEquipement $etat = EtatEquipement::EN_SERVICE;

    #[ORM\Column(type: Types::STRING, length: 40, enumType: Criticite::class)]
    #[Assert\NotNull]
    private Criticite $criticite = Criticite::MOYENNE;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getMarque(): ?string
    {
        return $this->marque;
    }

    public function setMarque(?string $marque): static
    {
        $this->marque = $marque;

        return $this;
    }

    public function getModele(): ?string
    {
        return $this->modele;
    }

    public function setModele(?string $modele): static
    {
        $this->modele = $modele;

        return $this;
    }

    public function getNumeroSerie(): ?string
    {
        return $this->numeroSerie;
    }

    public function setNumeroSerie(?string $numeroSerie): static
    {
        $this->numeroSerie = $numeroSerie;

        return $this;
    }

    public function getLocalisation(): ?string
    {
        return $this->localisation;
    }

    public function setLocalisation(string $localisation): static
    {
        $this->localisation = $localisation;

        return $this;
    }

    public function getDateInstallation(): ?\DateTimeImmutable
    {
        return $this->dateInstallation;
    }

    public function setDateInstallation(?\DateTimeImmutable $dateInstallation): static
    {
        $this->dateInstallation = $dateInstallation;

        return $this;
    }

    public function getEtat(): EtatEquipement
    {
        return $this->etat;
    }

    public function setEtat(EtatEquipement $etat): static
    {
        $this->etat = $etat;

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
}
