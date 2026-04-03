<?php

namespace App\Entity;

use App\Repository\ClienteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ClienteRepository::class)]
#[UniqueEntity('cedula')]
#[UniqueEntity('qr_codigo')]
class Cliente
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    private ?string $nombre = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    private ?string $apellido = null;

    #[ORM\Column(length: 20, unique: true)]
    #[Assert\NotBlank]
    private ?string $cedula = null;

    #[ORM\Column(length: 150, nullable: true)]
    #[Assert\Email]
    private ?string $correo = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $telefono = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $fecha_registro = null;

    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $estado = 1;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $qr_codigo = null;

    #[ORM\OneToMany(mappedBy: 'cliente', targetEntity: Asistencia::class, cascade: ['persist', 'remove'])]
    private Collection $asistencias;

    public function __construct()
    {
        $this->asistencias = new ArrayCollection();
        $this->fecha_registro = new \DateTime();
    }

    // Getters y Setters
    public function getId(): ?int { return $this->id; }
    public function getNombre(): ?string { return $this->nombre; }
    public function setNombre(string $nombre): static { $this->nombre = $nombre; return $this; }
    public function getApellido(): ?string { return $this->apellido; }
    public function setApellido(string $apellido): static { $this->apellido = $apellido; return $this; }
    public function getCedula(): ?string { return $this->cedula; }
    public function setCedula(string $cedula): static { $this->cedula = $cedula; return $this; }
    public function getCorreo(): ?string { return $this->correo; }
    public function setCorreo(?string $correo): static { $this->correo = $correo; return $this; }
    public function getTelefono(): ?string { return $this->telefono; }
    public function setTelefono(?string $telefono): static { $this->telefono = $telefono; return $this; }
    public function getFechaRegistro(): ?\DateTimeInterface { return $this->fecha_registro; }
    public function setFechaRegistro(\DateTimeInterface $fecha_registro): static { $this->fecha_registro = $fecha_registro; return $this; }
    public function getEstado(): ?int { return $this->estado; }
    public function setEstado(int $estado): static { $this->estado = $estado; return $this; }
    public function getQrCodigo(): ?string { return $this->qr_codigo; }
    public function setQrCodigo(string $qr_codigo): static { $this->qr_codigo = $qr_codigo; return $this; }
    public function getAsistencias(): Collection { return $this->asistencias; }
}