<?php
/*
    History:
    01012027    claude: Ergebnis vom Testen auf Wunsch englisch (cld0008)
    01012027    claude: UDP Datenversand darf leer sein (cld0007)
    01012027    claude: Testen prueft die gewaehlte Leistungsmessung, intern oder Shelly (cld0006)
    01012027    claude: Bezeichnung UDP Datenversand statt Loxone (cld0005)
    01012027    claude: Shelly wird mit dem gewaehlten Modell getestet (cld0004)
    01012027    claude: Abfrage der Waermepumpe ein- und ausschalten (cld0003)
    01012027    claude: Kommunikation mit Waermepumpe, Loxone und Shelly testen (cld0002)
    01012027    claude: Neu, speichert die Adressen und Ports von Waermepumpe, Loxone und Shelly (cld0001)

    GET  liefert die aktuellen Adressen und dazu den Standard.
    POST (JSON) mit pumpe_adresse, pumpe_port, loxone_adresse, loxone_port, shelly_adresse, durchfluss,
    warmwasser_pumpe, shelly_modell, strom_quelle   speichert sie.
    POST mit testen dazu   prueft die Verbindungen und speichert nichts.
    POST nur mit abfrage: "an" oder "aus"   schaltet die Abfrage um, alles andere bleibt wie gespeichert.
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
    if($adresse === "") //cld0007
    {
        return ['ok' => true, 'text' => "nicht eingetragen, es wird nichts versendet"];
    }

    $zeilen = [];
    $fehler = 1;
    exec("ping -c 1 -W 2 " . escapeshellarg($adresse) . " 2>/dev/null", $zeilen, $fehler);
    if($fehler !== 0)
    {
        return ['ok' => null, 'text' => "antwortet nicht auf Ping, das kann an einer Firewall liegen. Ob Daten ankommen, sieht man nur beim Empfänger"]; //cld0005
    }
    return ['ok' => true, 'text' => "erreichbar. Ob Daten ankommen, sieht man nur beim Empfänger"]; //cld0005
}

function teste_shelly($adresse, $modell) //cld0004
{
    if($adresse === "")
    {
        return ['ok' => true, 'text' => "nicht eingetragen, kein COP"];
    }

    require_once __DIR__ . "/cop_messen.php";
    $shelly = lese_shelly($adresse, $modell); //cld0004
    if($shelly === null)
    {
        return ['ok' => false, 'text' => "liefert keine Messwerte. Adresse und Modell prüfen, am Shelly darf kein Passwort eingestellt sein"]; //cld0004
    }
    return ['ok' => true, 'text' => "antwortet, Leistung " . round($shelly['watt']) . " W"];
}

// Die Werte hat die letzte Abfrage schon gelesen //cld0006
function teste_strom_der_pumpe()
{
    require_once __DIR__ . "/cop_messen.php";
    $details = null;
    if(file_exists(__DIR__ . "/details.json"))
    {
        $details = json_decode(file_get_contents(__DIR__ . "/details.json"), true);
    }
    $strom = strom_der_pumpe($details['werte'] ?? []);
    if($strom === null)
    {
        return ['ok' => false, 'text' => "intern gewählt, aber die Wärmepumpe meldet keinen Strom. Sie hat wahrscheinlich keinen Stromzähler"];
    }
    return ['ok' => true, 'text' => "intern, Leistung " . round($strom['watt']) . " W"];
}
// ENDE Kommunikation testen //cld0002

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $eingabe = lies_json_eingabe();
    $gespeichert = lies_verbindung($verbindung_datei); //cld0003

    // START Abfrage ein- und ausschalten //cld0003
    if(isset($eingabe['abfrage']))
    {
        if(!verbindung_gueltig('abfrage', $eingabe['abfrage']))
        {
            antworte(400, ['fehler' => verbindung_name('abfrage') . ' ist nicht gültig']);
        }
        // Ohne Abfrage koennte der erhoehte Raum Soll nicht mehr zurueckgestellt werden
        $messung = null;
        if(file_exists(__DIR__ . "/messung.json"))
        {
            $messung = json_decode(file_get_contents(__DIR__ . "/messung.json"), true);
        }
        if($eingabe['abfrage'] === "aus" && !empty($messung['aktiv']))
        {
            antworte(400, ['fehler' => 'Gerade läuft eine Messung. Zuerst abbrechen und warten, bis der Raum Soll zurückgestellt ist.']);
        }
        $gespeichert['abfrage'] = $eingabe['abfrage'];
        speichere($verbindung_datei, $gespeichert);
        antworte(200, ['verbindung' => $gespeichert, 'standard' => verbindung_standard()]);
    }
    // ENDE Abfrage ein- und ausschalten //cld0003

    $eingabe['abfrage'] = $gespeichert['abfrage']; // Speichern und Testen lassen den Schalter, wie er ist //cld0003
    $neu = pruefe_eingabe($eingabe);

    if(isset($eingabe['testen'])) //cld0002
    {
        $name_strom = "Shelly"; //cld0006
        if($neu['strom_quelle'] === "pumpe") //cld0006
        {
            $name_strom = "Leistungsmessung";
            $test_strom = teste_strom_der_pumpe();
        }
        else
        {
            $test_strom = teste_shelly($neu['shelly_adresse'], $neu['shelly_modell']); //cld0004
        }
        antworte(200, ['test' =>
        [
            uebersetze_meldung("Wärmepumpe") => teste_waermepumpe($neu['pumpe_adresse'], $neu['pumpe_port']), //cld0008
            uebersetze_meldung("UDP Datenversand") => teste_loxone($neu['loxone_adresse']), //cld0005 //cld0008
            uebersetze_meldung($name_strom) => $test_strom //cld0006 //cld0008
        ]]);
    }
    speichere($verbindung_datei, $neu);
}

antworte(200, ['verbindung' => lies_verbindung($verbindung_datei), 'standard' => verbindung_standard()]);
// ENDE Verbindung //cld0001
