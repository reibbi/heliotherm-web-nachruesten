<?php
/*
    History:
    01012027    claude: Kommunikation mit Waermepumpe, Loxone und Shelly testen (cld0002)
    01012027    claude: Neu, speichert die Adressen und Ports von Waermepumpe, Loxone und Shelly (cld0001)

    GET  liefert die aktuellen Adressen und dazu den Standard.
    POST (JSON) mit pumpe_adresse, pumpe_port, loxone_adresse, loxone_port, shelly_adresse, durchfluss,
    warmwasser_pumpe   speichert sie.
    POST mit testen dazu   prueft die Verbindungen und speichert nichts.
    websocket_neu.php liest sie bei jedem Lauf neu, sie gelten also ab der naechsten Abfrage.
*/

// START Verbindung //cld0001
require __DIR__ . "/json_hilfe.php";
$verbindung_datei = __DIR__ . "/verbindung.json";

function pruefe_eingabe($eingabe)
{
    $neu = [];
    foreach(verbindung_standard() as $feld => $standard_wert)
    {
        $wert = "";
        if(isset($eingabe[$feld]) && is_scalar($eingabe[$feld]))
        {
            $wert = trim((string)$eingabe[$feld]);
        }
        if(!verbindung_gueltig($feld, $wert))
        {
            antworte(400, ['fehler' => verbindung_name($feld) . ' ist nicht gültig']);
        }
        // Ein Tippfehler im Namen wuerde die Abfrage lahmlegen, deshalb gleich hier pruefen
        if(str_ends_with($feld, '_adresse') && $wert !== "" && !filter_var(gethostbyname($wert), FILTER_VALIDATE_IP))
        {
            antworte(400, ['fehler' => verbindung_name($feld) . ' wurde im Netzwerk nicht gefunden']);
        }
        $neu[$feld] = $wert;
    }
    return $neu;
}

// START Kommunikation testen, gespeichert wird dabei nichts //cld0002
function teste_waermepumpe($adresse, $port)
{
    // START Pumpe ansprechen
    // Ueber websocket_neu.php, weil dessen Sperre verhindert, dass zwei Verbindungen zur Pumpe offen sind
    $zeilen = [];
    exec("/usr/bin/php " . __DIR__ . "/websocket_neu.php test " . escapeshellarg($adresse) . " " . escapeshellarg($port) . " 2>/dev/null", $zeilen);
    $ergebnis = json_decode((string)end($zeilen), true);
    if(!is_array($ergebnis))
    {
        $ergebnis = ['ok' => false, 'text' => "gerade läuft eine Abfrage, bitte gleich noch einmal testen"];
    }
    // ENDE Pumpe ansprechen
    return $ergebnis;
}

// UDP kennt keine Antwort, deshalb laesst sich nur pruefen, ob das Geraet da ist.
// Eine Firewall kann den Ping sperren und UDP trotzdem durchlassen: dann ok = null, also weder gut noch schlecht
function teste_loxone($adresse)
{
    $zeilen = [];
    $fehler = 1;
    exec("ping -c 1 -W 2 " . escapeshellarg($adresse) . " 2>/dev/null", $zeilen, $fehler);
    if($fehler !== 0)
    {
        return ['ok' => null, 'text' => "antwortet nicht auf Ping, das kann an einer Firewall liegen. Ob Daten ankommen, sieht man in Loxone"];
    }
    return ['ok' => true, 'text' => "erreichbar. Ob Daten ankommen, sieht man in Loxone"];
}

function teste_shelly($adresse)
{
    if($adresse === "")
    {
        return ['ok' => true, 'text' => "nicht eingetragen, kein COP"];
    }

    require_once __DIR__ . "/cop_messen.php";
    $shelly = lese_shelly($adresse);
    if($shelly === null)
    {
        return ['ok' => false, 'text' => "antwortet nicht wie ein Shelly 3EM"];
    }
    return ['ok' => true, 'text' => "antwortet, Leistung " . round($shelly['watt']) . " W"];
}
// ENDE Kommunikation testen //cld0002

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $eingabe = lies_json_eingabe();
    $neu = pruefe_eingabe($eingabe);

    if(isset($eingabe['testen'])) //cld0002
    {
        antworte(200, ['test' =>
        [
            'Wärmepumpe' => teste_waermepumpe($neu['pumpe_adresse'], $neu['pumpe_port']),
            'Loxone'     => teste_loxone($neu['loxone_adresse']),
            'Shelly'     => teste_shelly($neu['shelly_adresse'])
        ]]);
    }
    speichere($verbindung_datei, $neu);
}

antworte(200, ['verbindung' => lies_verbindung($verbindung_datei), 'standard' => verbindung_standard()]);
// ENDE Verbindung //cld0001
