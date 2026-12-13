
<?php

use App\Ligaleitung\Service\LigaleitungService;

require_once '../../init.php';
require_once '../../logic/session_sa.logic.php'; //Auth

// Der Ligaausschuss ändert sein Passwort im Ligacenter
if (!LigaleitungService::isLoggedIn("schiriausschuss")) {
    Helper::reload('/ligacenter/lc_start.php');
}
unset($_SESSION['logins']['sa']);

Html::info("Logout erfolgreich");
Helper::reload('/liga/neues.php');
