<?php

namespace App\Entity;

use App\Repository\TrouveurObjetRepository;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TrouveurObjetRepository::class)]
class TrouveurObjet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // #[ORM\ManyToOne]
    // #[ORM\JoinColumn(nullable: false)]
    // private ?Adresse $idAdresse = null;

    #[ORM\OneToMany(mappedBy: 'trouveurObjet', targetEntity: AnnonceTrouve::class)]
    private Collection $numAnnonce;
    
    #[ORM\Column(length: 255)]
    #[Assert\Iban(message: 'Ceci n\'est pas un numéro de compte bancaire international (IBAN) valide.')]
    private ?string $rib = null;

    #[ORM\OneToOne(inversedBy: 'trouveurObjet', cascade: ['persist', 'remove'])]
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
      

        $this->numAnnonce = new ArrayCollection();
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
     * @return Collection<int, AnnonceTrouve>
     */
    public function getNumAnnonce(): Collection
    {
        return $this->numAnnonce;
    }

    public function addNumAnnonce(AnnonceTrouve $numAnnonce): self
    {
        if (!$this->numAnnonce->contains($numAnnonce)) {
            $this->numAnnonce->add($numAnnonce);
            $numAnnonce->setTrouveurObjet($this);
        }

        return $this;
    }

    public function removeNumAnnonce(AnnonceTrouve $numAnnonce): self
    {
        if ($this->numAnnonce->removeElement($numAnnonce)) {
            // set the owning side to null (unless already changed)
            if ($numAnnonce->getTrouveurObjet() === $this) {
                $numAnnonce->setTrouveurObjet(null);
            }
        }

        return $this;
    }

    public function getRib(): ?string
    {
        return $this->rib;
    }

    public function setRib(string $rib): self
    {
        $this->rib = $rib;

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
