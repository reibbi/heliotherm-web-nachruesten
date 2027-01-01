<?php
/*
    History:
    01012027    claude: Neu, Einstellungen und Messwerte in eine Datei exportieren und wieder importieren (cld0001)

    GET   liefert eine Datei zum Herunterladen: Einstellungen, gespeicherte Heizkurven, Standard-Zeiten, COP- und Verlaufswerte.
    POST (JSON) mit sicherung (Inhalt der Datei)   prueft sie und sagt, was drin ist, geaendert wird nichts.
    POST mit umfang dazu: "einstellungen" oder "alles"   uebernimmt sie. Der bisherige Stand kommt vorher in den Ordner sicherungen.
    Nach dem Importieren ist die Abfrage immer aus: beim Umzug laeuft sie sonst auf zwei Geraeten gleichzeitig.
*/

// START Sicherung //cld0001
require __DIR__ . "/json_hilfe.php";
date_default_timezone_set('Europe/Berlin');

$messwerte_ordner = ["messwerte", "verlauf"];
$datei_groesse_max = 20000000; // Bytes nach dem Entpacken, ein Monat hat rund 600000

// Eine Abfrage schreibt dieselben Dateien, deshalb nie gleichzeitig
function warte_auf_abfrage()
{
    $sperre = fopen(__DIR__ . "/script.lock", "c");
    $warte_bis = microtime(true) + 20;
    while(!$sperre || !flock($sperre, LOCK_EX | LOCK_NB))
    {
        if(!$sperre || microtime(true) > $warte_bis)
        {
            antworte(503, ['fehler' => 'Gerade läuft eine Abfrage, bitte gleich noch einmal versuchen']);
        }
        usleep(100000);
    }
    return $sperre;
}

// START Exportieren
function baue_sicherung()
{
    global $messwerte_ordner;

    // lies_verbindung liefert auch dann alle Adressen, wenn noch nie etwas gespeichert wurde
    $einstellungen = ['verbindung' => lies_verbindung(__DIR__ . "/verbindung.json")];
    foreach(["heizkurve_standard", "heizkurve_einstellungen", "zeiten_standard"] as $name)
    {
        $datei = __DIR__ . "/" . $name . ".json";
        if(file_exists($datei))
        {
            $einstellungen[$name] = json_decode(file_get_contents($datei));
        }
    }

    $messwerte = [];
    foreach($messwerte_ordner as $ordner)
    {
        $dateien = glob(__DIR__ . "/" . $ordner . "/????-??.csv");
        if(file_exists(__DIR__ . "/" . $ordner . "/stand.json"))
        {
            $dateien[] = __DIR__ . "/" . $ordner . "/stand.json";
        }
        foreach($dateien as $datei)
        {
            $messwerte[$ordner . "/" . basename($datei)] = base64_encode(gzencode(file_get_contents($datei), 9));
        }
    }

    return
    [
        'programm' => "Heliotherm Web",
        'format' => 1,
        'erstellt' => date('Y-m-d H:i'),
        'einstellungen' => $einstellungen,
        'messwerte' => (object)$messwerte
    ];
}

