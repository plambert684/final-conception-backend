<?php

namespace App\Entity;

use App\Repository\EcurieRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EcurieRepository::class)]
class Ecurie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    /**
     * @var Collection<int, Pilote>
     */
    #[ORM\OneToMany(targetEntity: Pilote::class, mappedBy: 'ecurie')]
    private Collection $pilote_id;

    public function __construct()
    {
        $this->pilote_id = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    /**
     * @return Collection<int, Pilote>
     */
    public function getPiloteId(): Collection
    {
        return $this->pilote_id;
    }

    public function addPiloteId(Pilote $piloteId): static
    {
        if (!$this->pilote_id->contains($piloteId)) {
            $this->pilote_id->add($piloteId);
            $piloteId->setEcurie($this);
        }

        return $this;
    }

    public function removePiloteId(Pilote $piloteId): static
    {
        if ($this->pilote_id->removeElement($piloteId)) {
            // set the owning side to null (unless already changed)
            if ($piloteId->getEcurie() === $this) {
                $piloteId->setEcurie(null);
            }
        }

        return $this;
    }
}
