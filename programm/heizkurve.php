<?php
/*
    History:
    31122026    claude: Gemeinsame Funktionen in json_hilfe.php ausgelagert (cld0003)
    31122026    claude: Beliebige weitere Einstellungen mit Namen speichern und loeschen (cld0002)
    31122026    claude: Neu, speichert die Standard-Heizkurve, zu der man jederzeit zurueck kann (cld0001)

    GET  liefert den Standard und alle Einstellungen mit Namen.
    POST (JSON) mit warm, null, kalt         speichert einen neuen Standard.
    POST (JSON) mit warm, null, kalt, name   speichert eine Einstellung mit Namen, gleicher Name wird ersetzt.
    POST (JSON) mit loeschen                 loescht die Einstellung mit diesem Namen.
    An die Waermepumpe wird hier nichts gesendet.
*/

// START Standard-Heizkurve //cld0001
require __DIR__ . "/json_hilfe.php"; //cld0003
$standard_datei = __DIR__ . "/heizkurve_standard.json";
$einstellungen_datei = __DIR__ . "/heizkurve_einstellungen.json"; //cld0002
$einstellungen_max = 20; //cld0002

$grenzen =
[
    'warm' => [15, 40],
    'null' => [20, 40],
    'kalt' => [25, 40]
];

function lese_standard($datei)
{
    if(file_exists($datei))
    {
        $gespeichert = json_decode(file_get_contents($datei), true);
        if(is_array($gespeichert) && isset($gespeichert['warm'], $gespeichert['null'], $gespeichert['kalt']))
        {
            return $gespeichert;
        }
    }

    // Ausgangswerte vom 31.12.2026. Damit gibt es immer einen Weg zurueck, auch wenn noch nie gespeichert wurde
    return
    [
        'warm' => 21.7,
        'null' => 23.4,
        'kalt' => 26.6,
        'gespeichert' => null
    ];
}

// START Einstellungen mit Namen //cld0002
function lese_einstellungen($datei)
{
    if(!file_exists($datei))
    {
        return [];
    }

    $einstellungen = json_decode(file_get_contents($datei), true);
    if(!is_array($einstellungen))
    {
        // Nicht mit leerer Liste weitermachen, sonst ueberschreibt das naechste Speichern alles
        antworte(500, ['fehler' => 'Gespeicherte Einstellungen sind nicht lesbar']);
    }
    return $einstellungen;
}

function finde_einstellung($einstellungen, $name)
{
    foreach($einstellungen as $nummer => $einstellung)
    {
        if($einstellung['name'] === $name)
        {
            return $nummer;
        }
    }
    return null;
}

function lies_name($eingabe)
{
    $name = "";
    if(is_string($eingabe))
    {
        $name = trim($eingabe);
    }
    if(!preg_match('/^[^\p{C}]{1,30}$/u', $name))
    {
        antworte(400, ['fehler' => 'Bitte einen Namen mit 1 bis 30 Zeichen eingeben']);
    }
    if(strtolower($name) === 'standard')
    {
        antworte(400, ['fehler' => 'Der Name Standard ist vergeben']);
    }
    return $name;
}
// ENDE Einstellungen mit Namen //cld0002

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $eingabe = lies_json_eingabe(); //cld0003

    // START Einstellung loeschen //cld0002
    if(isset($eingabe['loeschen']))
    {
        $einstellungen = lese_einstellungen($einstellungen_datei);
        $nummer = finde_einstellung($einstellungen, lies_name($eingabe['loeschen']));
        if($nummer === null)
        {
            antworte(404, ['fehler' => 'Einstellung nicht gefunden']);
        }
        array_splice($einstellungen, $nummer, 1);
        speichere($einstellungen_datei, $einstellungen);
        antworte(200, lese_standard($standard_datei) + ['einstellungen' => $einstellungen]);
    }
    // ENDE Einstellung loeschen //cld0002

    $neu = [];
    foreach($grenzen as $name => $grenze)
    {
        if(!isset($eingabe[$name]) || !is_numeric($eingabe[$name]))
        {
            antworte(400, ['fehler' => 'Wert fehlt: ' . $name]);
        }

        $wert = round((float)$eingabe[$name], 1);
        if($wert < $grenze[0] || $wert > $grenze[1])
        {
            antworte(400, ['fehler' => $name . ': erlaubt ist ' . $grenze[0] . ' bis ' . $grenze[1]]);
        }
        $neu[$name] = $wert;
    }
    if($neu['warm'] > $neu['null'] || $neu['null'] > $neu['kalt'])
    {
        antworte(400, ['fehler' => 'Die Kurve muss zur Kälte hin steigen']);
    }
    $neu['gespeichert'] = date('Y-m-d H:i');

    // START Mit Namen speichern //cld0002
    if(isset($eingabe['name']))
    {
        $neu['name'] = lies_name($eingabe['name']);
        $einstellungen = lese_einstellungen($einstellungen_datei);
        $nummer = finde_einstellung($einstellungen, $neu['name']);
        if($nummer !== null)
        {
            $einstellungen[$nummer] = $neu;
        }
        else
        {
            if(count($einstellungen) >= $einstellungen_max)
            {
                antworte(400, ['fehler' => 'Es sind schon ' . $einstellungen_max . ' Einstellungen gespeichert']);
            }
            $einstellungen[] = $neu;
        }
        speichere($einstellungen_datei, $einstellungen);
    }
    // ENDE Mit Namen speichern //cld0002
    else
    {
        speichere($standard_datei, $neu);
    }
}

antworte(200, lese_standard($standard_datei) + ['einstellungen' => lese_einstellungen($einstellungen_datei)]);
// ENDE Standard-Heizkurve //cld0001
