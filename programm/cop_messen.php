<?php
/*
    History:
    01012027    claude: Strom auch vom Zaehler in der Waermepumpe, falls sie einen hat (cld0007)
    01012027    claude: Auch neuere und einphasige Shellys, nach einem Tausch zaehlt der Sprung im Zaehler nicht mit (cld0006)
    01012027    claude: Messung fuer den Durchfluss, nur wenn sie auf der Website gestartet wurde. Der Raum Soll
                wird dafuer auf Wunsch erhoeht und danach immer zurueckgestellt (cld0005)
    31122026    claude: Waerme aus Vorlauf, Ruecklauf und Durchfluss berechnen, der Zaehler der Pumpe steht (cld0004)
    31122026    claude: Aussentemperatur, Warmwasser und Leistung fuer die Graphen mitschreiben (cld0003)
    31122026    claude: Nur echter Verdichterlauf zaehlt als Heizen, nicht das kurze Messen von Vorlauf und Ruecklauf (cld0002)
    31122026    claude: Neu, misst Strom (Shelly 3EM) und Waerme (Zaehler der Pumpe) fuer den COP (cld0001)

    Der Shelly misst Hauptpumpe und Warmwasser-Waermepumpe zusammen, der Waermezaehler nur die Heizung.
    Deshalb wird der Strom jede Minute nach dem Zustand der Pumpe aufgeteilt.
    Alle 5 Minuten kommt eine Zeile mit fortlaufenden Zaehlern in messwerte/JJJJ-MM.csv, ausgewertet von cop.php.
*/

// START COP messen //cld0001
// Interner Zaehler der Waermepumpe, gleiche Rueckgabe wie lese_shelly. Ohne eingebauten Zaehler meldet sie ueberall 0,
// das waere eine falsche Messung, deshalb dann null //cld0007
function strom_der_pumpe($werte)
{
    if(!isset($werte['Stromz_Gesamt (kWh)'], $werte['Stromz_Leistung (W)']) || (float)$werte['Stromz_Gesamt (kWh)'] <= 0)
    {
        return null;
    }
    return ['watt' => (float)$werte['Stromz_Leistung (W)'], 'kwh' => (float)$werte['Stromz_Gesamt (kWh)']];
}

// START Shelly lesen: je Modell stehen die Messwerte an einer anderen Stelle //cld0006
// 3em    = Shelly 3EM der ersten Generation, alle drei Phasen
// pro3em = Shelly Pro 3EM und 3EM Gen3, alle drei Phasen
// em     = Shelly EM, Pro EM, EM Gen3, EM Gen4 und EM Mini Gen4, nur der erste Kanal
// Rueckgabe: ['watt' => Leistung, 'kwh' => Zaehlerstand], null wenn nicht lesbar
function lese_shelly($adresse, $modell)
{
    if($modell === "3em")
    {
        $status = hole_shelly_status($adresse, "/status");
        return summe_shelly_alt($status, 3);
    }

    $status = hole_shelly_status($adresse, "/rpc/Shelly.GetStatus");
    if($modell === "pro3em")
    {
        if(isset($status['em:0']['total_act_power'], $status['emdata:0']['total_act']))
        {
            return ['watt' => $status['em:0']['total_act_power'], 'kwh' => $status['emdata:0']['total_act'] / 1000];
        }
        // Im Shelly auf drei einzelne Phasen gestellt (Profil monophase)
        return summe_shelly_neu($status, 3);
    }

    if($status === null)
    {
        // Der Shelly EM der ersten Generation kennt die neue Adresse nicht
        return summe_shelly_alt(hole_shelly_status($adresse, "/status"), 1);
    }
    return summe_shelly_neu($status, 1);
}

function hole_shelly_status($adresse, $pfad)
{
    $umgebung = stream_context_create(['http' => ['timeout' => 3]]);
    return json_decode((string)@file_get_contents("http://" . $adresse . $pfad, false, $umgebung), true);
}

// Erste Generation: fehlt eine Phase, lieber gar kein Wert als ein zu kleiner
function summe_shelly_alt($status, $anzahl)
{
    $watt = 0;
    $wattstunden = 0;
    for($i = 0; $i < $anzahl; $i++)
    {
        if(empty($status['emeters'][$i]['is_valid']))
        {
            return null;
        }
        $watt += $status['emeters'][$i]['power'];
        $wattstunden += $status['emeters'][$i]['total'];
    }
    return ['watt' => $watt, 'kwh' => $wattstunden / 1000];
}

