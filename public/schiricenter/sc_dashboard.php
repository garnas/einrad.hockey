<?php
use App\Spieler\Repository\SpielerRepository;

require_once '../../init.php';
require_once '../../logic/session_sa.logic.php'; //Auth

$saisons = SpielerRepository::get()->gueltigeSchirisJeSaison();

$anzahl_schiris = array_sum(array_column($saisons, "anzahl"));
$anzahl_junior = array_sum(array_column($saisons, "junior"));

$abgelaufen = SpielerRepository::get()->abgelaufeneSchirisJeSaison();

$teams = SpielerRepository::get()->teamsMitZweiSchiris();

/////////////////////////////////////////////////////////////////////////////
////////////////////////////////////LAYOUT///////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
include '../../templates/header.tmp.php'; ?>

<h1 class="w3-text-primary">Schiri-Dashboard</h1>

<div class="w3-row-padding w3-stretch w3-center">
    <div class="w3-quarter w3-section">
        <div class="w3-card-4 w3-padding-16">
            <div class="w3-xxxlarge w3-text-primary"><?= $anzahl_schiris ?></div>
            <div class="w3-text-grey">gültige Schiris</div>
        </div>
    </div>
    <div class="w3-quarter w3-section">
        <div class="w3-card-4 w3-padding-16">
            <div class="w3-xxxlarge w3-text-primary"><?= $anzahl_junior ?></div>
            <div class="w3-text-grey">davon Junior-Schiris</div>
        </div>
    </div>
    <div class="w3-quarter w3-section">
        <div class="w3-card-4 w3-padding-16">
            <div class="w3-xxxlarge w3-text-primary"><?= count($teams) ?></div>
            <div class="w3-text-grey">Teams mit mind. 2 Schiris</div>
        </div>
    </div>
</div>

<h3 class="w3-text-primary">Gültigkeit der Schiris</h3>
<div class="w3-responsive w3-card-4">
    <table class="w3-table w3-bordered w3-striped w3-centered">
        <tr class="w3-primary">
            <th>Gültig bis inkl. Saison</th>
            <th>Schiris</th>
            <th>davon Junior</th>
        </tr>
        <?php foreach ($saisons as $saison): ?>
            <tr>
                <td><?= Html::get_saison_string($saison["schiri"]) ?></td>
                <td><?= $saison["anzahl"] ?></td>
                <td><?= $saison["junior"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<p class="w3-small w3-text-grey">Alle Spieler mit gültigem Schiristatus, auch ohne Meldung in der aktuellen Saison.</p>

<h3 class="w3-text-primary">Teams mit zwei oder mehr Schiris</h3>
<div class="w3-responsive w3-card-4">
    <table class="w3-table w3-bordered w3-striped w3-centered">
        <tr class="w3-primary">
            <th>Team</th>
            <th>Schiris</th>
            <th>davon Junior</th>
        </tr>
        <?php foreach ($teams as $team): ?>
            <tr>
                <td><?= e($team["teamname"]) ?></td>
                <td><?= $team["anzahl"] ?></td>
                <td><?= $team["junior"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<p class="w3-small w3-text-grey">Aktive Ligateams, gezählt werden Spieler im Kader der aktuellen Saison.</p>

<h3 class="w3-text-primary">Abgelaufene Schirilizenzen</h3>
<div class="w3-responsive w3-card-4">
    <table class="w3-table w3-bordered w3-striped w3-centered">
        <tr class="w3-primary">
            <th>Abgelaufen nach Saison</th>
            <th>Spieler</th>
            <th>davon Junior</th>
        </tr>
        <?php foreach ($abgelaufen as $saison): ?>
            <tr>
                <td><?= Html::get_saison_string($saison["schiri"]) ?></td>
                <td><?= $saison["anzahl"] ?></td>
                <td><?= $saison["junior"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<p class="w3-small w3-text-grey">Spieler mit abgelaufener Lizenz im Kader der aktuellen Saison eines aktiven Ligateams.</p>

<?php include '../../templates/footer.tmp.php'; ?>
