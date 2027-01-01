<?php
/*
    History:
    01012027    claude: lies_zeitraum fuer Tag, Woche und Monat, dazu monate_von_bis und erster_tag (cld0003)
    31122026    claude: lies_tag aus cop.php hierher geholt, auch fuer verlauf.php (cld0002)
    31122026    claude: Neu, gemeinsame Funktionen fuer heizkurve.php und zeiten.php (cld0001)
*/

// START Gemeinsame Funktionen //cld0001
function antworte($status, $daten)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    echo json_encode($daten);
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
// ENDE Gemeinsame Funktionen //cld0001
