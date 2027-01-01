<?php
/*
    History:
    01012027    claude: Meldungen auf Wunsch englisch (cld0013)
    01012027    claude: Version vom Programm, wird in der Fusszeile angezeigt (cld0012)
    01012027    claude: UDP Datenversand darf leer sein, dann wird nichts versendet (cld0011)
    01012027    claude: Einstellung, ob der Strom von der Waermepumpe oder vom Shelly kommt (cld0010)
    01012027    claude: Bezeichnung UDP Datenversand statt Loxone, es kann auch ein anderes System empfangen (cld0009)
    01012027    claude: Modell vom Shelly einstellbar (cld0008)
    01012027    claude: Einstellung, ob die Waermepumpe abgefragt wird, dazu ist_abfrage_aus (cld0007)
    01012027    claude: Einstellung, ob das Warmwasser eine eigene Waermepumpe hat (cld0006)
    01012027    claude: Durchfluss des Heizkreises gehoert zu den Einstellungen (cld0005)
    01012027    claude: Adressen und Ports lesen und pruefen, fuer verbindung.php und websocket_neu.php (cld0004)
    01012027    claude: lies_zeitraum fuer Tag, Woche und Monat, dazu monate_von_bis und erster_tag (cld0003)
    31122026    claude: lies_tag aus cop.php hierher geholt, auch fuer verlauf.php (cld0002)
    31122026    claude: Neu, gemeinsame Funktionen fuer heizkurve.php und zeiten.php (cld0001)
*/

// Muss zur obersten Version in oeffentlich/CHANGELOG.md passen, oeffentlich.php prueft das //cld0012
const PROGRAMM_VERSION = "1.4.1"; //cld0012

require_once __DIR__ . "/sprache.php"; //cld0013

// START Gemeinsame Funktionen //cld0001
function antworte($status, $daten)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    echo json_encode(uebersetze_antwort($daten)); //cld0013
    exit;
}

function speichere($datei, $daten)
{
    // Erst daneben schreiben, dann umbenennen: bei Stromausfall bleibt der alte Stand ganz
    $neue_datei = $datei . ".neu";
    if(file_put_contents($neue_datei, json_encode($daten)) === false || !rename($neue_datei, $datei))
    {
        antworte(500, ['fehler' => 'Speichern fehlgeschlagen']);
    }
}

function lies_json_eingabe()
{
    // Fremde Webseiten koennen kein JSON schicken, ohne vorher zu fragen
    $inhalt_art = "";
    if(isset($_SERVER['CONTENT_TYPE']))
    {
        $inhalt_art = $_SERVER['CONTENT_TYPE'];
    }
    if(stripos($inhalt_art, 'application/json') !== 0)
    {
        antworte(415, ['fehler' => 'Nur JSON erlaubt']);
    }

    $eingabe = json_decode(file_get_contents('php://input'), true);
    if(!is_array($eingabe))
    {
        antworte(400, ['fehler' => 'Eingabe nicht lesbar']);
    }
    return $eingabe;
}
// GET tag=JJJJ-MM-TT, ohne Angabe heute //cld0002
function lies_tag()
{
    $tag = date('Y-m-d');
    if(isset($_GET['tag']))
    {
        $tag = $_GET['tag'];
    }
    // Der Tag wird Teil des Dateinamens, deshalb streng pruefen
    if(!is_string($tag) || !preg_match('/^(\d{4})-(\d\d)-(\d\d)$/D', $tag, $teile) || !checkdate((int)$teile[2], (int)$teile[3], (int)$teile[1]))
    {
        antworte(400, ['fehler' => 'Ungültiger Tag']);
    }
    return $tag;
}

// START Zeitraum //cld0003
// GET zeitraum=tag|woche|monat, ohne Angabe tag. Rueckgabe: art, erster und letzter Tag der Woche oder des Monats um $tag
function lies_zeitraum($tag)
{
    $art = 'tag';
    if(isset($_GET['zeitraum']))
    {
        $art = $_GET['zeitraum'];
    }

    if($art === 'tag')
    {
        return ['art' => $art, 'von' => $tag, 'bis' => $tag];
    }
    if($art === 'woche')
    {
        $montag = date('Y-m-d', strtotime($tag . " 12:00 -" . (date('N', strtotime($tag)) - 1) . " days"));
        return ['art' => $art, 'von' => $montag, 'bis' => date('Y-m-d', strtotime($montag . " 12:00 +6 days"))];
    }
    if($art === 'monat')
    {
        return ['art' => $art, 'von' => date('Y-m-01', strtotime($tag)), 'bis' => date('Y-m-t', strtotime($tag))];
    }
    antworte(400, ['fehler' => 'Unbekannter Zeitraum']);
}

