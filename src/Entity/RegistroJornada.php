<?php

namespace App\Entity;

use App\Repository\RegistroJornadaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RegistroJornadaRepository::class)]
class RegistroJornada
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $entrada = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $salida = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notas = null;


    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $empleado = null;

    #[ORM\ManyToOne(targetEntity: CentroTrabajo::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?CentroTrabajo $centro = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEntrada(): ?\DateTimeImmutable
    {
        return $this->entrada;
    }

    public function setEntrada(\DateTimeImmutable $entrada): static
    {
        $this->entrada = $entrada;

        return $this;
    }

    public function getSalida(): ?\DateTimeImmutable
    {
        return $this->salida;
    }

    public function setSalida(?\DateTimeImmutable $salida): static
    {
        $this->salida = $salida;

        return $this;
    }

    public function getNotas(): ?string
    {
        return $this->notas;
    }

    public function setNotas(?string $notas): static
    {
        $this->notas = $notas;

        return $this;
    }

    public function getEmpleado(): ?User
    {
        return $this->empleado;
    }

    public function setEmpleado(?User $empleado): static
    {
        $this->empleado = $empleado;

        return $this;
    }

    public function getCentro(): ?CentroTrabajo
    {
        return $this->centro;
    }
    
    public function setCentro(?CentroTrabajo $centro): static
    {
        $this->centro = $centro;

        return $this;
    }
}
