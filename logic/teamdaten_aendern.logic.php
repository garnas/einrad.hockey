<?php

// Inititalisierung
use App\Team\Repository\TeamRepository;
use App\Neuigkeit\Service\FileService;
use App\Team\Service\TeamService;

$team_id = (Helper::$teamcenter) ? $_SESSION['logins']['team']['id'] : (int) @$_GET['team_id'];
$team = TeamRepository::get()->team($team_id);
if ($team?->isLigaTeam()) {
    $kontakte = new Kontakt($team_id);
    $emails = $kontakte->get_emails_with_details();
}

$path = (Helper::$ligacenter) ? '../ligacenter/lc_teamdaten_aendern.php?team_id=' . $team_id : '../teamcenter/tc_teamdaten_aendern.php';



// Trikotfarben verwalten
if (
    isset($_POST['color_1'])
    || isset($_POST['color_2'])
    || isset($_POST['no_color_2'])
    || isset($_POST['no_color_1'])
) {
    if (isset($_POST['color_1'])) {
        if (preg_match('/^#[a-f0-9]{6}$/i', $_POST['color_1'])) {
            $team->getDetails()->setTrikotFarbe1($_POST['color_1']);
        } else {
            Html::error("Es konnte keine Farbe fürs erste Trikot ermittelt werden.");
        }
    }
    if (isset($_POST['color_2'])) {
        if (preg_match('/^#[a-f0-9]{6}$/i', $_POST['color_2'])) {
            $team->getDetails()->setTrikotFarbe2($_POST['color_2']);
        } else {
            Html::error("Es konnte keine Farbe fürs zweite Trikot ermittelt werden.");
        }
    }
    if (isset($_POST['no_color_1'])) {
        $team->getDetails()->setTrikotFarbe1("");
    }
    if (isset($_POST['no_color_2'])) {
        $team->getDetails()->setTrikotFarbe2("");
    }
    TeamRepository::get()->speichern($team);
    Html::info("Trikotfarbe geändert.");
    Helper::reload($path);
}

// Teamdaten ändern
if (isset($_POST['teamdaten_aendern'])) {

    $error = false;
    if (empty($_POST['ligavertreter'])) {
        Html::error('Bitte gebt einen Ligavertreter an.');
        $error = true;
    }
    if (empty($_POST['dsgvo'])) {
        Html::error('Der Ligavertreter hat noch nicht den Datenschutz-Hinweisen zugestimmt.');
        $error = true;
    }

    if (!$error) {
        $team->getDetails()
            ->setPlz($_POST["plz"])
            ->setOrt($_POST["ort"])
            ->setVerein($_POST["verein"])
            ->setHomepage($_POST["homepage"])
            ->setLigavertreter($_POST["ligavertreter"])
        ;
    }

    // Emails
    foreach ($emails as $email) {
        $public = ($_POST['public' . $email['teams_kontakt_id']] ?? '') === '1';
        if ((bool) $email['public'] !== $public) { //TODO in Array Umwandeln
            $kontakte->set_public($email['teams_kontakt_id'], $public);
        }
        $info = ($_POST['info' . $email['teams_kontakt_id']] ?? '') === '1';
        if ((bool) $email['get_info_mail'] !== $info) {
            $kontakte->set_info($email['teams_kontakt_id'], $info);
        }
        if (($_POST['delete' . $email['teams_kontakt_id']] ?? '') === '1') {
            if ($kontakte->delete_email($email['teams_kontakt_id'])) {
                Html::info($email['email'] . " wurde gelöscht");
            } else {
                Html::error("Es muss mindestens eine E-Mail-Adresse hinterlegt sein");
            }
        }
    }
    TeamRepository::get()->speichern($team);
    Html::info("Teamdaten wurden gespeichert.");
    Helper::reload($path);
}

// Verarbeitung des Formulars zum Eintragen einer Email
if (isset($_POST['neue_email'])) {
    $email = $_POST['email'];
    $infomail = ($_POST['get_info_mail'] ?? '') === '1';
    $public = ($_POST['public'] ?? '') === '1';

    if (filter_var($email, \FILTER_VALIDATE_EMAIL) && !empty($email)) {
        $kontakte->set_email($email, $public, $infomail);
        Html::info("E-Mail-Adresse wurde hinzugefügt");
        Helper::reload($path);
    }

    Html::error("E-Mail-Adresse wurde nicht akzeptiert");
}

// Teamfoto hochladen
if (isset($_POST['teamfoto']) && !empty($_FILES["jpgupload"]["tmp_name"])) {
    // Bild wird hochgeladen, target_file_jpg = false, falls fehlgeschlagen.
    $target_file_jpg = FileService::uploadImage($_FILES["jpgupload"]);

    if ($target_file_jpg !== false) {
        $team->getDetails()->setTeamfoto($target_file_jpg);
        TeamRepository::get()->speichern($team);
        Html::info("Teamfoto wurde hochgeladen.");
        Helper::reload($path);
    }

    Html::error("Es ist ein Fehler beim Fotoupload aufgetreten.");
}

// Teamfoto löschen
if (isset($_POST['delete_teamfoto'])) {
    TeamRepository::get()->deleteFoto($team);
    Html::info("Teamfoto wurde gelöscht.");
    Helper::reload($path);

}
