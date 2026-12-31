<?php
/*
    History:
    31122026    claude: Neu, liefert den COP der Heizung als Linie ueber einen Tag und die Summen (cld0001)

    GET tag=JJJJ-MM-TT, ohne Angabe heute. Liest nur die Dateien aus cop_messen.php.
*/

// START COP auswerten //cld0001
require __DIR__ . "/json_hilfe.php";

date_default_timezone_set('Europe/Berlin');
$ordner = __DIR__ . "/messwerte";
$fenster_minuten = 30;  // jeder Punkt der Linie ist der COP der letzten 30 Minuten, kuerzer springt er zu stark
$laufzeit_min    = 600; // Sekunden: erst nach 10 Minuten Laufzeit ist ein Wert brauchbar
$cop_max         = 12;  // darueber ist es ein Messfehler

$spalten = ['waerme', 'strom_heizung', 'strom_warmwasser', 'strom_standby', 'sekunden_heizung', 'sekunden_warmwasser'];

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

// Rueckgabe: Liste der Zeilen mit Unterschied zur vorigen Zeile
function lese_monat($monat)
{
    global $ordner, $spalten;

    $datei = $ordner . "/" . $monat . ".csv";
    if(!file_exists($datei))
    {
        return [];
    }

    $zeilen = [];
    $vorher = null;
    foreach(file($datei, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $text)
    {
        $felder = explode(";", $text);
        // Kopfzeile und nach einem Stromausfall abgeschnittene Zeilen auslassen
        if(count($felder) !== 8 || !is_numeric($felder[1]))
        {
            continue;
        }

        $zaehler = array_combine($spalten, array_map('floatval', array_slice($felder, 1, 6)));
        $zeile = ['zeit' => $felder[0], 'aussen' => (float)$felder[7]];
        foreach($spalten as $name)
        {
            $zeile[$name] = 0;
            // Fallen die Zaehler, wurde neu begonnen
            if($vorher !== null && $zaehler['strom_heizung'] >= $vorher['strom_heizung'] && $zaehler['waerme'] >= $vorher['waerme'])
            {
                $zeile[$name] = max(0, $zaehler[$name] - $vorher[$name]);
            }
        }
        $zeilen[] = $zeile;
        $vorher = $zaehler;
    }
    return $zeilen;
}

function berechne_cop($waerme, $strom)
{
    global $cop_max;

    if($strom < 0.05)
    {
        return null;
    }
    $cop = $waerme / $strom;
    if($cop > $cop_max)
    {
        return null;
    }
    return round($cop, 2);
}

function bilde_summe($zeilen)
{
    global $spalten;

    $summe = [];
    foreach($spalten as $name)
    {
        $summe[$name] = round(array_sum(array_column($zeilen, $name)), 3);
    }
    $summe['cop'] = berechne_cop($summe['waerme'], $summe['strom_heizung']);
    return $summe;
}

$monat = lese_monat(substr($tag, 0, 7));
$zeilen_tag = [];
$punkte = [];
foreach($monat as $nummer => $zeile)
{
    if(substr($zeile['zeit'], 0, 10) !== $tag)
    {
        continue;
    }
    $zeilen_tag[] = $zeile;

    // START Gleitender COP
    $cop = null;
    if($zeile['sekunden_heizung'] > 0)
    {
        $ab = strtotime($zeile['zeit']) - $fenster_minuten * 60;
        $waerme = 0;
        $strom = 0;
        $laufzeit = 0;
        for($i = $nummer; $i >= 0 && strtotime($monat[$i]['zeit']) > $ab; $i--)
        {
            $waerme   += $monat[$i]['waerme'];
            $strom    += $monat[$i]['strom_heizung'];
            $laufzeit += $monat[$i]['sekunden_heizung'];
        }
        if($laufzeit >= $laufzeit_min)
        {
            $cop = berechne_cop($waerme, $strom);
        }
    }
    // ENDE Gleitender COP

    $punkte[] =
    [
        'zeit' => substr($zeile['zeit'], 11),
        'cop' => $cop,
        'heizung' => $zeile['sekunden_heizung'] > 0,
        'warmwasser' => $zeile['sekunden_warmwasser'] > 0,
        'aussen' => $zeile['aussen']
    ];
}

$dateien = glob($ordner . "/????-??.csv");
$erster_tag = null;
if($dateien)
{
    $erste_zeilen = lese_monat(basename($dateien[0], ".csv"));
    if($erste_zeilen)
    {
        $erster_tag = substr($erste_zeilen[0]['zeit'], 0, 10);
    }
}

antworte(200, ['tag' => $tag, 'heute' => date('Y-m-d'), 'erster_tag' => $erster_tag, 'punkte' => $punkte, 'summe' => bilde_summe($zeilen_tag), 'monat' => bilde_summe($monat)]);
// ENDE COP auswerten //cld0001
