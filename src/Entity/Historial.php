<?php

namespace App\Entity;

use App\Repository\HistorialRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HistorialRepository::class)]
class Historial
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Usuarios::class, inversedBy: 'historial')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Usuarios $usuario = null;

    #[ORM\ManyToOne(targetEntity: Libro::class, inversedBy: 'historial')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Libro $libro = null;

    #[ORM\Column(type: "date")]
    private \DateTimeInterface $fechaHistorial;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsuario(): ?Usuarios
    {
        return $this->usuario;
    }

    public function setUsuario(?Usuarios $usuario): void
    {
        $this->usuario = $usuario;
    }

    public function getLibro(): ?Libro
    {
        return $this->libro;
    }

    public function setLibro(?Libro $libro): static
    {
        $this->libro = $libro;
        return $this;
    }

    public function getFechaHistorial(): \DateTimeInterface
    {
        return $this->fechaHistorial;
    }

    public function setFechaHistorial(\DateTimeInterface $fechaHistorial): static
    {
        $this->fechaHistorial = $fechaHistorial;
        return $this;
    }

}
