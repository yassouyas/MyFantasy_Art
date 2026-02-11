<?php

namespace App\Entity;

use App\Repository\EventRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EventRepository::class)]
class Event
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $event_title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $event_description = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $event_date = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTime $event_time = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $event_categorie = null;

    #[ORM\Column(length: 500)]
    private ?string $event_image = null;

    #[ORM\Column(length: 20)]
    private ?string $event_status = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Lieux $lieu = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEventTitle(): ?string
    {
        return $this->event_title;
    }

    public function setEventTitle(?string $event_title): static
    {
        $this->event_title = $event_title;

        return $this;
    }

    public function getEventDescription(): ?string
    {
        return $this->event_description;
    }

    public function setEventDescription(?string $event_description): static
    {
        $this->event_description = $event_description;

        return $this;
    }

    public function getEventDate(): ?\DateTime
    {
        return $this->event_date;
    }

    public function setEventDate(\DateTime $event_date): static
    {
        $this->event_date = $event_date;

        return $this;
    }

    public function getEventTime(): ?\DateTime
    {
        return $this->event_time;
    }

    public function setEventTime(?\DateTime $event_time): static
    {
        $this->event_time = $event_time;

        return $this;
    }

    public function getEventCategorie(): ?string
    {
        return $this->event_categorie;
    }

    public function setEventCategorie(?string $event_categorie): static
    {
        $this->event_categorie = $event_categorie;

        return $this;
    }

    public function getEventImage(): ?string
    {
        return $this->event_image;
    }

    public function setEventImage(string $event_image): static
    {
        $this->event_image = $event_image;

        return $this;
    }

    public function getEventStatus(): ?string
    {
        return $this->event_status;
    }

    public function setEventStatus(string $event_status): static
    {
        $this->event_status = $event_status;

        return $this;
    }

    public function getLieu(): ?Lieux
    {
        return $this->lieu;
    }

    public function setLieu(?Lieux $lieu): static
    {
        $this->lieu = $lieu;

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
}
