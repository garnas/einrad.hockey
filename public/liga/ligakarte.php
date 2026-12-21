<?php
/////////////////////////////////////////////////////////////////////////////
////////////////////////////////////LOGIK////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
use App\Team\Repository\TeamRepository;

require_once '../../init.php';

$koordinaten = LigaKarte::get_all_team_koordinaten();

//Doppelte PLZ Einträge werden zusammengefasst
$koordinaten_hilf = $koordinaten;
$array = $array_hilf = [];
foreach ($koordinaten as $keya => $teama) {
    $latlnga = [$teama['LAT'], $teama['Lon']];
    $doppelt = false;
    unset($koordinaten_hilf[$keya]);

    foreach ($koordinaten_hilf as $keyb => $teamb) {
        $latlngb = [$teamb['LAT'], $teamb['Lon']];
        if ($latlnga == $latlngb) {
            $array_hilf[] = $teamb;
            $teama['teamname'] .= "</h5><h5 class=\"w3-text-primary\">" . $teamb['teamname'];
            unset($koordinaten_hilf[$keyb]);
            $doppelt = true;
        }
    }
    if (!in_array($teama, $array_hilf)) {
        $array[] = $teama;
    }
}

//Teamgesuche Formularauswertung
if (isset($_POST['eintragen'])) {
    $error = false;
    if (empty($_POST['name']) || empty($_POST['kontakt']) || empty($_POST['plz']) || empty($_POST['ort'])) {
        Html::error("Bitte Formular vollständig ausfüllen");
        $error = true;
    }
    if (LigaKarte::check_gesuch_for_plz_exists($_POST['plz'])) {
        Html::error("Es existiert bereits ein Teamgesuch für diese PLZ, bitte wähle eine andere PLZ in der Nähe.");
        $error = true;
    }
    $lonlat = LigaKarte::plz_to_lonlat($_POST['plz']);
    if (empty($lonlat)) {
        Html::error("Deine eingegebene Postleitzahl wurde nicht gefunden.");
        $error = true;
    }

    if (!$error) {
        LigaKarte::gesuch_eintragen_db($_POST['plz'], $_POST['ort'], $lonlat['LAT'], $lonlat['Lon'], $_POST['name'], $_POST['kontakt']);
        Html::info("Dein Gesuch wurde eingetragen");
        header("Location: ligakarte.php");
        die();
    }
}
$gesuche = LigaKarte::get_all_gesuche();

// Gibt einen Text als JavaScript-String inkl. Anführungszeichen aus. HTML-Escaping allein reicht im Skript nicht aus,
// da z. B. \x3c in einem JavaScript-String wieder zu < wird. Der Text muss trotzdem schon für HTML escaped sein.
$js = static fn(mixed $text): string => json_encode(
    (string) $text,
    \JSON_HEX_TAG | \JSON_HEX_AMP | \JSON_HEX_APOS | \JSON_HEX_QUOT | \JSON_THROW_ON_ERROR,
);

/////////////////////////////////////////////////////////////////////////////
////////////////////////////////////LAYOUT///////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
Html::$titel = 'Ligakarte | Deutsche Einradhockeyliga';
Html::$content = "Deutschlandkarte der Deutschen Einradhockeyliga, in der alle Teams mit ihren Einradfahrern eingetragen sind.";
include '../../templates/header.tmp.php';
?>

<h1 class='w3-border-bottom w3-text-primary'>Karte der Ligateams<span class="w3-right w3-hide-small"><?=Html::get_saison_string()?></span></h1>
<p>Es spielen zurzeit <?=count(TeamRepository::get()->activeLigaTeams())?> Teams in der Deutschen Einradhockeyliga. <?=Html::link("teams.php", "Hier")?>findest du eine Liste aller Teams mit ihrer hinterlegten E-Mail-Adresse.</p>
  
<p><i>If your team resides outside of Germany, please contact <?=Html::mailto(Env::TECHNIKMAIL)?> to be included in the map.</i></p>

