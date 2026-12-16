<?php

namespace App\Entity;

use App\Repository\InfractionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: InfractionRepository::class)]
#[Assert\Expression('(this.getPilote() === null) !== (this.getEcurie() === null)', message: 'Une infraction concerne soit un pilote, soit une écurie.')]
#[Assert\Expression('this.getPoints() !== null or this.getMontant() !== null', message: 'Une infraction est une pénalité en points ou une amende en euros.')]
class Infraction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['infraction:read'])]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    #[Assert\Positive]
    #[Groups(['infraction:read'])]
    private ?int $points = null;

    #[ORM\Column(nullable: true)]
    #[Assert\Positive]
    #[Groups(['infraction:read'])]
    private ?int $montant = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    #[Groups(['infraction:read'])]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Groups(['infraction:read'])]
    private ?string $course = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(['infraction:read'])]
    private ?\DateTime $date = null;

    #[ORM\ManyToOne(inversedBy: 'infractions')]
    #[Groups(['infraction:read'])]
    private ?Pilote $pilote = null;

    #[ORM\ManyToOne]
    #[Groups(['infraction:read'])]
    private ?Ecurie $ecurie = null;

    #[Assert\Callback]
    public function validerCumulPoints(ExecutionContextInterface $context): void
    {
        if (null === $this->pilote || null === $this->points) {
            return;
        }
        $total = $this->points;
        foreach ($this->pilote->getInfractions() as $infraction) {
            if ($infraction !== $this) {
                $total += $infraction->getPoints() ?? 0;
            }
        }
        if ($total > 12) {
            $context->buildViolation('Un pilote ne peut pas dépasser 12 points d\'infraction.')->atPath('points')->addViolation();
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPoints(): ?int
    {
        return $this->points;
    }

    public function setPoints(?int $points): static
    {
        $this->points = $points;

        return $this;
    }

    public function getMontant(): ?int
    {
        return $this->montant;
    }

    public function setMontant(?int $montant): static
    {
        $this->montant = $montant;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getCourse(): ?string
    {
        return $this->course;
    }

    public function setCourse(string $course): static
    {
        $this->course = $course;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(?\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getPilote(): ?Pilote
    {
        return $this->pilote;
    }

    public function setPilote(?Pilote $pilote): static
    {
        $this->pilote = $pilote;

        return $this;
    }

    public function getEcurie(): ?Ecurie
    {
        return $this->ecurie;
    }

    public function setEcurie(?Ecurie $ecurie): static
    {
        $this->ecurie = $ecurie;

        return $this;
    }
}
