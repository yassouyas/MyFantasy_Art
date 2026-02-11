<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $product_name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $product_description = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $product_price = null;

    #[ORM\Column]
    private ?int $quantity = null;

    #[ORM\Column(length: 500)]
    private ?string $product_image = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $product_categorie = null;

    #[ORM\Column(length: 20)]
    private ?string $product_status = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProductName(): ?string
    {
        return $this->product_name;
    }

    public function setProductName(?string $product_name): static
    {
        $this->product_name = $product_name;

        return $this;
    }

    public function getProductDescription(): ?string
    {
        return $this->product_description;
    }

    public function setProductDescription(?string $product_description): static
    {
        $this->product_description = $product_description;

        return $this;
    }

    public function getProductPrice(): ?string
    {
        return $this->product_price;
    }

    public function setProductPrice(?string $product_price): static
    {
        $this->product_price = $product_price;

        return $this;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): static
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function getProductImage(): ?string
    {
        return $this->product_image;
    }

    public function setProductImage(string $product_image): static
    {
        $this->product_image = $product_image;

        return $this;
    }

    public function getProductCategorie(): ?string
    {
        return $this->product_categorie;
    }

    public function setProductCategorie(?string $product_categorie): static
    {
        $this->product_categorie = $product_categorie;

        return $this;
    }

    public function getProductStatus(): ?string
    {
        return $this->product_status;
    }

    public function setProductStatus(string $product_status): static
    {
        $this->product_status = $product_status;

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
