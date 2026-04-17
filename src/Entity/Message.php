<?php

namespace App\Entity;

use App\Repository\MessageRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MessageRepository::class)]
class Message
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $messageDate = null;

    #[ORM\Column(length: 100)]
    private ?string $messageTitre = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $messageContenu = null;

    #[ORM\ManyToOne(inversedBy: 'messages')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $idExpediteur = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $idDestinataire = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Transaction $transaction = null;

    #[ORM\Column(nullable: true)]
    private ?bool $statut = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMessageDate(): ?\DateTimeInterface
    {
        return $this->messageDate;
    }

    public function setMessageDate(\DateTimeInterface $messageDate): self
    {
        $this->messageDate = $messageDate;

        return $this;
    }

    public function getMessageTitre(): ?string
    {
        return $this->messageTitre;
    }

    public function setMessageTitre(string $messageTitre): self
    {
        $this->messageTitre = $messageTitre;

        return $this;
    }

    public function getMessageContenu(): ?string
    {
        return $this->messageContenu;
    }

    public function setMessageContenu(string $messageContenu): self
    {
        $this->messageContenu = $messageContenu;

        return $this;
    }

    public function getIdExpediteur(): ?User
    {
        return $this->idExpediteur;
    }

    public function setIdExpediteur(?User $idExpediteur): self
    {
        $this->idExpediteur = $idExpediteur;

        return $this;
    }

    public function getIdDestinataire(): ?User
    {
        return $this->idDestinataire;
    }

    public function setIdDestinataire(?User $idDestinataire): self
    {
        $this->idDestinataire = $idDestinataire;

        return $this;
    }

    public function getTransaction(): ?Transaction
    {
        return $this->transaction;
    }

    public function setTransaction(?Transaction $transaction): self
    {
        $this->transaction = $transaction;

        return $this;
    }

    public function isStatut(): ?bool
    {
        return $this->statut;
    }

    public function setStatut(?bool $statut): self
    {
        $this->statut = $statut;

        return $this;
    }
}
