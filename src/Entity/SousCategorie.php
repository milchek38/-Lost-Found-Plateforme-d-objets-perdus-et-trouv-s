<?php

namespace App\Entity;

use App\Repository\SousCategorieRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SousCategorieRepository::class)]
class SousCategorie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 130)]
    private ?string $nom = null;

    #[ORM\OneToMany(mappedBy: 'sousCategorie', targetEntity: AnnonceRecherche::class)]
    private Collection $annonceRecherche;

    #[ORM\OneToMany(mappedBy: 'sousCategorie', targetEntity: AnnonceTrouve::class)]
    private Collection $AnnonceTrouve;

    #[ORM\ManyToOne(inversedBy: 'sousCategorie')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Categorie $categorie = null;

    public function __toString(): string
{
    return $this->nom . ' (' . $this->getCategorieName() . ')';
}

    public function __construct()
    {
        $this->annonceRecherche = new ArrayCollection();
        $this->AnnonceTrouve = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * @return Collection<int, AnnonceRecherche>
     */
    public function getAnnonceRecherche(): Collection
    {
        return $this->annonceRecherche;
    }

    public function addAnnonceRecherche(AnnonceRecherche $annonceRecherche): self
    {
        if (!$this->annonceRecherche->contains($annonceRecherche)) {
            $this->annonceRecherche->add($annonceRecherche);
            $annonceRecherche->setSousCategorie($this);
        }

        return $this;
    }

    public function removeAnnonceRecherche(AnnonceRecherche $annonceRecherche): self
    {
        if ($this->annonceRecherche->removeElement($annonceRecherche)) {
            // set the owning side to null (unless already changed)
            if ($annonceRecherche->getSousCategorie() === $this) {
                $annonceRecherche->setSousCategorie(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, AnnonceTrouve>
     */
    public function getAnnonceTrouve(): Collection
    {
        return $this->AnnonceTrouve;
    }

    public function addAnnonceTrouve(AnnonceTrouve $annonceTrouve): self
    {
        if (!$this->AnnonceTrouve->contains($annonceTrouve)) {
            $this->AnnonceTrouve->add($annonceTrouve);
            $annonceTrouve->setSousCategorie($this);
        }

        return $this;
    }

    public function removeAnnonceTrouve(AnnonceTrouve $annonceTrouve): self
    {
        if ($this->AnnonceTrouve->removeElement($annonceTrouve)) {
            // set the owning side to null (unless already changed)
            if ($annonceTrouve->getSousCategorie() === $this) {
                $annonceTrouve->setSousCategorie(null);
            }
        }

        return $this;
    }

    public function getCategorieName(): string
  {
    return $this->getCategorie()->getNom();
  }

    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
        
    }

    public function setCategorie(?Categorie $categorie): self
    {
        $this->categorie = $categorie;

        return $this;
    }
}
