<?php
/*
    History:
    01012027    claude: Kleine Kurven der letzten 24 Stunden fuer die Startseite (cld0003)
    01012027    claude: Auch Woche mit Mittelwert je Stunde und Monat mit Mittelwert je Tag (cld0002)
    31122026    claude: Neu, liefert den Verlauf eines Tages fuer die Graphen und die aktuelle Leistung (cld0001)

    GET wert=aussen|warmwasser|leistung und tag=JJJJ-MM-TT, ohne Tag heute. zeitraum=tag|woche|monat. Ohne wert nur die aktuelle Leistung.
    GET kurven=1 liefert alle drei Werte der letzten 24 Stunden auf einmal, je Punkt [Minuten seit Beginn, Wert].
    Liest nur die Dateien aus schreibe_verlauf in cop_messen.php.
*/

// START Verlauf //cld0001
require __DIR__ . "/json_hilfe.php";

date_default_timezone_set('Europe/Berlin');
$ordner  = __DIR__ . "/verlauf";
$spalten = ['aussen' => 1, 'warmwasser' => 2, 'leistung' => 3];

// START Kleine Kurven fuer die Startseite: Mittelwert je 10 Minuten, alles in einer Anfrage //cld0003
if(isset($_GET['kurven']))
{
    $beginn = time() - 86400;
    $gruppen = ['aussen' => [], 'warmwasser' => [], 'leistung' => []];
    foreach(monate_von_bis(date('Y-m-d', $beginn), date('Y-m-d')) as $monat)
    {
        $datei = $ordner . "/" . $monat . ".csv";
        if(!file_exists($datei))
        {
            continue;
        }
        foreach(file($datei, FILE_IGNORE_NEW_LINES) as $text)
        {
            $felder = explode(";", $text);
            // Die Kopfzeile hat keine lesbare Zeit, sie faellt hier mit heraus
            $zeit = strtotime($felder[0]);
            if($zeit === false || $zeit < $beginn || count($felder) !== 4)
            {
                continue;
            }
            $minute = intdiv($zeit - $beginn, 600) * 10;
            foreach($spalten as $name => $spalte)
            {
                if(is_numeric($felder[$spalte]))
                {
                    $gruppen[$name][$minute][] = (float)$felder[$spalte];
                }
            }
        }
    }

    $kurven = [];
    foreach($gruppen as $name => $minuten)
    {
        $kurven[$name] = [];
        foreach($minuten as $minute => $werte)
        {
            $kurven[$name][] = [$minute, round(array_sum($werte) / count($werte), 1)];
        }
    }
    antworte(200, ['kurven' => $kurven]);
}
// ENDE Kleine Kurven fuer die Startseite //cld0003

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
$zeitraum = lies_zeitraum($tag); //cld0002

// Woche je Stunde, Monat je Tag: 'zeit' liegt in der Mitte, damit der Punkt im Graph richtig steht //cld0002
$laenge = ['tag' => 16, 'woche' => 13, 'monat' => 10][$zeitraum['art']]; // so viele Zeichen von JJJJ-MM-TT hh:mm
$mitte  = ['tag' => '', 'woche' => ':30', 'monat' => ' 12:00'][$zeitraum['art']];

$gruppen = [];
foreach(monate_von_bis($zeitraum['von'], $zeitraum['bis']) as $monat) //cld0002
{
    $datei = $ordner . "/" . $monat . ".csv"; //cld0002
    if(!file_exists($datei)) //cld0002
    {
        continue;
    }
    foreach(file($datei, FILE_IGNORE_NEW_LINES) as $text)
    {
        $felder = explode(";", $text);
        $zeilen_tag = substr($text, 0, 10); //cld0002
        // Nach einem Stromausfall abgeschnittene Zeilen und fehlende Werte auslassen
        if($zeilen_tag >= $zeitraum['von'] && $zeilen_tag <= $zeitraum['bis'] && count($felder) === 4 && is_numeric($felder[$spalte])) //cld0002
        {
            $gruppen[substr($felder[0], 0, $laenge)][] = (float)$felder[$spalte]; //cld0002
        }
    }
}

// START Mittelwert, tiefster und hoechster Wert je Gruppe //cld0002
$punkte = [];
foreach($gruppen as $name => $werte)
{
    $zeit = $name . $mitte;
    if($zeitraum['art'] === 'tag')
    {
        $zeit = substr($name, 11);
    }
    $punkte[] = ['zeit' => $zeit, 'wert' => round(array_sum($werte) / count($werte), 1), 'min' => min($werte), 'max' => max($werte)];
}
// ENDE Mittelwert, tiefster und hoechster Wert je Gruppe //cld0002

antworte(200, ['tag' => $tag, 'heute' => date('Y-m-d'), 'erster_tag' => erster_tag($ordner), 'zeitraum' => $zeitraum, 'punkte' => $punkte]); //cld0002
// ENDE Verlauf //cld0001
