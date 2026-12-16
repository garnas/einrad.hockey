<?php

namespace App\Team\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: "teams_kontakt", indexes: [new ORM\Index(name: "team_id", columns: ["team_id"])])]
class Kontakt
{
    #[ORM\GeneratedValue(strategy: "IDENTITY")]
    #[ORM\Id]
    #[ORM\Column(name: "teams_kontakt_id", type: "integer", nullable: false)]
    private int $id;

    #[ORM\Column(name: "email", type: "string", length: 255, nullable: false)]
    private string $email;

    #[ORM\Column(name: "public", type: "boolean", nullable: false, options: ["default" => true])]
    private bool $public = true;

    #[ORM\Column(name: "get_info_mail", type: "boolean", nullable: false, options: ["default" => true])]
    private bool $getInfoMail = true;

    #[ORM\ManyToOne(targetEntity: Team::class, inversedBy: "emails")]
    #[ORM\JoinColumn(name: "team_id", referencedColumnName: "team_id")]
    private Team $team;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function isPublic(): bool
    {
        return $this->public;
    }

    public function setPublic(bool $public): self
    {
        $this->public = $public;

        return $this;
    }

    public function isGetInfoMail(): bool
    {
        return $this->getInfoMail;
    }

    public function setGetInfoMail(bool $getInfoMail): self
    {
        $this->getInfoMail = $getInfoMail;

        return $this;
    }

    public function getTeam(): Team
    {
        return $this->team;
    }

    public function setTeam(Team $team): self
    {
        $this->team = $team;

        return $this;
    }


}
