<?php

namespace App\Entity;

use App\Repository\EquipRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EquipRepository::class)]
class Equip
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 2, nullable: true)]
    private ?string $grup = null;

    #[ORM\Column]
    private ?int $punts = 0;

    #[ORM\Column]
    private ?int $golsfavor = 0;

    #[ORM\Column]
    private ?int $golsContra = 0;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $escut = null;

    #[ORM\Column(length: 7, nullable: true)]
    private ?string $color = '#000000';

    #[ORM\Column(type: 'integer', options: ['default' => 0])]
    private int $partitsJugats = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getGrup(): ?string
    {
        return $this->grup;
    }

    public function setGrup(?string $grup): static
    {
        $this->grup = $grup;

        return $this;
    }

    public function getPunts(): ?int
    {
        return $this->punts;
    }

    public function setPunts(int $punts): static
    {
        $this->punts = $punts;

        return $this;
    }

    public function getGolsfavor(): ?int
    {
        return $this->golsfavor;
    }

    public function setGolsfavor(int $golsfavor): static
    {
        $this->golsfavor = $golsfavor;

        return $this;
    }

    public function getGolsContra(): ?int
    {
        return $this->golsContra;
    }

    public function setGolsContra(int $golsContra): static
    {
        $this->golsContra = $golsContra;

        return $this;
    }

    public function getEscutUrl(): string
    {
        if (!$this->escut) {
            return 'images/default-escut.svg';
        }

        return 'uploads/escuts/' . $this->escut;
    }

    public function getEscut(): ?string
    {
        return $this->escut;
    }

    public function setEscut(?string $escut): static
    {
        $this->escut = $escut;

        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(?string $color): self
    {
        $this->color = $color;
        return $this;
    }

    public function getPartitsJugats(): int
    {
        return $this->partitsJugats;
    }

    public function setPartitsJugats(int $partitsJugats): self
    {
        $this->partitsJugats = max(0, $partitsJugats);
        return $this;
    }

    public function esEquipDeLliga(): bool
    {
        return in_array($this->grup, ['A', 'B']);
    }
}
