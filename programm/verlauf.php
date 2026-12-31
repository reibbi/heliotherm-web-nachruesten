<?php
/*
    History:
    31122026    claude: Neu, liefert den Verlauf eines Tages fuer die Graphen und die aktuelle Leistung (cld0001)

    GET wert=aussen|warmwasser|leistung und tag=JJJJ-MM-TT, ohne Tag heute. Ohne wert nur die aktuelle Leistung.
    Liest nur die Dateien aus schreibe_verlauf in cop_messen.php.
*/

// START Verlauf //cld0001
require __DIR__ . "/json_hilfe.php";

date_default_timezone_set('Europe/Berlin');
$ordner  = __DIR__ . "/verlauf";
$spalten = ['aussen' => 1, 'warmwasser' => 2, 'leistung' => 3];

// START Aktuelle Leistung
if(!isset($_GET['wert']))
{
    $watt = null;
    if(file_exists($ordner . "/jetzt.json"))
    {
        $jetzt = json_decode(file_get_contents($ordner . "/jetzt.json"), true);
        // Aelter als 5 Minuten ist nicht mehr aktuell, dann lieber nichts anzeigen
        if(isset($jetzt['watt']) && time() - $jetzt['zeit'] <= 300)
        {
            $watt = $jetzt['watt'];
        }
    }
    antworte(200, ['watt' => $watt]);
}
// ENDE Aktuelle Leistung

if(!is_string($_GET['wert']) || !isset($spalten[$_GET['wert']]))
{
    antworte(400, ['fehler' => 'Unbekannter Wert']);
}
$spalte = $spalten[$_GET['wert']];
$tag = lies_tag();

$punkte = [];
$datei = $ordner . "/" . substr($tag, 0, 7) . ".csv";
if(file_exists($datei))
{
    foreach(file($datei, FILE_IGNORE_NEW_LINES) as $text)
    {
        $felder = explode(";", $text);
        // Nach einem Stromausfall abgeschnittene Zeilen und fehlende Werte auslassen
        if(strpos($text, $tag) === 0 && count($felder) === 4 && is_numeric($felder[$spalte]))
        {
            $punkte[] = ['zeit' => substr($felder[0], 11), 'wert' => (float)$felder[$spalte]];
        }
    }
}

$erster_tag = null;
$dateien = glob($ordner . "/????-??.csv");
if($dateien)
{
    $zeilen = file($dateien[0]);
    if(isset($zeilen[1]))
    {
        $erster_tag = substr($zeilen[1], 0, 10);
    }
}

antworte(200, ['tag' => $tag, 'heute' => date('Y-m-d'), 'erster_tag' => $erster_tag, 'punkte' => $punkte]);
// ENDE Verlauf //cld0001
