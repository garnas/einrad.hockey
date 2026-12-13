<?php
/////////////////////////////////////////////////////////////////////////////
////////////////////////////////////LOGIK////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
use App\Spieler\Repository\SpielerRepository;
use App\Team\Repository\TeamRepository;
use App\Team\Service\FreilosService;
use App\Team\Service\TeamSnippets;

require_once '../../init.php';
require_once '../../logic/session_sa.logic.php'; //Auth

require_once '../../logic/la_spieler_waehlen.logic.php';

// Formularauswertung Schiristatus ändern
if (isset($spieler, $_POST['schiri_eintragen'])) {
    $schiri = ($_POST['schiri'] ?? '') === '' ? null : (int) $_POST['schiri'];
    $junior = isset($_POST['junior']) ? "Ja" : null;

    $spieler
        ->setSchiri($schiri)
        ->setJunior($junior);
    SpielerRepository::get()->speichern($spieler);
    Html::info("Schiristatus wurde gespeichert.");

    $team = $spieler->getTeam();
    if ($team !== null && FreilosService::handleSchiriFreilos($team)) {
        TeamRepository::get()->speichern($team);
        Html::info($spieler->getTeam()->getName() . " haben ein Schirifreilos erhalten.");
    }
}

// Auswählbare Schiri-Saisons
if (isset($spieler)) {
    $saisons = [Config::SAISON + 2, Config::SAISON + 1, Config::SAISON];
    // Eine abgelaufene Lizenz muss auswählbar bleiben, damit sie beim Speichern nicht überschrieben wird
    if ($spieler->getSchiri() !== null && !in_array($spieler->getSchiri(), $saisons, true)) {
        $saisons[] = $spieler->getSchiri();
    }
}

/////////////////////////////////////////////////////////////////////////////
////////////////////////////////////LAYOUT///////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
include '../../templates/header.tmp.php'; ?>

<h1 class="w3-text-primary">Schiri eintragen</h1>

<?php include '../../templates/la_spieler_waehlen.tmp.php'; ?>

<?php if (isset($spieler)): ?>
    <div class="w3-card-4 w3-panel">
        <h3 class="w3-text-primary"><?= e($spieler->getName()) ?></h3>
        <table class="w3-table w3-striped w3-section">
            <tr>
                <td>ID</td>
                <td><?= $spieler->getSpielerId() ?></td>
            </tr>
            <tr>
                <td>Team</td>
                <td><?= e($spieler->getTeam()?->getName() ?? 'kein Team') ?></td>
            </tr>
            <tr>
                <td>Schiri</td>
                <td><?= TeamSnippets::schiritag($spieler) ?: 'kein Schiri' ?></td>
            </tr>
            <tr>
                <td>Junior-Schiedsrichter</td>
                <td><?= $spieler->isJunior() ? 'Ja' : 'Nein' ?></td>
            </tr>
        </table>
    </div>

    <form class="w3-card-4 w3-panel" method="post">
        <h3 class="w3-text-primary">Schiristatus ändern</h3>
        <p>
            <label class="w3-text-primary" for="schiri">Schiri</label>
            <select class="w3-input w3-border w3-border-primary" id="schiri" name="schiri">
                <?php foreach ($saisons as $saison): ?>
                    <option <?= ($spieler->getSchiri() === $saison) ? 'selected' : '' ?> value="<?= $saison ?>">
                        bis inkl. Saison <?= Html::get_saison_string($saison) ?>
                    </option>
                <?php endforeach; ?>
                <option <?= ($spieler->getSchiri() === null) ? 'selected' : '' ?> value="">kein Schiri</option>
            </select>
        </p>
        <p>
            <input class="w3-check"
                   type="checkbox"
                   id="junior"
                   name="junior"
                   value="Ja"
                <?= $spieler->isJunior() ? 'checked' : '' ?>
            >
            <label class="w3-text-primary" for="junior" style="cursor: pointer;">
                <i>Junior-Schiedsrichter</i>
            </label>
        </p>
        <p>
            <input class="w3-button w3-tertiary w3-block" type="submit" name="schiri_eintragen" value="Speichern">
        </p>
    </form>
<?php endif;

include '../../templates/footer.tmp.php';
