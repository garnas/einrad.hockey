<?php

namespace App\Turnierbericht\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Turnier\Entity\Turnier;

#[ORM\Entity]
#[ORM\Table(
    name: "turniere_berichte",
    indexes: [
        new ORM\Index(name: "turnier_id", columns: ["turnier_id"]),
    ],
)]
class Turnierbericht
{
    #[ORM\Id]
    #[ORM\GeneratedValue('AUTO')]
    #[ORM\Column(name: "bericht_id", type: "integer")]
    private int $berichtId;

    #[ORM\OneToOne(targetEntity: Turnier::class, inversedBy: 'bericht')]
    #[ORM\JoinColumn(name: "turnier_id", referencedColumnName: "turnier_id")]
    private Turnier $turnier;

    #[ORM\Column(name: "bericht", type: "string", length: 1900, nullable: false)]
    private string $bericht = '';

    #[ORM\Column(name: "kader_ueberprueft", type: "boolean", nullable: false, options: ["default" => false])]
    private bool $kaderUeberprueft = false;

    public function __construct(Turnier $turnier)
    {
        $this->turnier = $turnier;
    }

    public function getId(): int
    {
        return $this->berichtId;
    }

    public function getBericht(): string
    {
        return $this->bericht;
    }

    public function setBericht(string $bericht): self
    {
        $this->bericht = $bericht;

        return $this;
    }

    public function isKaderUeberprueft(): bool
    {
        return $this->kaderUeberprueft;
    }

    public function setKaderUeberprueft(bool $kaderUeberprueft): self
    {
        $this->kaderUeberprueft = $kaderUeberprueft;

        return $this;
    }

    public function getTurnier(): Turnier
    {
        return $this->turnier;
    }

    public function setTurnier(Turnier $turnier): void
    {
        $this->turnier = $turnier;
    }


}
