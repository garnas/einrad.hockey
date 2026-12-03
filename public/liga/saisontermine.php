<?php
/////////////////////////////////////////////////////////////////////////////
////////////////////////////////////LOGIK////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
use App\Shared\GermanDateFormatter;

require_once '../../init.php';

$saison_start = GermanDateFormatter::formatString(Config::SAISON_ANFANG, "d. MMMM Y");
$saison_ende = GermanDateFormatter::formatString(Config::SAISON_ENDE, "d. MMMM Y");

/////////////////////////////////////////////////////////////////////////////
////////////////////////////////////LAYOUT///////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
Html::$titel = "Saisontermine | Deutschen Einradhockeyliga";
Html::$content = "Die wichtigsten Termine der Deutschen Einradhockeyliga.";
include Env::BASE_PATH . '/templates/header.tmp.php'; ?>

<h1 class="w3-text-primary">Termine</h1>
<p class="w3-border-top w3-border-grey w3-text-grey">Saison <?=Html::get_saison_string()?></p>

<h1 class="w3-text-primary w3-margin-top" id='saisontermine'>Saisontermine</h1>
<div class="w3-responsive w3-section">
    <table class="w3-table w3-bordered">
        <tr>
            <td class="w3-primary" colspan="2"><b>Saison 2026/2027</b></td>
        </tr>
        <tr>
            <td class="w3-primary-3">Reguläre Spielzeit</td>
            <td><?=$saison_start . ' - ' . $saison_ende?></td>
        </tr>
        <tr>
            <td class="w3-primary-3">B-Finalwochenende</td>
            <td>12. + 13. Juni 2027</td>
        </tr>
        <tr>
            <td class="w3-primary-3">Deutsche Meisterschaft</td>
            <td>19. + 20. Juni 2027</td>
        </tr>
    </table>
</div>

<div class="w3-responsive w3-section">
    <table class="w3-table w3-bordered">
        <tr>
            <td class="w3-primary" colspan="2"><b>Saison 2027/2028</b></td>
        </tr>
        <tr>
            <td class="w3-primary-3">Reguläre Spielzeit</td>
            <td>14. August 2027 - 14. Mai 2028</td>
        </tr>
        <tr>
            <td class="w3-primary-3">B-Finalwochenende</td>
            <td>10. + 11. Juni 2028</td>
        </tr>
        <tr>
            <td class="w3-primary-3">Deutsche Meisterschaft</td>
            <td>17. + 18. Juni 2028</td>
        </tr>
    </table>
</div>

<h1 class="w3-text-primary w3-margin-top" id='lawahlen'>Ligaausschusswahlen</h1>
<div class="w3-responsive w3-section">
    <table class="w3-table w3-bordered">
        <tr>
            <td class="w3-primary" colspan="2"><b>Saison 2027/2028</b></td>
        </tr>
        <tr>
            <td class="w3-primary-3">Bewerbungsfrist</td>
            <td>Termine folgen</td>
        </tr>
        <tr>
            <td class="w3-primary-3">Ligaausschusswahlen</td>
            <td>Termine folgen</td>
        </tr>
    </table>
</div>

<h1 class="w3-text-primary w3-margin-top" id='kader'>Kadertermine</h1>
Die Termine der beiden Nationalkader sind hier einsehbar: <span><?= Html::link("kader.php", " Termine des A- und B-Kaders", false, "") ?></span>
<?php

include Env::BASE_PATH . '/templates/footer.tmp.php';
