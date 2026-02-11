<?php

namespace App\Entity;

use App\Repository\InscriptionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InscriptionRepository::class)]
class Inscription
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nom = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $statut = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $motivation = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dateinscription = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $disponibilite = null;

    #[ORM\Column(length: 200, nullable: true)]
    private ?string $niveauactuel = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $tlf = null;

    #[ORM\Column(nullable: true)]
    private ?bool $acceptcondition = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?TrainingCenter $formation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(?string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getMotivation(): ?string
    {
        return $this->motivation;
    }

    public function setMotivation(?string $motivation): static
    {
        $this->motivation = $motivation;

        return $this;
    }

    public function getDateinscription(): ?\DateTime
    {
        return $this->dateinscription;
    }

    public function setDateinscription(?\DateTime $dateinscription): static
    {
        $this->dateinscription = $dateinscription;

        return $this;
    }

    public function getDisponibilite(): ?string
    {
        return $this->disponibilite;
    }

    public function setDisponibilite(?string $disponibilite): static
    {
        $this->disponibilite = $disponibilite;

        return $this;
    }

    public function getNiveauactuel(): ?string
    {
        return $this->niveauactuel;
    }

    public function setNiveauactuel(?string $niveauactuel): static
    {
        $this->niveauactuel = $niveauactuel;

        return $this;
    }

    public function getTlf(): ?string
    {
        return $this->tlf;
    }

    public function setTlf(?string $tlf): static
    {
        $this->tlf = $tlf;

        return $this;
    }

    public function isAcceptcondition(): ?bool
    {
        return $this->acceptcondition;
    }

    public function setAcceptcondition(?bool $acceptcondition): static
    {
        $this->acceptcondition = $acceptcondition;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getFormation(): ?TrainingCenter
    {
        return $this->formation;
    }

    public function setFormation(?TrainingCenter $formation): static
    {
        $this->formation = $formation;

        return $this;
    }
}
