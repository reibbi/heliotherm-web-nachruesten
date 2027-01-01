<?php
/*
    History:
    01012027    claude: Senden wird abgelehnt, solange die Abfrage ausgeschaltet ist (cld0002)
    31122026    claude: Neu, Zeitprogramme der Waermepumpe anzeigen, aendern und als Standard merken (cld0001)

    GET  liefert die zuletzt gelesenen Zeitprogramme und den Standard.
    POST (JSON) mit programm und tage     legt die neuen Zeiten fuer websocket_neu.php ab.
         tage: Tag 0 (Montag) bis 6 (Sonntag) => Liste der Zeitfenster, z. B. [["00:00","06:00"],["20:00","24:00"]]
    POST (JSON) mit standard              merkt sich die aktuellen Zeiten dieses Programms als Standard.
*/

// START Zeitprogramme //cld0001
require __DIR__ . "/json_hilfe.php";

$programme_datei = __DIR__ . "/zeitprogramme.json";
$standard_datei  = __DIR__ . "/zeiten_standard.json";
$erlaubte_programme = [0, 1, 2]; // Warmwasser, Zirkulationspumpe, Heizung

function lese_json_datei($datei)
{
    if(!file_exists($datei))
    {
        return [];
    }

    $daten = json_decode(file_get_contents($datei), true);
    if(!is_array($daten))
    {
        return [];
    }
    return $daten;
}

function pruefe_programm($nummer)
{
    global $erlaubte_programme;

    if(!in_array($nummer, $erlaubte_programme, true))
    {
        antworte(400, ['fehler' => 'Unbekanntes Zeitprogramm']);
    }
    return $nummer;
}

// Minuten seit Mitternacht, die Pumpe kennt nur Viertelstunden
function lies_uhrzeit($text)
{
    if(!is_string($text) || !preg_match('/^(\d\d):(00|15|30|45)$/D', $text, $teile))
    {
        antworte(400, ['fehler' => 'Uhrzeit nur in Viertelstunden, z. B. 06:15']);
    }

    $minuten = (int)$teile[1] * 60 + (int)$teile[2];
    if($minuten > 1440)
    {
        antworte(400, ['fehler' => 'Uhrzeit nach 24:00']);
    }
    return $minuten;
}

function uhrzeit_text($minuten)
{
    return sprintf("%02d:%02d", intdiv($minuten, 60), $minuten % 60);
}

// Die Pumpe will pro Tag genau 7 lueckenlose Abschnitte: [Zustand, Beginn, Ende], unbenutzte stehen auf 24:00
function baue_tag($fenster_liste)
{
    if(!is_array($fenster_liste) || count($fenster_liste) > 3)
    {
        antworte(400, ['fehler' => 'Pro Tag sind höchstens 3 Zeitfenster möglich']);
    }

    $fenster = [];
    foreach($fenster_liste as $eintrag)
    {
        if(!is_array($eintrag) || !isset($eintrag[0], $eintrag[1]))
        {
            antworte(400, ['fehler' => 'Zeitfenster unvollständig']);
        }
        $beginn = lies_uhrzeit($eintrag[0]);
        $ende   = lies_uhrzeit($eintrag[1]);
        if($beginn >= $ende)
        {
            antworte(400, ['fehler' => 'Das Ende muss nach dem Beginn liegen']);
        }
        $fenster[] = [$beginn, $ende];
    }
    sort($fenster);

    $abschnitte = [];
    $bis = 0;
    foreach($fenster as $eintrag)
    {
        if($eintrag[0] < $bis)
        {
            antworte(400, ['fehler' => 'Zeitfenster überschneiden sich']);
        }
        if($eintrag[0] > $bis)
        {
            $abschnitte[] = [0, uhrzeit_text($bis), uhrzeit_text($eintrag[0])];
        }
        $abschnitte[] = [1, uhrzeit_text($eintrag[0]), uhrzeit_text($eintrag[1])];
        $bis = $eintrag[1];
    }
    if($bis < 1440)
    {
        $abschnitte[] = [0, uhrzeit_text($bis), "24:00"];
    }
    while(count($abschnitte) < 7)
    {
        $abschnitte[] = [0, "24:00", "24:00"];
    }
    return $abschnitte;
}

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $eingabe = lies_json_eingabe();

    // START Aktuelle Zeiten als Standard merken
    if(isset($eingabe['standard']))
    {
        $nummer = pruefe_programm($eingabe['standard']);
        $aktuell = lese_json_datei($programme_datei);
        if(!isset($aktuell[$nummer]))
        {
            antworte(400, ['fehler' => 'Zeitprogramm wurde noch nicht gelesen']);
        }
        $standard = lese_json_datei($standard_datei);
        $standard[$nummer] = $aktuell[$nummer];
        speichere($standard_datei, (object)$standard);
    }
    // ENDE Aktuelle Zeiten als Standard merken
    else
    {
        $nummer = pruefe_programm($eingabe['programm'] ?? null);
        if(!isset($eingabe['tage']) || !is_array($eingabe['tage']) || !$eingabe['tage'])
        {
            antworte(400, ['fehler' => 'Keine Tage angegeben']);
        }

        $tage = [];
        foreach($eingabe['tage'] as $tag => $fenster_liste)
        {
            if(!is_int($tag) || $tag < 0 || $tag > 6)
            {
                antworte(400, ['fehler' => 'Unbekannter Tag']);
            }
            $tage[$tag] = baue_tag($fenster_liste);
        }

        if(ist_abfrage_aus()) //cld0002
        {
            antworte(503, ['fehler' => 'Die Abfrage ist in den Einstellungen ausgeschaltet']);
        }

        // START Senden: die Vorschau ersetzt diesen Teil
        if(!is_dir(__DIR__ . "/befehle"))
        {
            mkdir(__DIR__ . "/befehle");
        }
        speichere(__DIR__ . "/befehle/zeiten_" . $nummer . ".json", ['programm' => $nummer, 'tage' => (object)$tage]);
        exec("/usr/bin/php " . __DIR__ . "/websocket_neu.php kurz > /dev/null 2>&1 &");
        antworte(200, ['gesendet' => true]);
        // ENDE Senden
    }
}

antworte(200, ['programme' => (object)lese_json_datei($programme_datei), 'standard' => (object)lese_json_datei($standard_datei)]);
// ENDE Zeitprogramme //cld0001
