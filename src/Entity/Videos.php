<?php

namespace App\Entity;

use App\Repository\VideosRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VideosRepository::class)]
class Videos
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 200, nullable: true)]
    private ?string $titre_video = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description_video = null;

    #[ORM\Column(length: 500, nullable: true)]
    private ?string $urlvideo = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $duree = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $categorie_video = null;

    #[ORM\Column(length: 200, nullable: true)]
    private ?string $niveaucible = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $miniature = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dateajout = null;

    #[ORM\ManyToOne]
    private ?TrainingCenter $formation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitreVideo(): ?string
    {
        return $this->titre_video;
    }

    public function setTitreVideo(?string $titre_video): static
    {
        $this->titre_video = $titre_video;

        return $this;
    }

    public function getDescriptionVideo(): ?string
    {
        return $this->description_video;
    }

    public function setDescriptionVideo(?string $description_video): static
    {
        $this->description_video = $description_video;

        return $this;
    }

    public function getUrlvideo(): ?string
    {
        return $this->urlvideo;
    }

    public function setUrlvideo(?string $urlvideo): static
    {
        $this->urlvideo = $urlvideo;

        return $this;
    }

    public function getDuree(): ?string
    {
        return $this->duree;
    }

    public function setDuree(?string $duree): static
    {
        $this->duree = $duree;

        return $this;
    }

    public function getCategorieVideo(): ?string
    {
        return $this->categorie_video;
    }

    public function setCategorieVideo(?string $categorie_video): static
    {
        $this->categorie_video = $categorie_video;

        return $this;
    }

    public function getNiveaucible(): ?string
    {
        return $this->niveaucible;
    }

    public function setNiveaucible(?string $niveaucible): static
    {
        $this->niveaucible = $niveaucible;

        return $this;
    }

    public function getMiniature(): ?string
    {
        return $this->miniature;
    }

    public function setMiniature(?string $miniature): static
    {
        $this->miniature = $miniature;

        return $this;
    }

    public function getDateajout(): ?\DateTime
    {
        return $this->dateajout;
    }

    public function setDateajout(?\DateTime $dateajout): static
    {
        $this->dateajout = $dateajout;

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
