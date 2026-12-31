<?php
/*
    History:
    31122026    claude: Neu, misst Strom (Shelly 3EM) und Waerme (Zaehler der Pumpe) fuer den COP (cld0001)

    Der Shelly misst Hauptpumpe und Warmwasser-Waermepumpe zusammen, der Waermezaehler nur die Heizung.
    Deshalb wird der Strom jede Minute nach dem Zustand der Pumpe aufgeteilt.
    Alle 5 Minuten kommt eine Zeile mit fortlaufenden Zaehlern in messwerte/JJJJ-MM.csv, ausgewertet von cop.php.
*/

// START COP messen //cld0001
// Rueckgabe: ['watt' => Leistung, 'kwh' => Zaehlerstand] aller drei Phasen, null wenn nicht lesbar
function lese_shelly($adresse)
{
    $umgebung = stream_context_create(['http' => ['timeout' => 3]]);
    $status = json_decode((string)@file_get_contents("http://" . $adresse . "/status", false, $umgebung), true);
    if(!isset($status['emeters']) || count($status['emeters']) !== 3)
    {
        return null;
    }

    $watt = 0;
    $wattstunden = 0;
    foreach($status['emeters'] as $phase)
    {
        if(empty($phase['is_valid']))
        {
            return null;
        }
        $watt += $phase['power'];
        $wattstunden += $phase['total'];
    }
    return ['watt' => $watt, 'kwh' => $wattstunden / 1000];
}

// $werte: Name => Wert wie in live_data.json
function verbuche_cop($ordner, $zeit, $shelly, $werte, $warmwasser_watt)
{
    if($shelly === null || !isset($werte['WMZ_Heizung (kWh)'], $werte['Verdichter_Status'], $werte['Warmwasservorrang']))
    {
        return;
    }
    if(!is_dir($ordner))
    {
        mkdir($ordner);
    }

    $stand_datei = $ordner . "/stand.json";
    $stand = null;
    if(file_exists($stand_datei))
    {
        $stand = json_decode(file_get_contents($stand_datei), true);
    }
    if(!is_array($stand))
    {
        $stand =
        [
            'waerme' => 0, 'strom_heizung' => 0, 'strom_warmwasser' => 0, 'strom_standby' => 0,
            'sekunden_heizung' => 0, 'sekunden_warmwasser' => 0,
            'warmwasser_watt' => $warmwasser_watt, 'letzte_zeile' => 0
        ];
    }

    $waermezaehler = (float)$werte['WMZ_Heizung (kWh)'];
    $heizung_an    = ((float)$werte['Verdichter_Status'] > 0);
    $warmwasser_an = ((float)$werte['Warmwasservorrang'] > 0);

    if(isset($stand['zeit']))
    {
        $sekunden = $zeit - $stand['zeit'];
        $strom    = $shelly['kwh'] - $stand['stromzaehler'];
        $waerme   = $waermezaehler - $stand['waermezaehler'];

        // Nach einem Ausfall oder Zaehlerwechsel ist unklar, wer den Strom gebraucht hat: diese Zeit ganz weglassen
        if($sekunden > 0 && $sekunden <= 900 && $strom >= 0 && $waerme >= 0)
        {
            $stand['waerme'] += $waerme;

            if($heizung_an && $warmwasser_an)
            {
                $anteil = min($strom, $stand['warmwasser_watt'] * $sekunden / 3600000);
                $stand['strom_warmwasser'] += $anteil;
                $stand['strom_heizung'] += $strom - $anteil;
            }
            elseif($heizung_an)
            {
                $stand['strom_heizung'] += $strom;
            }
            elseif($warmwasser_an)
            {
                $stand['strom_warmwasser'] += $strom;
            }
            else
            {
                $stand['strom_standby'] += $strom;
            }

            if($heizung_an)
            {
                $stand['sekunden_heizung'] += $sekunden;
            }
            if($warmwasser_an)
            {
                $stand['sekunden_warmwasser'] += $sekunden;
            }
        }
    }

    // Laeuft nur das Warmwasser, seine echte Leistung mitlernen. Ausreisser beim Ein- und Ausschalten zaehlen nicht
    if($warmwasser_an && !$heizung_an && $shelly['watt'] > $warmwasser_watt * 0.6 && $shelly['watt'] < $warmwasser_watt * 1.6)
    {
        $stand['warmwasser_watt'] = 0.9 * $stand['warmwasser_watt'] + 0.1 * $shelly['watt'];
    }

    $stand['zeit'] = $zeit;
    $stand['stromzaehler'] = $shelly['kwh'];
    $stand['waermezaehler'] = $waermezaehler;

    // START Alle 5 Minuten eine Zeile
    if(intdiv($zeit, 300) !== intdiv($stand['letzte_zeile'], 300))
    {
        $stand['letzte_zeile'] = $zeit;
        $datei = $ordner . "/" . date('Y-m', $zeit) . ".csv";
        $text = "";
        if(!file_exists($datei))
        {
            $text = "zeit;waerme;strom_heizung;strom_warmwasser;strom_standby;sekunden_heizung;sekunden_warmwasser;aussen\n";
        }
        $text .= date('Y-m-d H:i', $zeit);
        foreach(['waerme', 'strom_heizung', 'strom_warmwasser', 'strom_standby'] as $name)
        {
            $text .= ";" . number_format($stand[$name], 4, ".", "");
        }
        $text .= ";" . $stand['sekunden_heizung'] . ";" . $stand['sekunden_warmwasser'];
        $text .= ";" . (float)($werte['Temp. Aussen'] ?? 0) . "\n";
        file_put_contents($datei, $text, FILE_APPEND);
    }
    // ENDE Alle 5 Minuten eine Zeile

    // Erst daneben schreiben, dann umbenennen: bei Stromausfall bleibt der alte Stand ganz
    file_put_contents($stand_datei . ".neu", json_encode($stand));
    rename($stand_datei . ".neu", $stand_datei);
}
// ENDE COP messen //cld0001
