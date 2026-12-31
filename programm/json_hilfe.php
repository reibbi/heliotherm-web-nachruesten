<?php
/*
    History:
    31122026    claude: Neu, gemeinsame Funktionen fuer heizkurve.php und zeiten.php (cld0001)
*/

// START Gemeinsame Funktionen //cld0001
function antworte($status, $daten)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    echo json_encode($daten);
    exit;
}

function speichere($datei, $daten)
{
    // Erst daneben schreiben, dann umbenennen: bei Stromausfall bleibt der alte Stand ganz
    $neue_datei = $datei . ".neu";
    if(file_put_contents($neue_datei, json_encode($daten)) === false || !rename($neue_datei, $datei))
    {
        antworte(500, ['fehler' => 'Speichern fehlgeschlagen']);
    }
}

function lies_json_eingabe()
{
    // Fremde Webseiten koennen kein JSON schicken, ohne vorher zu fragen
    $inhalt_art = "";
    if(isset($_SERVER['CONTENT_TYPE']))
    {
        $inhalt_art = $_SERVER['CONTENT_TYPE'];
    }
    if(stripos($inhalt_art, 'application/json') !== 0)
    {
        antworte(415, ['fehler' => 'Nur JSON erlaubt']);
    }

    $eingabe = json_decode(file_get_contents('php://input'), true);
    if(!is_array($eingabe))
    {
        antworte(400, ['fehler' => 'Eingabe nicht lesbar']);
    }
    return $eingabe;
}
// ENDE Gemeinsame Funktionen //cld0001