// Eine Woche kann in zwei Monaten liegen, also in zwei Dateien
function monate_von_bis($von, $bis)
{
    return array_unique([substr($von, 0, 7), substr($bis, 0, 7)]);
}

// Erster Tag mit Messwerten, null wenn es noch keine gibt
function erster_tag($ordner)
{
    $dateien = glob($ordner . "/????-??.csv");
    if(!$dateien)
    {
        return null;
    }
    foreach(file($dateien[0]) as $zeile)
    {
        // Kopfzeile auslassen
        if(preg_match('/^\d{4}-\d\d-\d\d/', $zeile, $treffer))
        {
            return $treffer[0];
        }
    }
    return null;
}
// ENDE Zeitraum //cld0003

// START Adressen und Ports //cld0004
// Gilt, solange auf der Website nichts anderes gespeichert ist
function verbindung_standard()
{
    return
    [
        'pumpe_adresse'  => "", // leer = noch nicht eingerichtet
        'pumpe_port'     => "4001",
        'loxone_adresse' => "", // leer = kein UDP Datenversand
        'loxone_port'    => "7000",
        'shelly_adresse' => "", // leer = kein COP
        'durchfluss'     => "0", // Liter pro Stunde, 0 = Waermezaehler der Pumpe verwenden
        'warmwasser_pumpe' => "", // eigen, gemeinsam oder leer = nicht bekannt
        'abfrage'        => "aus", // an oder aus. Nach der Installation aus, damit nie zwei Geraete gleichzeitig abfragen
        'shelly_modell'  => "3em", // 3em, pro3em oder em, siehe lese_shelly in cop_messen.php
        'strom_quelle'   => "shelly" // shelly oder pumpe
    ];
}

function verbindung_name($feld)
{
    $namen =
    [
        'pumpe_adresse'  => "Adresse der Wärmepumpe",
        'pumpe_port'     => "Port der Wärmepumpe",
        'loxone_adresse' => "Adresse für den UDP Datenversand", //cld0009
        'loxone_port'    => "Port für den UDP Datenversand", //cld0009
        'shelly_adresse' => "Adresse vom Shelly",
        'durchfluss'     => "Durchfluss (100 bis 20000 l/h)", //cld0005
        'warmwasser_pumpe' => "Angabe zum Warmwasser", //cld0006
        'abfrage'        => "Schalter für die Abfrage", //cld0007
        'shelly_modell'  => "Modell vom Shelly", //cld0008
        'strom_quelle'   => "Leistungsmessung" //cld0010
    ];
    return $namen[$feld];
}

function verbindung_gueltig($feld, $wert)
{
    if(str_ends_with($feld, '_port'))
    {
        return preg_match('/^[1-9]\d{0,4}$/D', $wert) === 1 && (int)$wert <= 65535;
    }
    if($feld === 'warmwasser_pumpe') //cld0006
    {
        return in_array($wert, ["", "eigen", "gemeinsam"], true);
    }
    if($feld === 'abfrage') //cld0007
    {
        return in_array($wert, ["an", "aus"], true);
    }
    if($feld === 'strom_quelle') //cld0010
    {
        return in_array($wert, ["shelly", "pumpe"], true);
    }
    if($feld === 'shelly_modell') //cld0008
    {
        return in_array($wert, ["3em", "pro3em", "em"], true);
    }
    if($feld === 'durchfluss') //cld0005
    {
        return $wert === "0" || (preg_match('/^[1-9]\d{2,4}$/D', $wert) === 1 && (int)$wert <= 20000);
    }
    if(($feld === 'shelly_adresse' || $feld === 'loxone_adresse') && $wert === "") //cld0011
    {
        return true;
    }
    // IP oder Name ohne http:// und ohne Port
    return strlen($wert) <= 253 && preg_match('/^[a-z0-9]([a-z0-9.-]*[a-z0-9])?$/iD', $wert) === 1;
}

// Fehlt die Datei oder ist ein Wert darin unbrauchbar, gilt dafuer der Standard
function lies_verbindung($datei)
{
    $verbindung = verbindung_standard();
    if(!file_exists($datei))
    {
        return $verbindung;
    }

    $gespeichert = json_decode(file_get_contents($datei), true);
    foreach($verbindung as $feld => $standard_wert)
    {
        if(isset($gespeichert[$feld]) && is_string($gespeichert[$feld]) && verbindung_gueltig($feld, $gespeichert[$feld]))
        {
            $verbindung[$feld] = $gespeichert[$feld];
        }
    }
    return $verbindung;
}

// Bei aus geht gar nichts an die Waermepumpe, auch keine Befehle //cld0007
function ist_abfrage_aus()
{
    $verbindung = lies_verbindung(__DIR__ . "/verbindung.json");
    return $verbindung['abfrage'] === "aus";
}
// ENDE Adressen und Ports //cld0004
// ENDE Gemeinsame Funktionen //cld0001
