<?php

namespace App\Entity;

use App\Repository\TransactionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TransactionRepository::class)]
class Transaction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255, columnDefinition:"enum( 'En attente de paiement', 'En attente de validation','Validé','Archivé')")]
    private ?string $statut = null;


    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateDeTransaction = null;

    #[ORM\ManyToOne(inversedBy: 'transaction')]
    private ?AnnonceRecherche $AnnonceRecherche = null;

    #[ORM\ManyToOne(inversedBy: 'transaction')]
    private ?AnnonceTrouve $AnnonceTrouve = null;

    #[ORM\ManyToOne(inversedBy: 'transactions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $idUser = null;

    #[ORM\Column]
    private ?int $idCreateur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): self
    {
        $this->statut = $statut;

        return $this;
    }

    public function getDateDeTransaction(): ?\DateTimeInterface
    {
        return $this->dateDeTransaction;
    }

    public function setDateDeTransaction(\DateTimeInterface $dateDeTransaction): self
    {
        $this->dateDeTransaction = $dateDeTransaction;

        return $this;
    }

    public function getAnnonceRecherche(): ?AnnonceRecherche
    {
        return $this->AnnonceRecherche;
    }

    public function setAnnonceRecherche(?AnnonceRecherche $AnnonceRecherche): self
    {
        $this->AnnonceRecherche = $AnnonceRecherche;

        return $this;
    }

    public function getAnnonceTrouve(): ?AnnonceTrouve
    {
        return $this->AnnonceTrouve;
    }

    public function setAnnonceTrouve(?AnnonceTrouve $AnnonceTrouve): self
    {
        $this->AnnonceTrouve = $AnnonceTrouve;

        return $this;
    }

    public function getIdUser(): ?User
    {
        return $this->idUser;
    }

    public function setIdUser(?User $idUser): self
    {
        $this->idUser = $idUser;

        return $this;
    }

    public function getIdCreateur(): ?int
    {
        return $this->idCreateur;
    }

    public function setIdCreateur(int $idCreateur): self
    {
        $this->idCreateur = $idCreateur;

        return $this;
    }
}