<div class='w3-card-4' style='height: 70vh; width: 100%; max-height: 800px; margin: auto; position: relative;' id="map_container">
  <div id="map" style="width: 100%; height: 100%;"></div>
  <div id="map_consent" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; text-align: center; background-color: #eee;">
    <div style="max-width: 500px; padding: 1em;">
      <p>Zur Anzeige der Karte wird eine Verbindung zu Google Maps hergestellt und deine IP-Adresse an Google übertragen. Mehr Informationen findest du in unserer <?=Html::link("datenschutz.php", "Datenschutzerklärung")?>.</p>
      <button onclick="ladeGoogleMaps()" class="w3-button w3-tertiary">Karte laden und Google Maps zustimmen</button>
    </div>
  </div>
</div>

<h2 class='w3-border-bottom w3-text-primary'>Mitspieler suchen</h2>
<p>Du kannst einen Eintrag in die Ligakarte erstellen, um Einradhockeyspieler in deiner Umgebung zu finden. Der Eintrag wird ein Jahr lang angezeigt.</p>
<button onclick="document.getElementById('gesuch_formular').style.display='block'" class="w3-button w3-tertiary">Mitspielergesuch eintragen</button>
<div id="gesuch_formular" class="w3-modal">
  <form method="post" class="w3-card-4 w3-panel w3-round w3-container w3-modal-content" autocomplete="off" style="max-width: 400px"
  onsubmit="return confirm('Alle Daten die du hier eingeben hast werden gespeichert und ein Jahr lang hier veröffentlicht. Wende dich an <?=Env::LAMAIL?> um deinen Eintrag zu löschen.');">
    <span onclick="document.getElementById('gesuch_formular').style.display='none'" class="w3-button w3-large w3-text-secondary w3-display-topright">&times;</span>
    <h3 class="w3-text-primary">Mitspielergesuch eintragen</h3>
    <p><i>Hinweis: Alle hier eingebenen Daten werden ein Jahr lang veröffentlicht. Schreibe <?=Html::mailto(Env::LAMAIL)?> an, um deinen Eintrag zu löschen.</i></p>
    <p>
      <label for="kontakt" class="w3-text-primary">Name</label>
      <input required type="text" class="w3-input w3-border-primary" name="name" id="name" value="<?= e($_POST['name'] ?? '') ?>">
    </p>
    <p>
      <label for="kontakt" class="w3-text-primary">PLZ</label>
      <input required type="number" class="w3-input  w3-border-primary" name="plz" id="plz" value="<?= e($_POST['plz'] ?? '') ?>">
    </p>
    <p>
      <label for="kontakt" class="w3-text-primary">Ort</label>
      <input required type="text" class="w3-input  w3-border-primary" name="ort" id="ort" value="<?= e($_POST['ort'] ?? '') ?>">
    </p>
    <p>
      <label for="kontakt" class="w3-text-primary">Kontakt (E-Mail, Handy o. ä.)</label>
      <input required type="text" class="w3-input  w3-border-primary" name="kontakt" id="kontakt" value="<?= e($_POST['kontakt'] ?? '') ?>">
    </p>
    <p>
      <input type="submit" class="w3-button w3-block w3-tertiary" value="Eintragen" name="eintragen">
    </p>
  </form>
</div>

<script>
function ladeGoogleMaps() {
  localStorage.setItem('google_maps_consent', 'true');
  document.getElementById('map_consent').style.display = 'none';
  var script = document.createElement('script');
  script.src = 'https://maps.googleapis.com/maps/api/js?key=AIzaSyAwgrtZFHGafGYgopQSVoxGrBOBxVdcaUE&callback=initMap';
  script.async = true;
  script.defer = true;
  document.body.appendChild(script);
}

if (localStorage.getItem('google_maps_consent') === 'true') {
  ladeGoogleMaps();
}

