<?php

namespace App\Entity;

use App\Enum\StatutPilote;
use App\Repository\PiloteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PiloteRepository::class)]
class Pilote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['ecurie:read', 'pilote:read', 'infraction:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Assert\Length(min: 3, max: 50)]
    #[Groups(['ecurie:read', 'pilote:read', 'infraction:read'])]
    private ?string $prenom = null;

    #[ORM\Column(length: 150)]
    #[Assert\Length(min: 3, max: 150)]
    #[Groups(['ecurie:read', 'pilote:read', 'infraction:read'])]
    private ?string $nom = null;

    #[ORM\Column(options: ['default' => 12])]
    #[Assert\Range(min: 0, max: 12)]
    #[Groups(['pilote:read'])]
    private ?int $pointsPermis = 12;

    #[ORM\Column(enumType: StatutPilote::class)]
    #[Groups(['ecurie:read', 'pilote:read'])]
    private ?StatutPilote $statut = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Groups(['pilote:read'])]
    private ?\DateTimeImmutable $dateDebutF1 = null;

    #[ORM\ManyToOne(inversedBy: 'pilotes')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['pilote:read'])]
    private ?Ecurie $ecurie = null;

    /**
     * @var Collection<int, Infraction>
     */
    #[ORM\OneToMany(targetEntity: Infraction::class, mappedBy: 'pilote')]
    private Collection $infractions;

    public function __construct()
    {
        $this->infractions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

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

    public function getPointsPermis(): ?int
    {
        return $this->pointsPermis;
    }

    public function setPointsPermis(int $pointsPermis): static
    {
        $this->pointsPermis = $pointsPermis;

        return $this;
    }

    public function getStatut(): ?StatutPilote
    {
        return $this->statut;
    }

    public function setStatut(?StatutPilote $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getDateDebutF1(): ?\DateTimeImmutable
    {
        return $this->dateDebutF1;
    }

    public function setDateDebutF1(\DateTimeImmutable $dateDebutF1): static
    {
        $this->dateDebutF1 = $dateDebutF1;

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

    /**
     * @return Collection<int, Infraction>
     */
    public function getInfractions(): Collection
    {
        return $this->infractions;
    }

    public function addInfraction(Infraction $infraction): static
    {
        if (!$this->infractions->contains($infraction)) {
            $this->infractions->add($infraction);
            $infraction->setPilote($this);
        }

        return $this;
    }

    public function removeInfraction(Infraction $infraction): static
    {
        if ($this->infractions->removeElement($infraction)) {
            // set the owning side to null (unless already changed)
            if ($infraction->getPilote() === $this) {
                $infraction->setPilote(null);
            }
        }

        return $this;
    }
}
