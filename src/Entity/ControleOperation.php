<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ControleOperationRepository;
use App\Enum\ResultatControle;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ControleOperationRepository::class)]
#[ORM\Table(name: 'controle_operation')]
class ControleOperation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private ?string $libelleOperation = null;

    #[ORM\Column(type: Types::STRING, length: 40, enumType: ResultatControle::class)]
    #[Assert\NotNull]
    private ResultatControle $resultat = ResultatControle::NON_VERIFIE;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $commentaire = null;

    #[ORM\ManyToOne(targetEntity: Intervention::class, inversedBy: 'controles')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Intervention $intervention = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelleOperation(): ?string
    {
        return $this->libelleOperation;
    }

    public function setLibelleOperation(string $libelleOperation): static
    {
        $this->libelleOperation = $libelleOperation;

        return $this;
    }

    public function getResultat(): ResultatControle
    {
        return $this->resultat;
    }

    public function setResultat(ResultatControle $resultat): static
    {
        $this->resultat = $resultat;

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

    public function getIntervention(): ?Intervention
    {
        return $this->intervention;
    }

    public function setIntervention(Intervention $intervention): static
    {
        if ($this->intervention === $intervention) {
            return $this;
        }

        $this->intervention?->getControles()->removeElement($this);
        $this->intervention = $intervention;
        if (!$intervention->getControles()->contains($this)) {
            $intervention->getControles()->add($this);
        }

        return $this;
    }
}
