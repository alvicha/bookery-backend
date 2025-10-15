<?php

namespace App\Entity;

use App\Repository\CategoriasRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategoriasRepository::class)]
class Categorias
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(type: 'string', length: 255)]
    private ?string $nombre = null;
    #[ORM\Column(type: 'text')]
    private string $descripcion;
    #[ORM\OneToMany(targetEntity: Libro::class, mappedBy: 'categoria', cascade: ['persist', 'remove'])]
    private Collection $libros;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;

        return $this;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): void
    {
        $this->descripcion = $descripcion;
    }

    public function getLibros(): Collection
    {
        return $this->libros;
    }

    public function setLibros(Collection $libros): void
    {
        $this->libros = $libros;
    }
}
