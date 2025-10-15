<?php

namespace App\Entity;

use App\Repository\LibroRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LibroRepository::class)]
class Libro
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titulo = null;

    #[ORM\Column(length: 255)]
    private ?string $autor = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $editorial = null;

    #[ORM\Column(length: 4)]
    private ?string $anyo_publicacion = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $descripcion = null;

    #[ORM\Column(type: "text", nullable: true)]
    private ?string $imagen = null;

    #[ORM\Column(type: 'string', length: 13, unique: true)]
    private string $isbn;

    #[ORM\Column(type: 'integer')]
    private ?int $num_paginas = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $idioma = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private float $precio;

    #[ORM\ManyToOne(targetEntity: Categorias::class, inversedBy: 'libros')]
    #[ORM\JoinColumn(nullable: false)]
    private Categorias $categoria;

    #[ORM\ManyToMany(targetEntity: Reserva::class, mappedBy: 'libros')]
    private Collection $reservas;

    #[ORM\OneToMany(targetEntity: Valoraciones::class, mappedBy: 'libro', cascade: ['persist', 'remove'])]
    private Collection $valoraciones;

    #[ORM\OneToMany(targetEntity: Historial::class, mappedBy: 'libro')]
    private Collection $historial;

    #[ORM\OneToMany(targetEntity: Favoritos::class, mappedBy: 'libro', cascade: ['persist', 'remove'])]
    private Collection $favoritos;

    public function getCategoria(): ?Categorias
    {
        return $this->categoria;
    }

    public function setCategoria(?Categorias $categoria): void
    {
        $this->categoria = $categoria;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitulo(): ?string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): static
    {
        $this->titulo = $titulo;

        return $this;
    }

    public function getAutor(): ?string
    {
        return $this->autor;
    }

    public function getNumPaginas(): ?int
    {
        return $this->num_paginas;
    }

    public function setNumPaginas(?int $num_paginas): void
    {
        $this->num_paginas = $num_paginas;
    }

    public function getIsbn(): ?string
    {
        return $this->isbn;
    }

    public function setIsbn(?string $isbn): void
    {
        $this->isbn = $isbn;
    }

    public function getIdioma(): ?string
    {
        return $this->idioma;
    }

    public function setIdioma(?string $idioma): void
    {
        $this->idioma = $idioma;
    }

    public function setAutor(string $autor): static
    {
        $this->autor = $autor;

        return $this;
    }

    public function getEditorial(): ?string
    {
        return $this->editorial;
    }

    public function setEditorial(?string $editorial): static
    {
        $this->editorial = $editorial;

        return $this;
    }

    public function getAnyoPublicacion(): ?string
    {
        return $this->anyo_publicacion;
    }

    public function setAnyoPublicacion(string $anyo_publicacion): static
    {
        $this->anyo_publicacion = $anyo_publicacion;

        return $this;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): static
    {
        $this->descripcion = $descripcion;
        return $this;
    }

    public function getImagen(): ?string
    {
        return $this->imagen;
    }

    public function setImagen(?string $imagen): self
    {
        $this->imagen = $imagen;
        return $this;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function setPrecio(float $precio): void
    {
        $this->precio = $precio;
    }

    public function getReservas(): Collection
    {
        return $this->reservas;
    }

    public function setReservas(Collection $reservas): void
    {
        $this->reservas = $reservas;
    }

    public function addReserva(Reserva $reserva): static
    {
        if (!$this->reservas->contains($reserva)) {
            $this->reservas->add($reserva);
        }
        return $this;
    }

    public function getValoraciones(): Collection
    {
        return $this->valoraciones;
    }

    public function setValoraciones(Collection $valoraciones): void
    {
        $this->valoraciones = $valoraciones;
    }

    public function addValoracion(Valoraciones $valoracion): static
    {
        if (!$this->valoraciones->contains($valoracion)) {
            $this->valoraciones->add($valoracion);
        }
        return $this;
    }

    public function getHistorial(): Collection
    {
        return $this->historial;
    }

    public function setHistorial(Collection $historial): void
    {
        $this->historial = $historial;
    }
    
    public function getFavoritos(): Collection
    {
        return $this->favoritos;
    }

    public function setFavoritos(Collection $favoritos): void
    {
        $this->favoritos = $favoritos;
    }
}
