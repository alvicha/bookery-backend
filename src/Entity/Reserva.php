<?php

namespace App\Entity;

use App\Repository\ReservaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReservaRepository::class)]
class Reserva
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'date')]
    private ?\DateTimeInterface $fechaReserva = null;

    #[ORM\Column(type: 'string', length: 8, nullable: true)]
    private ?string $horaReserva = null;

    #[ORM\Column(type: 'string', columnDefinition: "ENUM('pendiente', 'confirmada', 'cancelada')")]
    private string $estado;

    #[ORM\ManyToOne(targetEntity: Usuarios::class, inversedBy: 'reservas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Usuarios $usuario = null;

    #[ORM\ManyToMany(targetEntity: Libro::class, inversedBy: 'reservas')]
    #[ORM\JoinTable(name: 'reservas_libros')]
    private Collection $libros;

    public function __construct()
    {
        $this->libros = new ArrayCollection();
    }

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
    
    public function getFechaReserva(): ?\DateTimeInterface
    {
        return $this->fechaReserva;
    }

    public function setFechaReserva(?\DateTimeInterface $fechaReserva): void
    {
        $this->fechaReserva = $fechaReserva;
    }

    public function getHora(): ?string
    {
        return $this->horaReserva;
    }

    public function setHora(?string $horaReserva): self
    {
        $this->horaReserva = $horaReserva;
        return $this;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }

    public function setEstado(string $estado): void
    {
        $this->estado = $estado;
    }

    public function getLibros(): Collection
    {
        return $this->libros;
    }

    public function setLibros(Collection $libros): static
    {
        $this->libros = $libros;

        return $this;
    }

    public function addBookToBooking(Libro $libro): bool
    {
        if ($this->libros->contains($libro)) {
            return true;
        }

        $this->libros->add($libro);
        return false;
    }

    public function removeBookBooking(Libro $libro): static
    {
        $this->libros->removeElement($libro);
        return $this;
    }

}