function initMap() {
  var mitte = {lat: 51.23, lng: 10.47};
  var map = new google.maps.Map(document.getElementById('map'), {
    zoom: 5.5,
    center: mitte
  });

  //Ligateams eintragen
  <?php foreach ($array as $team) {?>

    var contentString<?=$team['team_id']?> = 
    '<div id="content">'+
        '<div id="siteNotice">'+
        '</div>'+
        '<h5 class="w3-text-primary">'+<?=$js($team['teamname'])?>+'</h5>'+
        '<div class="w3-bottombar"></div>'+
            '<p>'+<?=$js($team['plz'] . " " . $team['ort'])?>+'</p>'+
            '<a href="teams.php#<?=$team['team_id']?>" class="no w3-text-primary w3-hover-text-secondary" style="white-space: nowrap;" >Zur Kontaktliste </a>'+
        '</div>';

    var infowindow<?=$team['team_id']?> = new google.maps.InfoWindow({
    content: contentString<?=$team['team_id']?>
    });

    var marker<?=$team['team_id']?> = new google.maps.Marker({
    position: {<?='lat: ' . $team['LAT'] . ', lng: ' . $team['Lon'] ?>},
    map: map,
    title: <?=$js($team['verein'] ?: $team['ort'])?>
    });

    marker<?=$team['team_id']?>.addListener('click', function() {
    infowindow<?=$team['team_id']?>.open(map, marker<?=$team['team_id']?>);
    });

  <?php } //endforeach?>

  //Gesuche Eintragen
  <?php foreach ($gesuche as $gesuch) {?>

    var scontentString<?=$gesuch['gesuch_id']?> = 
    '<div id="content">'+
        '<div id="siteNotice">'+
        '</div>'+
        '<h5 class="w3-bottombar w3-border-tertiary">Mitspieler gesucht!</h5>'+
            '<p>Name: '+<?=$js($gesuch['r_name'])?>+'</p>'+
            '<p>Kontakt: '+<?=$js($gesuch['kontakt'])?>+'</p>'+
            '<p>Ort: '+<?=$js($gesuch['plz'] . ' ' . $gesuch['ort'])?>+'</p>'+
        '</div>';

    var sinfowindow<?=$gesuch['gesuch_id']?> = new google.maps.InfoWindow({
    content: scontentString<?=$gesuch['gesuch_id']?>
    });
    
    //Bild welches der Marker haben soll
    var image = '../bilder/ligakarte/tennisball.gif';

    var smarker<?=$gesuch['gesuch_id']?> = new google.maps.Marker({
    position: {<?='lat: ' . $gesuch['LAT'] . ', lng: ' . $gesuch['Lon'] ?>},
    map: map,
    title: <?=$js($gesuch['r_name'])?>,
    //label: 'S',
    icon: image
    });

    smarker<?=$gesuch['gesuch_id']?>.addListener('click', function() {
    sinfowindow<?=$gesuch['gesuch_id']?>.open(map, smarker<?=$gesuch['gesuch_id']?>);
    });

  <?php } //endforeach?>

  //Ausländische Teams

  //Uners Litoměřice
  var contentString435 = 
    '<div id="content">'+
        '<div id="siteNotice">'+
        '</div>'+
        '<h5 class="w3-text-primary">'+<?=$js(e(TeamRepository::get()->team(435)->getName()))?>+'</h5>'+
        '<div class="w3-bottombar"></div>'+
            '<p>412 01 Litoměřice, Tschechien</p>'+
            '<a href="teams.php#435" class="no w3-text-primary w3-hover-text-secondary" style="white-space: nowrap;" >Zur Kontaktliste </a>'+
        '</div>';

    var infowindow435 = new google.maps.InfoWindow({
    content: contentString435    });

    var marker435 = new google.maps.Marker({
    position: {lat: 50.5420635, lng: 14.0679789},
    map: map,
    title: 'Litoměřice'
    });

    marker435.addListener('click', function() {
    infowindow435.open(map, marker435);
    });

    //Prague Unicycle Hockey Team
    var contentString262 = 
    '<div id="content">'+
        '<div id="siteNotice">'+
        '</div>'+
        '<h5 class="w3-text-primary">'+<?=$js(e(TeamRepository::get()->team(262)->getName()))?>+'</h5>'+
        '<div class="w3-bottombar"></div>'+
            '<p>Prag, Tschechien</p>'+
            '<a href="teams.php#262" class="no w3-text-primary w3-hover-text-secondary" style="white-space: nowrap;" >Zur Kontaktliste </a>'+
        '</div>';

    var infowindow262 = new google.maps.InfoWindow({
    content: contentString262    });

    var marker262 = new google.maps.Marker({
    position: {lat: 50.0595854, lng: 14.3255387},
    map: map,
    title: 'Prag'
    });

    marker262.addListener('click', function() {
    infowindow262.open(map, marker262);
    });

} //Javascript
</script>

<?php include '../../templates/footer.tmp.php';?>