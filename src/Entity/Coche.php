<?php

namespace App\Entity;

use App\Repository\CocheRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CocheRepository::class)]
class Coche
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10)]
    private ?string $matricula = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $itv = null;

    #[ORM\Column]
    private ?int $anios = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $fechaCompra = null;

    #[ORM\Column(length: 30)]
    private ?string $color = null;

    #[ORM\Column]
    private ?bool $disponible = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMatricula(): ?string
    {
        return $this->matricula;
    }

    public function setMatricula(string $matricula): static
    {
        $this->matricula = $matricula;

        return $this;
    }

    public function getItv(): ?\DateTime
    {
        return $this->itv;
    }

    public function setItv(\DateTime $itv): static
    {
        $this->itv = $itv;

        return $this;
    }

    public function getAnios(): ?int
    {
        return $this->anios;
    }

    public function setAnios(int $anios): static
    {
        $this->anios = $anios;

        return $this;
    }

    public function getFechaCompra(): ?\DateTime
    {
        return $this->fechaCompra;
    }

    public function setFechaCompra(\DateTime $fechaCompra): static
    {
        $this->fechaCompra = $fechaCompra;

        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(string $color): static
    {
        $this->color = $color;

        return $this;
    }

    public function isDisponible(): ?bool
    {
        return $this->disponible;
    }

    public function setDisponible(bool $disponible): static
    {
        $this->disponible = $disponible;

        return $this;
    }
}
