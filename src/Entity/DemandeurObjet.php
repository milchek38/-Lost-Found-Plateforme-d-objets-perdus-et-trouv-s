<?php

namespace App\Entity;

use App\Repository\DemandeurObjetRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DemandeurObjetRepository::class)]
class DemandeurObjet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // #[ORM\ManyToOne]
    // #[ORM\JoinColumn(nullable: false)]
    // private ?Adresse $idAdresse = null;

    #[ORM\OneToMany(mappedBy: 'demandeurObjet', targetEntity: AnnonceRecherche::class)]
    private Collection $numeroAnnonce;

    #[ORM\OneToOne(inversedBy: 'demandeurObjet', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $idUser = null;

    #[ORM\Column(length: 255)]
    private ?string $pays = null;

    #[ORM\Column(length: 255)]
    private ?string $rue = null;

    #[ORM\Column(length: 255)]
    private ?string $ville = null;

    #[ORM\Column(length: 255)]
    private ?string $codePostal = null;

    public function __construct()
    {
        $this->numeroAnnonce = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    // public function getIdAdresse(): ?Adresse
    // {
    //     return $this->idAdresse;
    // }

    // public function setIdAdresse(?Adresse $idAdresse): self
    // {
    //     $this->idAdresse = $idAdresse;

    //     return $this;
    // }

    /**
     * @return Collection<int, AnnonceRecherche>
     */
    public function getNumeroAnnonce(): Collection
    {
        return $this->numeroAnnonce;
    }

    public function addNumeroAnnonce(AnnonceRecherche $numeroAnnonce): self
    {
        if (!$this->numeroAnnonce->contains($numeroAnnonce)) {
            $this->numeroAnnonce->add($numeroAnnonce);
            $numeroAnnonce->setDemandeurObjet($this);
        }

        return $this;
    }

    public function removeNumeroAnnonce(AnnonceRecherche $numeroAnnonce): self
    {
        if ($this->numeroAnnonce->removeElement($numeroAnnonce)) {
            // set the owning side to null (unless already changed)
            if ($numeroAnnonce->getDemandeurObjet() === $this) {
                $numeroAnnonce->setDemandeurObjet(null);
            }
        }

        return $this;
    }

    public function getIdUser(): ?User
    {
        return $this->idUser;
    }

    public function setIdUser(User $idUser): self
    {
        $this->idUser = $idUser;

        return $this;
    }

    public function getPays(): ?string
    {
        return $this->pays;
    }

    public function setPays(string $pays): self
    {
        $this->pays = $pays;

        return $this;
    }

    public function getRue(): ?string
    {
        return $this->rue;
    }

    public function setRue(string $rue): self
    {
        $this->rue = $rue;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(string $ville): self
    {
        $this->ville = $ville;

        return $this;
    }

    public function getCodePostal(): ?string
    {
        return $this->codePostal;
    }

    public function setCodePostal(string $codePostal): self
    {
        $this->codePostal = $codePostal;

        return $this;
    }
}
