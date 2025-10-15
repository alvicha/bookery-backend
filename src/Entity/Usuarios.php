<?php

namespace App\Entity;

use App\Repository\UsuariosRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UsuariosRepository::class)]
class Usuarios
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nombre = null;

    #[ORM\Column(length: 255)]
    private ?string $apellidos = null;

    #[ORM\Column(type: 'string', length: 255, unique: true)]
    private string $email;

    #[ORM\Column(type: 'date')]
    private \DateTime $fechaNacimiento;

    #[ORM\Column(length: 9)]
    private ?string $telefono = null;

    #[ORM\Column(type: 'string', length: 255)]
    private string $password;

    #[ORM\Column(length: 20)]
    private ?string $rol = null;

    #[ORM\OneToMany(targetEntity: Reserva::class, mappedBy: 'usuario', cascade: ['persist', 'remove'])]
    private Collection $reservas;

    #[ORM\OneToMany(targetEntity: Valoraciones::class, mappedBy: 'usuario', cascade: ['persist', 'remove'])]
    private Collection $valoraciones;

    #[ORM\OneToMany(targetEntity: Historial::class, mappedBy: 'usuario')]
    private Collection $historial;

    #[ORM\OneToMany(targetEntity: Favoritos::class, mappedBy: 'usuario', cascade: ['persist', 'remove'])]
    private Collection $favoritos;

    public function getReservas(): Collection
    {
        return $this->reservas;
    }

    public function setReservas(Collection $reservas): void
    {
        $this->reservas = $reservas;
    }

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

    public function getApellidos(): ?string
    {
        return $this->apellidos;
    }

    public function setApellidos(string $apellidos): static
    {
        $this->apellidos = $apellidos;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getTelefono(): ?string
    {
        return $this->telefono;
    }

    public function setTelefono(string $telefono): static
    {
        $this->telefono = $telefono;

        return $this;
    }

    public function getRol(): ?string
    {
        return $this->rol;
    }

    public function setRol(string $rol): static
    {
        $this->rol = $rol;
        return $this;
    }

    public function getFechaNacimiento(): \DateTime
    {
        return $this->fechaNacimiento;
    }

    public function setFechaNacimiento(\DateTime $fechaNacimiento): static
    {
        $this->fechaNacimiento = $fechaNacimiento;
        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function checkPassword($password)
    {
        return password_verify($password, $this->password);
    }

    public function getValoraciones(): Collection
    {
        return $this->valoraciones;
    }

    public function setValoraciones(Collection $valoraciones): void
    {
        $this->valoraciones = $valoraciones;
    }

    public function getHistorial(): Collection
    {
        return $this->historial;
    }

    public function setHistorial(Collection $historial): void
    {
        $this->historial = $historial;
    }

    public function addBookHistorial(Historial $historial): static
    {
        if (!$this->historial->contains($historial)) {
            $this->historial->add($historial);
            $historial->setUsuario($this);
        }
        return $this;
    }

    public function getFavoritos(): Collection
    {
        return $this->favoritos;
    }

    public function setFavoritos(Collection $favoritos): void
    {
        $this->favoritos = $favoritos;
    }

    public function addBookFavorito(Favoritos $favorito): static
    {
        if (!$this->favoritos->contains($favorito)) {
            $this->favoritos->add($favorito);
            $favorito->setUsuario($this);
        }
        return $this;
    }
}
