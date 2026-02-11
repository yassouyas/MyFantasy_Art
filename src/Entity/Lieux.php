<?php

namespace App\Entity;

use App\Repository\LieuxRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LieuxRepository::class)]
class Lieux
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $place_name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $place_address = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $place_city = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $state = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $country = null;

    #[ORM\Column]
    private ?int $place_capacity = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPlaceName(): ?string
    {
        return $this->place_name;
    }

    public function setPlaceName(?string $place_name): static
    {
        $this->place_name = $place_name;

        return $this;
    }

    public function getPlaceAddress(): ?string
    {
        return $this->place_address;
    }

    public function setPlaceAddress(?string $place_address): static
    {
        $this->place_address = $place_address;

        return $this;
    }

    public function getPlaceCity(): ?string
    {
        return $this->place_city;
    }

    public function setPlaceCity(?string $place_city): static
    {
        $this->place_city = $place_city;

        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(?string $state): static
    {
        $this->state = $state;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): static
    {
        $this->country = $country;

        return $this;
    }

    public function getPlaceCapacity(): ?int
    {
        return $this->place_capacity;
    }

    public function setPlaceCapacity(int $place_capacity): static
    {
        $this->place_capacity = $place_capacity;

        return $this;
    }
}
