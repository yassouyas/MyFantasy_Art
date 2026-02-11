<?php

namespace App\Entity;

use App\Repository\InterviewRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InterviewRepository::class)]
class Interview
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $candidate_name = null;

    #[ORM\Column(length: 250, nullable: true)]
    private ?string $inter_title = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $date = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTime $time = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $inter_type = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $link = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $result = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Joboffer $joboffer = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCandidateName(): ?string
    {
        return $this->candidate_name;
    }

    public function setCandidateName(?string $candidate_name): static
    {
        $this->candidate_name = $candidate_name;

        return $this;
    }

    public function getInterTitle(): ?string
    {
        return $this->inter_title;
    }

    public function setInterTitle(?string $inter_title): static
    {
        $this->inter_title = $inter_title;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(?\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getTime(): ?\DateTime
    {
        return $this->time;
    }

    public function setTime(?\DateTime $time): static
    {
        $this->time = $time;

        return $this;
    }

    public function getInterType(): ?string
    {
        return $this->inter_type;
    }

    public function setInterType(?string $inter_type): static
    {
        $this->inter_type = $inter_type;

        return $this;
    }

    public function getLink(): ?string
    {
        return $this->link;
    }

    public function setLink(?string $link): static
    {
        $this->link = $link;

        return $this;
    }

    public function getResult(): ?string
    {
        return $this->result;
    }

    public function setResult(?string $result): static
    {
        $this->result = $result;

        return $this;
    }

    public function getJoboffer(): ?Joboffer
    {
        return $this->joboffer;
    }

    public function setJoboffer(?Joboffer $joboffer): static
    {
        $this->joboffer = $joboffer;

        return $this;
    }
}
