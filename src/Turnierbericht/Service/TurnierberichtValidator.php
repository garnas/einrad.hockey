<?php

namespace App\Turnierbericht\Service;

use App\Team\Repository\TeamRepository;

class TurnierberichtValidator
{
    public static function validTeam(string $teamname): bool
    {
        $team = TeamRepository::get()->findByName($teamname);
        return (bool) $team?->isLigaTeam();
    }
}