function summe_shelly_neu($status, $anzahl)
{
    $watt = 0;
    $wattstunden = 0;
    for($i = 0; $i < $anzahl; $i++)
    {
        if(!isset($status['em1:' . $i]['act_power'], $status['em1data:' . $i]['total_act_energy']))
        {
            return null;
        }
        $watt += $status['em1:' . $i]['act_power'];
        $wattstunden += $status['em1data:' . $i]['total_act_energy'];
    }
    return ['watt' => $watt, 'kwh' => $wattstunden / 1000];
}
// ENDE Shelly lesen //cld0006

// $werte: Name => Wert wie in live_data.json
// $durchfluss: Liter pro Stunde im Heizkreis, 0 = Waermezaehler der Pumpe verwenden //cld0004
function verbuche_cop($ordner, $zeit, $shelly, $werte, $warmwasser_watt, $durchfluss = 0) //cld0004
{
    if($durchfluss > 0 && !isset($werte['Temp. Vorlauf'], $werte['Temp. Ruecklauf'])) //cld0004
    {
        return;
    }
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
    // 3 = Heizkreispumpe laeuft kurz, um Vorlauf und Ruecklauf zu messen, 6 = Vorregelzeit, 8 = Verdichter laeuft.
    // Andere Nummern ueber 6 sind nicht bekannt, sie zaehlen mit, damit kein Strom des Verdichters verloren geht
    $heizung_an    = ((float)$werte['Verdichter_Status'] > 6); //cld0002
    $warmwasser_an = ((float)$werte['Warmwasservorrang'] > 0);

    if(isset($stand['zeit']))
    {
        $sekunden = $zeit - $stand['zeit'];
        $strom    = $shelly['kwh'] - $stand['stromzaehler'];
        $waerme   = $waermezaehler - $stand['waermezaehler'];
        // START Waerme berechnen //cld0004
        if($durchfluss > 0)
        {
            $waerme = 0;
            if($heizung_an)
            {
                // 1 Liter Wasser um 1 Grad erwaermen braucht 1,163 Wh
                $unterschied = max(0, (float)$werte['Temp. Vorlauf'] - (float)$werte['Temp. Ruecklauf']);
                $waerme = $durchfluss * 1.163 * $unterschied / 1000 * $sekunden / 3600;
            }
        }
        // ENDE Waerme berechnen //cld0004

        // Nach einem Ausfall oder Zaehlerwechsel ist unklar, wer den Strom gebraucht hat: diese Zeit ganz weglassen
        // Ein anderer Shelly hat einen anderen Zaehlerstand: mehr als 50 kW kann keine Waermepumpe gebraucht haben //cld0006
        $strom_maximum = 50 * $sekunden / 3600; //cld0006
        if($sekunden > 0 && $sekunden <= 900 && $strom >= 0 && $strom <= $strom_maximum && $waerme >= 0) //cld0006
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

// START Verlauf fuer die Graphen //cld0003
// verlauf/jetzt.json: aktuelle Leistung, jede Minute. verlauf/JJJJ-MM.csv: alle 5 Minuten eine Zeile, ausgewertet von verlauf.php
function schreibe_verlauf($ordner, $zeit, $shelly, $werte)
{
    if(!is_dir($ordner))
    {
        mkdir($ordner);
    }

    // Ohne Antwort vom Shelly bleibt die Leistung leer, damit keine falsche Null entsteht
    $watt = null;
    if($shelly !== null)
    {
        $watt = round($shelly['watt']);
    }

    $jetzt_datei = $ordner . "/jetzt.json";
    $letzte_zeile = 0;
    if(file_exists($jetzt_datei))
    {
        $letzter_stand = json_decode(file_get_contents($jetzt_datei), true);
        if(isset($letzter_stand['letzte_zeile']))
        {
            $letzte_zeile = $letzter_stand['letzte_zeile'];
        }
    }

    if(intdiv($zeit, 300) !== intdiv($letzte_zeile, 300))
    {
        $letzte_zeile = $zeit;
        $datei = $ordner . "/" . date('Y-m', $zeit) . ".csv";
        $text = "";
        if(!file_exists($datei))
        {
            $text = "zeit;aussen;warmwasser;leistung\n";
        }
        $text .= date('Y-m-d H:i', $zeit) . ";" . ($werte['Temp. Aussen'] ?? "") . ";" . ($werte['Temp. Brauchwasser'] ?? "") . ";" . $watt . "\n";
        file_put_contents($datei, $text, FILE_APPEND);
    }

    // Erst daneben schreiben, dann umbenennen, damit die Website nie eine halbe Datei liest
    file_put_contents($jetzt_datei . ".neu", json_encode(['zeit' => $zeit, 'watt' => $watt, 'letzte_zeile' => $letzte_zeile]));
    rename($jetzt_datei . ".neu", $jetzt_datei);
}
// ENDE Verlauf fuer die Graphen //cld0003

// START Messung fuer den Durchfluss //cld0005
// Website und Abfrage schreiben dieselbe Datei, deshalb immer nur einer. $aendern bekommt den Stand und gibt den neuen zurueck
function aendere_messung($datei, $aendern)
{
    $sperre = fopen($datei . ".lock", "c");
    flock($sperre, LOCK_EX);
    $stand = null;
    if(file_exists($datei))
    {
        $stand = json_decode(file_get_contents($datei), true);
    }
    if(!is_array($stand))
    {
        $stand = ['aktiv' => false, 'ergebnis' => null, 'hinweis' => ""];
    }

    $neu = $aendern($stand);
    if($neu !== $stand)
    {
        // Erst daneben schreiben: bei Stromausfall muss der alte Raum Soll erhalten bleiben
        file_put_contents($datei . ".neu", json_encode($neu));
        rename($datei . ".neu", $datei);
    }
    flock($sperre, LOCK_UN);
    fclose($sperre);
    return $neu;
}

// $raum_alt und $raum_neu sind null, wenn nur gewartet wird, bis der Verdichter von selbst heizt
function starte_messung($stand, $zeit, $raum_alt, $raum_neu)
{
    $phase = 'messen';
    if($raum_neu !== null)
    {
        $phase = 'stellen';
    }
    return
    [
        'aktiv' => true, 'phase' => $phase, 'start' => $zeit, 'zeit' => $zeit, 'beginn' => null, 'gestartet' => false, 'punkte' => [],
        'raum_alt' => $raum_alt, 'raum_neu' => $raum_neu, 'ergebnis' => $stand['ergebnis'], 'hinweis' => ""
    ];
}

// Ohne erhoehten Raum Soll gleich fertig, sonst zuerst zurueckstellen
function beende_messung($stand, $hinweis)
{
    $stand['hinweis'] = $hinweis;
    $stand['beginn'] = null;
    $stand['punkte'] = [];
    $stand['phase'] = 'zurueck';
    if($stand['raum_neu'] === null)
    {
        $stand['aktiv'] = false;
    }
    return $stand;
}

function mittelwert($punkte, $spalte)
{
    return array_sum(array_column($punkte, $spalte)) / count($punkte);
}

// Ein Schritt je Abfrage. $watt: Strom des Verdichters, $gemeinsam: der Verdichter macht auch das Warmwasser,
// $befehl_offen: ein Raum Soll ist noch nicht bei der Pumpe angekommen
function messung_schritt($stand, $zeit, $werte, $watt, $gemeinsam, $befehl_offen)
{
    $warten  = 1800; // Sekunden, bis die Temperaturen ruhig sind
    $mitteln = 600;  // Sekunden
    $raum_soll = (float)$werte['HKR Soll_Raum'];
    $erhoeht = ($stand['raum_neu'] !== null && abs($raum_soll - $stand['raum_neu']) < 0.05);

    if($stand['phase'] === 'zurueck')
    {
        // Erst fertig, wenn die Pumpe den alten Wert bestaetigt. Hat inzwischen jemand anderes verstellt, gilt dessen Wert
        if(!$erhoeht && !$befehl_offen)
        {
            $stand['aktiv'] = false;
        }
        return $stand;
    }

    if($stand['phase'] === 'stellen')
    {
        if($erhoeht)
        {
            $stand['phase'] = 'messen';
        }
        elseif(abs($raum_soll - $stand['raum_alt']) > 0.05)
        {
            $stand['raum_neu'] = null;
            return beende_messung($stand, "Abgebrochen, weil der Raum Soll inzwischen woanders geändert wurde.");
        }
        elseif($zeit - $stand['start'] > 900)
        {
            return beende_messung($stand, "Die Wärmepumpe hat den höheren Raum Soll nicht angenommen.");
        }
    }
    elseif($stand['raum_neu'] !== null && !$erhoeht)
    {
        $stand['raum_neu'] = null;
        return beende_messung($stand, "Abgebrochen, weil der Raum Soll inzwischen woanders geändert wurde.");
    }

    $nur_heizung = ((float)$werte['Verdichter_Status'] > 6);
    if($gemeinsam && (float)$werte['Warmwasservorrang'] > 0)
    {
        $nur_heizung = false;
    }
    // Fehlen Minuten, weiss niemand, was dazwischen war: neu anfangen
    if(!$nur_heizung || $zeit - $stand['zeit'] > 200)
    {
        $stand['beginn'] = null;
        $stand['punkte'] = [];
    }
    $stand['zeit'] = $zeit;

    if($nur_heizung)
    {
        if($stand['beginn'] === null)
        {
            $stand['beginn'] = $zeit;
            $stand['gestartet'] = true;
        }
        if($zeit - $stand['beginn'] >= $warten && $watt !== null)
        {
            $stand['punkte'][] = [$zeit, (float)$werte['Temp. Vorlauf'], (float)$werte['Temp. Ruecklauf'], (float)$werte['Temp. Aussen'], $watt];
        }
        if($stand['punkte'] && $zeit - $stand['punkte'][0][0] >= $mitteln)
        {
            $vorlauf   = mittelwert($stand['punkte'], 1);
            $ruecklauf = mittelwert($stand['punkte'], 2);
            $stand['ergebnis'] =
            [
                'zeit'        => date('d.m.Y H:i', $zeit),
                'vorlauf'     => round($vorlauf, 1),
                'ruecklauf'   => round($ruecklauf, 1),
                'unterschied' => round($vorlauf - $ruecklauf, 2),
                'aussen'      => round(mittelwert($stand['punkte'], 3), 1),
                'watt'        => round(mittelwert($stand['punkte'], 4))
            ];
            return beende_messung($stand, "Messung fertig.");
        }
    }

    // START Nie endlos erhoeht lassen
    $dauer = $zeit - $stand['start'];
    if($stand['raum_neu'] !== null && !$stand['gestartet'] && $dauer > 2700)
    {
        return beende_messung($stand, "Der Verdichter ist nicht angesprungen.");
    }
    if(($stand['raum_neu'] !== null && $dauer > 9000) || $dauer > 86400)
    {
        return beende_messung($stand, "Der Verdichter hat nicht lange genug am Stück geheizt.");
    }
    // ENDE Nie endlos erhoeht lassen
    return $stand;
}

// Rueckgabe: null oder ['soll' => Raum Soll, der jetzt an die Pumpe muss, 'erhoeht' => der erhoehte Wert der Messung]
function verbuche_messung($datei, $zeit, $werte, $watt, $gemeinsam, $befehl_offen)
{
    if(!file_exists($datei))
    {
        return null;
    }
    foreach(['Temp. Vorlauf', 'Temp. Ruecklauf', 'Temp. Aussen', 'Verdichter_Status', 'Warmwasservorrang', 'HKR Soll_Raum'] as $name)
    {
        if(!isset($werte[$name]))
        {
            return null;
        }
    }

    $stand = aendere_messung($datei, function($stand) use ($zeit, $werte, $watt, $gemeinsam, $befehl_offen)
    {
        if(!$stand['aktiv'])
        {
            return $stand;
        }
        return messung_schritt($stand, $zeit, $werte, $watt, $gemeinsam, $befehl_offen);
    });

    if($stand['aktiv'] && $stand['phase'] === 'stellen')
    {
        return ['soll' => $stand['raum_neu'], 'erhoeht' => $stand['raum_neu']];
    }
    if($stand['aktiv'] && $stand['phase'] === 'zurueck')
    {
        return ['soll' => $stand['raum_alt'], 'erhoeht' => $stand['raum_neu']];
    }
    return null;
}
// ENDE Messung fuer den Durchfluss //cld0005
