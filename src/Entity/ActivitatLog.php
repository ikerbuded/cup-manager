<?php

namespace App\Entity;

use App\Repository\ActivitatLogRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ActivitatLogRepository::class)]
class ActivitatLog
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $accio = null;

    #[ORM\Column(length: 50)]
    private ?string $taula = null;

    #[ORM\Column]
    private ?int $identificadorId = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $data = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $usuari = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAccio(): ?string
    {
        return $this->accio;
    }

    public function setAccio(string $accio): static
    {
        $this->accio = $accio;

        return $this;
    }

    public function getTaula(): ?string
    {
        return $this->taula;
    }

    public function setTaula(string $taula): static
    {
        $this->taula = $taula;

        return $this;
    }

    public function getIdentificadorId(): ?int
    {
        return $this->identificadorId;
    }

    public function setIdentificadorId(int $identificadorId): static
    {
        $this->identificadorId = $identificadorId;

        return $this;
    }

    public function getData(): ?\DateTimeImmutable
    {
        return $this->data;
    }

    public function setData(\DateTimeImmutable $data): static
    {
        $this->data = $data;

        return $this;
    }

    public function getUsuari(): ?User
    {
        return $this->usuari;
    }

    public function setUsuari(?User $usuari): static
    {
        $this->usuari = $usuari;
        return $this;
    }
}
