<?php

/**
 * Legt (bzw. erneuert) die Spieler für sc_schiri_eintragen.php an (siehe global-setup.ts).
 */

use App\Spieler\Entity\Spieler;
use App\Spieler\Repository\SpielerRepository;
use App\Team\Entity\Team;
use App\Team\Entity\Teamdetails;
use App\Team\Repository\TeamRepository;

require_once __DIR__ . '/../../../init.php';

$teamName = $argv[1] ?? throw new InvalidArgumentException('Teamname fehlt.');

// Teamlose Spieler werden nicht über das Team gelöscht
foreach (SpielerRepository::get()->getSpielerAndTeam() as $spieler) {
    if ($spieler->getVorname() === 'Playwright-Schiri') {
        SpielerRepository::get()->delete($spieler);
    }
}
$existingTeam = TeamRepository::get()->findByName($teamName);
if ($existingTeam) {
    TeamRepository::get()->delete($existingTeam);
}

$team = (new Team())
    ->setName($teamName)
    ->setLigateam(true)
    ->setAktiv(true)
    ->setPasswort('nicht-eingeloggt')
    ->setPasswortGeaendert(true);
$team->setDetails((new Teamdetails())->setTeam($team)->setLigavertreter('Playwright Bot'));
TeamRepository::get()->speichern($team);

// Nachname => [Team, Schiri-Saison]
$spielerDaten = [
    'Status' => [null, null],
    'Abgelaufen' => [null, Config::SAISON - 2],
    'Eins' => [$team, null],
    'Zwei' => [$team, null],
];
foreach ($spielerDaten as $nachname => [$spielerTeam, $schiri]) {
    SpielerRepository::get()->speichern((new Spieler())
        ->setVorname('Playwright-Schiri')
        ->setNachname($nachname)
        ->setJahrgang(2000)
        ->setGeschlecht('d')
        ->setTeam($spielerTeam)
        ->setSchiri($schiri)
        ->setJunior(false)
        ->setTimestamp(new DateTime())
        ->setLetzteSaison(Config::SAISON));
}
