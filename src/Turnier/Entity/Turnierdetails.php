<?php

namespace App\Turnier\Entity;

use DateTime;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: "turniere_details")]
#[ORM\Entity]
class Turnierdetails
{
    #[ORM\Id]
    #[ORM\OneToOne(targetEntity: Turnier::class, inversedBy: "details", cascade: ["all"])]
    #[ORM\JoinColumn(name: "turnier_id", referencedColumnName: "turnier_id", nullable: false)]
    private Turnier $turnier;

    public function getTurnier(): Turnier
    {
        return $this->turnier;
    }

    public function setTurnier(Turnier $turnier): self
    {
        $this->turnier = $turnier;
        return $this;
    }

    #[ORM\Column(name: "hallenname", type: "string", length: 255, nullable: true)]
    private ?string $hallenname;

    #[ORM\Column(name: "strasse", type: "string", length: 255, nullable: true)]
    private ?string $strasse;

    #[ORM\Column(name: "plz", type: "string", length: 6, nullable: true)]
    private ?string $plz;

    #[ORM\Column(name: "ort", type: "string", length: 255, nullable: true)]
    private ?string $ort;

    #[ORM\Column(name: "haltestellen", type: "string", length: 255, nullable: true)]
    private ?string $haltestellen;

    #[ORM\Column(name: "plaetze", type: "integer", nullable: true)]
    private ?int $plaetze;

    #[ORM\Column(name: "min_teams", type: "integer", nullable: true)]
    private ?int $minTeams;

    #[ORM\Column(name: "format", type: "string", length: 255, nullable: true)]
    private ?string $format;

    #[ORM\Column(name: "startzeit", type: "time", nullable: true)]
    private ?DateTime $startzeit;

    #[ORM\Column(name: "besprechung", type: "boolean", nullable: false, options: ["default" => false])]
    private bool $besprechung = false;

    #[ORM\Column(name: "hinweis", type: "string", length: 1700, nullable: true)]
    private ?string $hinweis;

    #[ORM\Column(name: "organisator", type: "string", length: 255, nullable: true)]
    private ?string $organisator;

    #[ORM\Column(name: "handy", type: "string", length: 255, nullable: true)]
    private ?string $handy;

    #[ORM\Column(name: "startgebuehr", type: "string", length: 255, nullable: true)]
    private ?string $startgebuehr;

    public function getHallenname(): ?string
    {
        return $this->hallenname;
    }

    public function setHallenname(?string $hallenname): self
    {
        $this->turnier->getLogService()->autoLog("Hallenname", $this->hallenname ?? null, $hallenname);
        $this->hallenname = $hallenname;
        return $this;
    }

    public function getStrasse(): ?string
    {
        return $this->strasse;
    }

    public function setStrasse(?string $strasse): self
    {
        $this->turnier->getLogService()->autoLog("Straße", $this->strasse ?? null, $strasse);
        $this->strasse = $strasse;
        return $this;
    }

    public function getPlz(): ?string
    {
        return $this->plz;
    }

    public function setPlz(?string $plz): self
    {
        $this->turnier->getLogService()->autoLog("Plz", $this->plz ?? null, $plz);
        $this->plz = $plz;
        return $this;
    }

    public function getOrt(): ?string
    {
        return $this->ort;
    }

    public function setOrt(?string $ort): self
    {
        $this->turnier->getLogService()->autoLog("Ort", $this->ort ?? null, $ort);
        $this->ort = $ort;
        return $this;
    }

    public function getHaltestellen(): ?string
    {
        return $this->haltestellen;
    }

    public function setHaltestellen(?string $haltestellen): self
    {
        $this->turnier->getLogService()->autoLog("Haltestelle", $this->haltestellen ?? null, $haltestellen);
        $this->haltestellen = $haltestellen;
        return $this;
    }

    public function getPlaetze(): ?int
    {
        return $this->plaetze;
    }

    public function setPlaetze(?int $plaetze): self
    {
        $this->turnier->getLogService()->autoLog("Plätze", $this->plaetze ?? null, $plaetze);
        $this->plaetze = $plaetze;
        return $this;
    }

    public function getFormat(): ?string
    {
        return $this->format;
    }

    public function setFormat(?string $format): self
    {
        $this->format = $format;
        return $this;
    }

    public function getStartzeit(): ?DateTime
    {
        return $this->startzeit;
    }

    public function setStartzeit(DateTime $startzeit): self
    {
        $startzeitText = (isset($this->startzeit)) ? $this->startzeit->format("h:i") : null;
        $this->turnier->getLogService()->autoLog("Startzeit", $startzeitText, $startzeit->format("h:i"));
        $this->startzeit = $startzeit;
        return $this;
    }

    public function hasBesprechung(): bool
    {
        return $this->besprechung;
    }

    public function setBesprechung(bool $besprechung): self
    {
        $this->turnier->getLogService()->autoLog("Besprechung", $this->besprechung, $besprechung);
        $this->besprechung = $besprechung;
        return $this;
    }

    public function getHinweis(): ?string
    {
        return $this->hinweis;
    }

    public function setHinweis(?string $hinweis): self
    {
        $hinweisText = isset($this->hinweis) ? "\r\n" . $this->hinweis : null;
        $this->turnier->getLogService()->autoLog("Hinweis", $hinweisText, "\r\n" . $hinweis);
        $this->hinweis = $hinweis;
        return $this;
    }

    public function getOrganisator(): ?string
    {
        return $this->organisator;
    }

    public function setOrganisator(?string $organisator): self
    {
        $this->turnier->getLogService()->autoLog("Organisator", $this->organisator ?? null, $organisator);
        $this->organisator = $organisator;
        return $this;
    }

    public function getHandy(): ?string
    {
        return $this->handy;
    }

    public function setHandy(?string $handy): self
    {
        $this->turnier->getLogService()->autoLog("Handy", $this->handy ?? null, $handy);
        $this->handy = $handy;
        return $this;
    }

    public function getBesprechungUhrzeit(): string
    {
        $startzeit = DateTimeImmutable::createFromMutable($this->getStartzeit());
        return $startzeit->modify("- 15 minutes")->format("H:i");
    }

    public function getStartgebuehr(): ?string
    {
        return $this->startgebuehr;
    }

    public function setStartgebuehr(?string $startgebuehr): self
    {
        $this->turnier->getLogService()->autoLog("Startgebühr", $this->startgebuehr ?? null, $startgebuehr);
        $this->startgebuehr = $startgebuehr;
        return $this;
    }

    public function setMinTeams(?int $minTeams): self
    {
        $this->turnier->getLogService()->autoLog("Minmale Anzahl an Teams", $this->minTeams ?? null, $minTeams);
        $this->minTeams = $minTeams;
        return $this;
    }

    public function getMinTeams(): ?int
    {
        return $this->minTeams;
    }

}