function sicherung_text()
{
    return json_encode(baue_sicherung(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
// ENDE Exportieren

// START Importierte Datei pruefen, uebernommen werden nur bekannte Felder
function lehne_ab($grund)
{
    antworte(400, ['fehler' => 'Diese Datei passt nicht: ' . $grund]);
}

function pruefe_verbindung($eingabe)
{
    if(!is_array($eingabe))
    {
        lehne_ab('Die Einstellungen fehlen');
    }

    $neu = [];
    foreach(verbindung_standard() as $feld => $standard_wert)
    {
        // Dateien aus aelteren Versionen kennen neue Felder noch nicht
        $wert = $eingabe[$feld] ?? $standard_wert;
        // Auf einem frisch eingerichteten Geraet ist die Adresse der Waermepumpe noch leer
        $leer_erlaubt = ($feld === 'pumpe_adresse' && $wert === "");
        if(!is_string($wert) || (!$leer_erlaubt && !verbindung_gueltig($feld, $wert)))
        {
            lehne_ab(verbindung_name($feld) . ' ist nicht gültig');
        }
        $neu[$feld] = $wert;
    }
    $neu['abfrage'] = "aus";
    return $neu;
}

function pruefe_kurve($eingabe, $mit_name)
{
    $neu = [];
    foreach(['warm', 'null', 'kalt'] as $punkt)
    {
        $wert = $eingabe[$punkt] ?? null;
        if(!is_numeric($wert) || $wert < 15 || $wert > 40)
        {
            lehne_ab('Eine Heizkurve ist nicht gültig');
        }
        $neu[$punkt] = round((float)$wert, 1);
    }

    $neu['gespeichert'] = null;
    if(isset($eingabe['gespeichert']) && preg_match('/^[0-9: -]{1,20}$/D', (string)$eingabe['gespeichert']))
    {
        $neu['gespeichert'] = $eingabe['gespeichert'];
    }
    if($mit_name)
    {
        if(!is_string($eingabe['name'] ?? null) || !preg_match('/^[^\p{C}]{1,30}$/u', $eingabe['name']))
        {
            lehne_ab('Der Name einer Heizkurve ist nicht gültig');
        }
        $neu['name'] = $eingabe['name'];
    }
    return $neu;
}

// Aufbau wie in zeiten_standard.json: Programm => Tage => Abschnitte [Zustand, Beginn, Ende]
function pruefe_zeiten($eingabe)
{
    $neu = [];
    foreach($eingabe as $nummer => $programm)
    {
        $tage = $programm['tage'] ?? null;
        if(!in_array($nummer, [0, 1, 2], true) || !is_array($tage) || count($tage) > 7)
        {
            lehne_ab('Die Zeitprogramme sind nicht gültig');
        }
        foreach($tage as $tag => $abschnitte)
        {
            if(!is_int($tag) || $tag > 6 || !is_array($abschnitte) || count($abschnitte) > 7)
            {
                lehne_ab('Die Zeitprogramme sind nicht gültig');
            }
            foreach($abschnitte as $abschnitt)
            {
                if(!is_array($abschnitt) || !preg_match('/^\[[01],"\d\d:\d\d","\d\d:\d\d"\]$/D', json_encode($abschnitt)))
                {
                    lehne_ab('Die Zeitprogramme sind nicht gültig');
                }
            }
        }
        $neu[$nummer] = ['tage' => $tage, 'gelesen' => (int)($programm['gelesen'] ?? 0)];
    }
    return (object)$neu;
}

function pruefe_einstellungen($eingabe)
{
    $neu = ['verbindung' => pruefe_verbindung($eingabe['verbindung'] ?? null)];
    foreach(["heizkurve_standard", "heizkurve_einstellungen", "zeiten_standard"] as $name)
    {
        if(isset($eingabe[$name]) && !is_array($eingabe[$name]))
        {
            lehne_ab($name . ' ist nicht lesbar');
        }
    }

    if(isset($eingabe['heizkurve_standard']))
    {
        $neu['heizkurve_standard'] = pruefe_kurve($eingabe['heizkurve_standard'], false);
    }
    if(isset($eingabe['heizkurve_einstellungen']))
    {
        $neu['heizkurve_einstellungen'] = [];
        foreach(array_slice($eingabe['heizkurve_einstellungen'], 0, 20) as $kurve)
        {
            $neu['heizkurve_einstellungen'][] = pruefe_kurve($kurve, true);
        }
    }
    if(isset($eingabe['zeiten_standard']))
    {
        $neu['zeiten_standard'] = pruefe_zeiten($eingabe['zeiten_standard']);
    }
    return $neu;
}

// Rueckgabe: Dateiname => Inhalt. Der Name kommt aus der Datei, deshalb ist nur dieses Muster erlaubt
function pruefe_messwerte($eingabe)
{
    global $datei_groesse_max;

    if(!is_array($eingabe))
    {
        return [];
    }

    $neu = [];
    foreach($eingabe as $name => $gepackt)
    {
        if(!preg_match('#^((messwerte|verlauf)/\d{4}-\d\d\.csv|messwerte/stand\.json)$#D', (string)$name) || !is_string($gepackt))
        {
            lehne_ab('Unbekannte Messwerte');
        }
        $inhalt = @gzdecode((string)base64_decode($gepackt, true), $datei_groesse_max);
        if($inhalt === false)
        {
            lehne_ab('Die Messwerte sind beschädigt');
        }

        if(str_ends_with($name, ".json"))
        {
            $stand = json_decode($inhalt, true);
            if(!is_array($stand) || array_filter($stand, 'is_numeric') !== $stand)
            {
                lehne_ab('Der Zählerstand ist nicht lesbar');
            }
        }
        // In den Tabellen stehen nur Zahlen und die Namen der Spalten
        elseif(!preg_match('/^zeit;[a-z_;]+\r?\n[0-9;:.\- \r\n]*$/D', $inhalt))
        {
            lehne_ab('Die Messwerte sind nicht lesbar');
        }
        $neu[$name] = $inhalt;
    }
    return $neu;
}
// ENDE Importierte Datei pruefen

// START Importieren
function schreibe_datei($name, $inhalt)
{
    // Erst daneben schreiben, dann umbenennen: bei Stromausfall bleibt der alte Stand ganz
    $datei = __DIR__ . "/" . $name;
    if(!is_dir(dirname($datei)))
    {
        mkdir(dirname($datei));
    }
    if(file_put_contents($datei . ".neu", $inhalt) !== strlen($inhalt) || !rename($datei . ".neu", $datei))
    {
        antworte(500, ['fehler' => 'Speichern fehlgeschlagen']);
    }
}

// Alte Monate und der alte Zaehlerstand passen nicht zu den neuen Werten, sie stehen schon in der Sicherung
function ersetze_messwerte($messwerte)
{
    global $messwerte_ordner;

    foreach($messwerte as $name => $inhalt)
    {
        schreibe_datei($name, $inhalt);
    }
    foreach($messwerte_ordner as $ordner)
    {
        $dateien = glob(__DIR__ . "/" . $ordner . "/????-??.csv");
        $dateien[] = __DIR__ . "/" . $ordner . "/stand.json";
        foreach($dateien as $datei)
        {
            if(!isset($messwerte[$ordner . "/" . basename($datei)]) && file_exists($datei))
            {
                unlink($datei);
            }
        }
    }
}

function importiere($einstellungen, $messwerte, $umfang)
{
    if(file_exists(__DIR__ . "/messung.json"))
    {
        $messung = json_decode(file_get_contents(__DIR__ . "/messung.json"), true);
        // Ohne Abfrage koennte der erhoehte Raum Soll nicht mehr zurueckgestellt werden
        if(!empty($messung['aktiv']))
        {
            antworte(400, ['fehler' => 'Gerade läuft eine Messung. Zuerst abbrechen und warten, bis der Raum Soll zurückgestellt ist.']);
        }
    }

    $sperre = warte_auf_abfrage();
    // Mit Millisekunden, sonst ueberschreibt ein zweiter Import gleich danach die erste Sicherung
    schreibe_datei("sicherungen/vor-import-" . (new DateTime())->format('Ymd-His-v') . ".json", sicherung_text());
    // Die Verbindung zuerst, damit ab jetzt keine Abfrage mehr startet
    foreach($einstellungen as $name => $daten)
    {
        schreibe_datei($name . ".json", json_encode($daten));
    }
    if($umfang === "alles" && $messwerte)
    {
        // START Messwerte ersetzen: die Vorschau laesst das weg, dort gehoeren sie zur echten Seite
        ersetze_messwerte($messwerte);
        // ENDE Messwerte ersetzen
    }
    fclose($sperre);
}
// ENDE Importieren

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    // Zu grosse Anfragen verwirft PHP ohne Meldung
    $grenze = ini_parse_quantity(ini_get('post_max_size'));
    if($grenze > 0 && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > $grenze)
    {
        antworte(413, ['fehler' => 'Die Datei ist zu groß. In PHP muss post_max_size erhöht werden.']);
    }

    $eingabe = lies_json_eingabe();
    $sicherung = $eingabe['sicherung'] ?? null;
    if(!is_array($sicherung) || ($sicherung['programm'] ?? "") !== "Heliotherm Web" || !is_array($sicherung['einstellungen'] ?? null))
    {
        lehne_ab('Sie wurde nicht hier exportiert');
    }
    if(($sicherung['format'] ?? 0) !== 1)
    {
        lehne_ab('Sie kommt aus einer neueren Version, bitte zuerst hier aktualisieren');
    }

    $einstellungen = pruefe_einstellungen($sicherung['einstellungen']);
    $messwerte = pruefe_messwerte($sicherung['messwerte'] ?? null);
    $umfang = $eingabe['umfang'] ?? null;
    if($umfang !== null)
    {
        if(!in_array($umfang, ["einstellungen", "alles"], true))
        {
            antworte(400, ['fehler' => 'Unbekannter Umfang']);
        }
        importiere($einstellungen, $messwerte, $umfang);
    }

    $monate = [];
    foreach(array_keys($messwerte) as $name)
    {
        if(str_ends_with($name, ".csv"))
        {
            $monate[] = substr($name, -11, 7);
        }
    }
    sort($monate);
    $erstellt = "";
    if(is_string($sicherung['erstellt'] ?? null))
    {
        $erstellt = mb_substr($sicherung['erstellt'], 0, 20);
    }
    antworte(200, ['erstellt' => $erstellt, 'monate' => array_values(array_unique($monate)),
        'verbindung' => $einstellungen['verbindung'], 'standard' => verbindung_standard()]);
}

$sperre = warte_auf_abfrage();
$text = sicherung_text();
fclose($sperre);
header('Content-Type: application/json; charset=UTF-8');
header('Content-Disposition: attachment; filename="heliotherm-' . date('Y-m-d') . '.json"');
header('Cache-Control: no-store');
echo $text;
// ENDE Sicherung //cld0001
