<?php

namespace App\Entity;

use App\Enum\StatutPilote;
use App\Repository\PiloteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PiloteRepository::class)]
class Pilote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?int $pointsPermis = null;

    #[ORM\Column(nullable: true, enumType: StatutPilote::class)]
    private ?StatutPilote $statut = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Ecurie $ecurie_id = null;

    #[ORM\ManyToOne(inversedBy: 'pilote_id')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Ecurie $ecurie = null;

    /**
     * @var Collection<int, Infraction>
     */
    #[ORM\OneToMany(targetEntity: Infraction::class, mappedBy: 'pilote_id')]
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

    public function getEcurieId(): ?Ecurie
    {
        return $this->ecurie_id;
    }

    public function setEcurieId(?Ecurie $ecurie_id): static
    {
        $this->ecurie_id = $ecurie_id;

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
            $infraction->setPiloteId($this);
        }

        return $this;
    }

    public function removeInfraction(Infraction $infraction): static
    {
        if ($this->infractions->removeElement($infraction)) {
            // set the owning side to null (unless already changed)
            if ($infraction->getPiloteId() === $this) {
                $infraction->setPiloteId(null);
            }
        }

        return $this;
    }
}
