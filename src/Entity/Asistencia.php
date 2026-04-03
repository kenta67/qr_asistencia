<?php

namespace App\Entity;

use App\Repository\AsistenciaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AsistenciaRepository::class)]
class Asistencia
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $fecha = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTimeInterface $hora_entrada = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $hora_salida = null;

    #[ORM\ManyToOne(inversedBy: 'asistencias')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cliente $cliente = null;

    public function __construct()
    {
        $this->fecha = new \DateTime();
    }

    // Getters y Setters
    public function getId(): ?int { return $this->id; }
    public function getFecha(): ?\DateTimeInterface { return $this->fecha; }
    public function setFecha(\DateTimeInterface $fecha): static { $this->fecha = $fecha; return $this; }
    public function getHoraEntrada(): ?\DateTimeInterface { return $this->hora_entrada; }
    public function setHoraEntrada(\DateTimeInterface $hora_entrada): static { $this->hora_entrada = $hora_entrada; return $this; }
    public function getHoraSalida(): ?\DateTimeInterface { return $this->hora_salida; }
    public function setHoraSalida(?\DateTimeInterface $hora_salida): static { $this->hora_salida = $hora_salida; return $this; }
    public function getCliente(): ?Cliente { return $this->cliente; }
    public function setCliente(?Cliente $cliente): static { $this->cliente = $cliente; return $this; }
}