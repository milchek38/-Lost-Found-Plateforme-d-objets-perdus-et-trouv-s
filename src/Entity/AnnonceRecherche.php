<?php

namespace App\Entity;

use Vich\UploaderBundle\Mapping\Annotation as Vich;
use App\Repository\AnnonceRechercheRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AnnonceRechercheRepository::class)]
/**
 * @Vich\Uploadable
 */
class AnnonceRecherche
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $adresseLieu = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $texte = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    /**
     * @Vich\UploadableField(mapping="photoRecherche", fileNameProperty="photo")
     */
    private $photoFile;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $maj = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $datePublication = null;

    #[ORM\Column]
    #[Assert\NotBlank([
        'message' => 'Veuillez saisir un Prix'
    ])]
    private ?float $prix = null;

    #[ORM\ManyToOne(inversedBy: 'numeroAnnonce')]
    #[ORM\JoinColumn(nullable: false)]
    private ?DemandeurObjet $demandeurObjet = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank([
        'message' => 'Veuillez mettre un Pays'
    ])]
    private ?string $Pays = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $departement = null;

    #[ORM\Column(length: 150)]
    private ?string $titre = null;

    #[ORM\OneToOne(mappedBy: 'AnnonceRecherche', cascade: ['persist', 'remove'])]
    private ?Transaction $transaction = null;

    #[ORM\ManyToOne(inversedBy: 'annonceRecherche')]
    #[ORM\JoinColumn(nullable: false)]
    private ?SousCategorie $sousCategorie = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAdresseLieu(): ?string
    {
        return $this->adresseLieu;
    }

    public function setAdresseLieu(string $adresseLieu): self
    {
        $this->adresseLieu = $adresseLieu;

        return $this;
    }

    public function getTexte(): ?string
    {
        return $this->texte;
    }

    public function setTexte(?string $texte): self
    {
        $this->texte = $texte;

        return $this;
    }


    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): self
    {
        $this->photo = $photo;

        return $this;
    }

    public function getMaj(): ?\DateTimeInterface
    {
        return $this->maj;
    }

    public function setMaj(?\DateTimeInterface $maj): self
    {
        $this->maj = $maj;

        return $this;
    }

    public function getDatePublication(): ?\DateTimeInterface
    {
        return $this->datePublication;
    }

    public function setDatePublication(\DateTimeInterface $datePublication): self
    {
        $this->datePublication = $datePublication;

        return $this;
    }

    public function getPrix(): ?float
    {
        return $this->prix;
    }

    public function setPrix(float $prix): self
    {
        $this->prix = $prix;

        return $this;
    }

    public function getDemandeurObjet(): ?DemandeurObjet
    {
        return $this->demandeurObjet;
    }

    public function setDemandeurObjet(?DemandeurObjet $demandeurObjet): self
    {
        $this->demandeurObjet = $demandeurObjet;

        return $this;
    }

    /**
     * Get the value of photoFile
     */ 
    public function getPhotoFile()
    {
        return $this->photoFile;
    }

    /**
     * Set the value of photoFile
     *
     * @return  self
     */ 
    public function setPhotoFile($photoFile)
    {
        $this->photoFile = $photoFile;
        
        if (null !== $photoFile){
            $this->maj = new \DateTimeImmutable();
        }

        return $this;
    }

    public function getPays(): ?string
    {
        return $this->Pays;
    }

    public function setPays(?string $Pays): self
    {
        $this->Pays = $Pays;

        return $this;
    }

    public function getDepartement(): ?string
    {
        return $this->departement;
    }

    public function setDepartement(?string $departement): self
    {
        $this->departement = $departement;

        return $this;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): self
    {
        $this->titre = $titre;

        return $this;
    }

    public function getTransaction(): ?Transaction
    {
        return $this->transaction;
    }

    public function setTransaction(?Transaction $transaction): self
    {
        // unset the owning side of the relation if necessary
        if ($transaction === null && $this->transaction !== null) {
            $this->transaction->setAnnonceRecherche(null);
        }

        // set the owning side of the relation if necessary
        if ($transaction !== null && $transaction->getAnnonceRecherche() !== $this) {
            $transaction->setAnnonceRecherche($this);
        }

        $this->transaction = $transaction;

        return $this;
    }

    public function getSousCategorie(): ?SousCategorie
    {
        return $this->sousCategorie;
    }

    public function setSousCategorie(?SousCategorie $sousCategorie): self
    {
        $this->sousCategorie = $sousCategorie;

        return $this;
    }
   
}
