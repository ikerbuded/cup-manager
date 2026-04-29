<?php

namespace App\Entity;

use App\Repository\PartitRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PartitRepository::class)]
class Partit
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Equip::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Equip $local = null;

    #[ORM\ManyToOne(targetEntity: Equip::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Equip $visitant = null;

    #[ORM\Column(nullable: true)]
    private ?int $golsLocal = null;

    #[ORM\Column(nullable: true)]
    private ?int $golsVisitant = null;

    #[ORM\Column(length: 30)]
    private ?string $estat = "Pendent";

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $dataPartit = null;

    #[ORM\Column(length: 2, nullable: true)]
    private ?string $grup = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLocal(): ?Equip
    {
        return $this->local;
    }

    public function setLocal(?Equip $local): static
    {
        $this->local = $local;
        return $this;
    }

    public function getVisitant(): ?Equip
    {
        return $this->visitant;
    }

    public function setVisitant(?Equip $visitant): static
    {
        $this->visitant = $visitant;

        return $this;
    }

    public function getGolsLocal(): ?int
    {
        return $this->golsLocal;
    }

    public function setGolsLocal(?int $golsLocal): static
    {
        $this->golsLocal = $golsLocal;

        return $this;
    }

    public function getGolsVisitant(): ?int
    {
        return $this->golsVisitant;
    }

    public function setGolsVisitant(?int $golsVisitant): static
    {
        $this->golsVisitant = $golsVisitant;

        return $this;
    }

    public function getEstat(): ?string
    {
        return $this->estat;
    }

    public function setEstat(string $estat): static
    {
        $this->estat = $estat;

        return $this;
    }

    public function getDataPartit(): ?\DateTimeImmutable
    {
        return $this->dataPartit;
    }

    public function setDataPartit(?\DateTimeImmutable $dataPartit): static
    {
        $this->dataPartit = $dataPartit;

        return $this;
    }

    public function getGrup(): ?string
    {
        return $this->grup;
    }

    public function setGrup(string $grup): static
    {
        $this->grup = $grup;

        return $this;
    }
}
