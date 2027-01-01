<?php
/*
    History:
    01012027    claude: Liefert, woher der Strom kommt und was die Waermepumpe selbst zaehlt (cld0004)
    01012027    claude: Messen nur, wenn auch Vorlauf, Ruecklauf und Verdichter gemeldet werden (cld0003)
    01012027    claude: Kein Messen bei ausgeschalteter Abfrage, Stand des Schalters wird mitgeliefert (cld0002)
    01012027    claude: Neu, startet und zeigt die Messung fuer den Durchfluss (cld0001)

    GET                               liefert, ob gemessen werden kann, und den Stand der Messung.
    POST (JSON) start: "erhoehen"     Raum Soll hoeher stellen, damit der Verdichter anspringt, und messen.
    POST (JSON) start: "warten"       nichts verstellen, messen sobald der Verdichter von selbst heizt.
    POST (JSON) abbrechen: true       beenden, ein erhoehter Raum Soll wird zurueckgestellt.
    Gemessen und gestellt wird in websocket_neu.php, auch wenn die Website geschlossen ist.
*/

// START Messung //cld0001
require __DIR__ . "/json_hilfe.php";
require __DIR__ . "/cop_messen.php";
$messung_datei = __DIR__ . "/messung.json";
$erhoehung = 2;       // Grad. Hebt das Ruecklauf Soll um rund 3 Grad, der Verdichter startet bei gut 3 Grad darunter
$raum_maximum = 25;   // wie in commands.php
$hoechstes_alter = 180; // Sekunden, die Abfrage laeuft jede Minute

function lies_json_datei($datei)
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

// Ohne diese Punkte gibt es keine Messung
function pruefe_bedingungen()
{
    global $hoechstes_alter;
    $live_datei = __DIR__ . "/live_data.json";
    $strom = lies_json_datei(__DIR__ . "/verlauf/jetzt.json");
    $verbindung = lies_verbindung(__DIR__ . "/verbindung.json");

    $pumpe_ok = (file_exists($live_datei) && time() - filemtime($live_datei) < $hoechstes_alter);
    $strom_ok = (isset($strom['zeit'], $strom['watt']) && time() - $strom['zeit'] < $hoechstes_alter);
    // Ohne diese Werte laesst sich nichts berechnen //cld0003
    $werte = lies_json_datei($live_datei);
    $werte_ok = isset($werte['Temp. Vorlauf'], $werte['Temp. Ruecklauf'], $werte['Verdichter_Status'], $werte['Warmwasservorrang']);
    $strom_text = "Leistung vom Shelly kommt an";
    if($verbindung['strom_quelle'] === "pumpe") //cld0004
    {
        $strom_text = "Leistung von der Wärmepumpe kommt an";
    }
    return
    [
        ['ok' => !ist_abfrage_aus(), 'text' => "Abfrage ist eingeschaltet"], //cld0002
        ['ok' => $pumpe_ok, 'text' => "Wärmepumpe antwortet"],
        ['ok' => $werte_ok, 'text' => "Vorlauf, Rücklauf und Verdichter werden gemeldet"], //cld0003
        ['ok' => $strom_ok, 'text' => $strom_text], //cld0004
        ['ok' => $verbindung['warmwasser_pumpe'] !== "", 'text' => "Angabe zum Warmwasser ist gespeichert"]
    ];
}

// Rueckgabe: leer, wenn Erhoehen den Verdichter starten kann, sonst der Grund dagegen
function grund_gegen_erhoehen($werte, $raum_neu)
{
    if((int)($werte['Betriebsart'] ?? 0) !== 1)
    {
        return "Der Betriebsmodus ist nicht Automatik.";
    }
    if((int)($werte['Stoerung'] ?? 1) !== 0)
    {
        return "Die Wärmepumpe meldet eine Störung.";
    }
    if((float)($werte['Temp. Aussen'] ?? 99) >= (float)($werte['HKR Heizgrenze'] ?? 0))
    {
        return "Draußen ist es wärmer als die Heizgrenze.";
    }
    if($raum_neu - (float)$werte['HKR Soll_Raum'] < 1)
    {
        return "Der Raum Soll ist schon fast am Maximum.";
    }
    return "";
}

$werte = lies_json_datei(__DIR__ . "/live_data.json");
$bedingungen = pruefe_bedingungen();
$bereit = !in_array(false, array_column($bedingungen, 'ok'), true);
$raum_alt = null;
$raum_neu = null;
$grund = "Der Raum Soll ist nicht bekannt.";
if(isset($werte['HKR Soll_Raum']))
{
    $raum_alt = round((float)$werte['HKR Soll_Raum'], 1);
    $raum_neu = min($raum_maximum, $raum_alt + $erhoehung);
    $grund = grund_gegen_erhoehen($werte, $raum_neu);
}

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $eingabe = lies_json_eingabe();
    // START Senden
    if(isset($eingabe['abbrechen']))
    {
        aendere_messung($messung_datei, function($stand)
        {
            if(!$stand['aktiv'] || $stand['phase'] === 'zurueck')
            {
                return $stand;
            }
            return beende_messung($stand, "Messung abgebrochen.");
        });
    }
    elseif(isset($eingabe['start']) && in_array($eingabe['start'], ['erhoehen', 'warten'], true))
    {
        if(!$bereit)
        {
            antworte(400, ['fehler' => 'Messen geht noch nicht']);
        }
        if($eingabe['start'] === 'warten')
        {
            $raum_alt = null;
            $raum_neu = null;
        }
        elseif($grund !== "")
        {
            antworte(400, ['fehler' => $grund]);
        }
        aendere_messung($messung_datei, function($stand) use ($raum_alt, $raum_neu)
        {
            // Laeuft schon eine, darf der gemerkte alte Raum Soll nicht verloren gehen
            if($stand['aktiv'])
            {
                return $stand;
            }
            return starte_messung($stand, time(), $raum_alt, $raum_neu);
        });
    }
    else
    {
        antworte(400, ['fehler' => 'Unbekannter Auftrag']);
    }
    // ENDE Senden
}

// START Anzeige in den Einstellungen: was wird gerade gemessen? //cld0004
$verbindung = lies_verbindung(__DIR__ . "/verbindung.json");
$details = lies_json_datei(__DIR__ . "/details.json");
$jetzt = lies_json_datei(__DIR__ . "/verlauf/jetzt.json");
$zaehler =
[
    'quelle'       => $verbindung['strom_quelle'],
    'watt'         => null,
    'pumpe_strom'  => strom_der_pumpe($details['werte'] ?? []),
    'pumpe_waerme' => $werte['WMZ_Heizung (kWh)'] ?? null
];
if(isset($jetzt['zeit'], $jetzt['watt']) && time() - $jetzt['zeit'] < $hoechstes_alter)
{
    $zaehler['watt'] = $jetzt['watt'];
}
// ENDE Anzeige in den Einstellungen //cld0004

$messung = lies_json_datei($messung_datei);
if(!$messung)
{
    $messung = null;
}
antworte(200, ['bedingungen' => $bedingungen, 'bereit' => $bereit, 'messung' => $messung,
    'raum_alt' => $raum_alt, 'raum_neu' => $raum_neu, 'grund' => $grund, 'abfrage_aus' => ist_abfrage_aus(), 'zaehler' => $zaehler]); //cld0002 //cld0004
// ENDE Messung //cld0001
