<?php

namespace App\Entity;

use App\Repository\NotificationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NotificationRepository::class)]
class Notification
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $DateDenvoi = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $contenu = null;

    #[ORM\ManyToOne(inversedBy: 'notifications')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $idUser = null;

    #[ORM\Column(length: 255)]
    private ?string $typeNotif = null;

    #[ORM\Column(nullable: true)]
    private ?int $numeroAnnonceRecherche = null;

    #[ORM\Column]
    private ?bool $statut = null;

    #[ORM\Column]
    private ?int $idExpediteur = null;

    #[ORM\Column(nullable: true)]
    private ?int $numeroAnnonceTrouve = null;

    #[ORM\Column(nullable: true)]
    private ?int $idTransaction = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateDenvoi(): ?\DateTimeInterface
    {
        return $this->DateDenvoi;
    }

    public function setDateDenvoi(\DateTimeInterface $DateDenvoi): self
    {
        $this->DateDenvoi = $DateDenvoi;

        return $this;
    }

    public function getContenu(): ?string
    {
        return $this->contenu;
    }

    public function setContenu(string $contenu): self
    {
        $this->contenu = $contenu;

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

    public function getTypeNotif(): ?string
    {
        return $this->typeNotif;
    }

    public function setTypeNotif(string $typeNotif): self
    {
        $this->typeNotif = $typeNotif;

        return $this;
    }

    public function getNumeroAnnonceRecherche(): ?int
    {
        return $this->numeroAnnonceRecherche;
    }

    public function setNumeroAnnonceRecherche(?int $numeroAnnonceRecherche): self
    {
        $this->numeroAnnonceRecherche = $numeroAnnonceRecherche;

        return $this;
    }

    public function isStatut(): ?bool
    {
        return $this->statut;
    }

    public function setStatut(bool $statut): self
    {
        $this->statut = $statut;

        return $this;
    }

    public function getIdExpediteur(): ?int
    {
        return $this->idExpediteur;
    }

    public function setIdExpediteur(int $idExpediteur): self
    {
        $this->idExpediteur = $idExpediteur;

        return $this;
    }

    public function getNumeroAnnonceTrouve(): ?int
    {
        return $this->numeroAnnonceTrouve;
    }

    public function setNumeroAnnonceTrouve(?int $numeroAnnonceTrouve): self
    {
        $this->numeroAnnonceTrouve = $numeroAnnonceTrouve;

        return $this;
    }

    public function getIdTransaction(): ?int
    {
        return $this->idTransaction;
    }

    public function setIdTransaction(?int $idTransaction): self
    {
        $this->idTransaction = $idTransaction;

        return $this;
    }
}
