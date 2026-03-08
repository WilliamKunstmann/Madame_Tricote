<?php

namespace App\Entity;

use App\Repository\CoachingRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CoachingRepository::class)]
#[ORM\Table(name: 'coaching')]
class Coaching
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'Id_coaching')]
    private ?int $idCoaching = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateCoaching = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTimeInterface $heureDebut = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTimeInterface $heureFin = null;

    #[ORM\ManyToOne(targetEntity: Client::class, inversedBy: 'coachings')]
    #[ORM\JoinColumn(name: 'id_client', referencedColumnName: 'id_client', nullable: false, onDelete: 'CASCADE')]
    private ?Client $idClient = null;

    public function getIdCoaching(): ?int
    {
        return $this->idCoaching;
    }

    public function setIdCoaching(int $idCoaching): static
    {
        $this->idCoaching = $idCoaching;
        return $this;
    }

    public function getDateCoaching(): ?\DateTimeInterface
    {
        return $this->dateCoaching;
    }

    public function setDateCoaching(\DateTimeInterface $dateCoaching): static
    {
        $this->dateCoaching = $dateCoaching;
        return $this;
    }

    public function getHeureDebut(): ?\DateTimeInterface
    {
        return $this->heureDebut;
    }

    public function setHeureDebut(\DateTimeInterface $heureDebut): static
    {
        $this->heureDebut = $heureDebut;
        return $this;
    }

    public function getHeureFin(): ?\DateTimeInterface
    {
        return $this->heureFin;
    }

    public function setHeureFin(\DateTimeInterface $heureFin): static
    {
        $this->heureFin = $heureFin;
        return $this;
    }

    public function getIdClient(): ?Client
    {
        return $this->idClient;
    }

    public function setIdClient(?Client $idClient): static
    {
        $this->idClient = $idClient;
        return $this;
    }
}
