<?php
/*
    History:
    31122026    Grenzwerte: Werte ausserhalb des erlaubten Bereichs werden abgelehnt (HTTP 400).
    Befehlsgabe aus Loxone heraus steuern! Es werden Textfiles für die Befehle geschrieben, welche das Programm websocket.php liest
    21012026    Angepasst, websocket wird nach befehl sofort getriggert.
    26.10.2024 HKR Soll Temperatur erg.
    17.05.2024 Update Warmwasser min setzen
    25.02.2023 build date
*/

$wwmax   = (isset($_GET['wwmax'])   ? $_GET['wwmax'] : "");   // Warmwasser maximum setzen
$wwmin   = (isset($_GET['wwmin'])   ? $_GET['wwmin'] : "");   // Warmwasser minimum setzen
$modus   = (isset($_GET['modus'])   ? $_GET['modus'] : "");
$hkrsoll = (isset($_GET['hkrsoll']) ? $_GET['hkrsoll'] : "");

$base_dir   = __DIR__;
$befehl_dir = $base_dir . "/befehle";
$trigger_websocket = false; 

if (!is_dir($befehl_dir)) 
{
    mkdir($befehl_dir);
}

function crcCalc($string, $isbefehl)
{       
    $string=str_replace(" ","",$string);
    $parts = str_split($string,2);
    $crc = 0x00;
    
    foreach ($parts as $DataByte)
    {
      $DataByte = hexdec($DataByte);
        $crc ^= $DataByte;
        $DataByte = ($DataByte << 1) & 0xff;
        $crc ^= $DataByte;
        //print $crc."\n";
    }
    if ($crc > 255) {$crc -= 256;}
    if($isbefehl > 0) $crc ^= 0x30; //für Befehlsgabe!!
    //echo "Got checksum: ", dechex($crc), "\n";
    
    return dechex($crc);
}

// Erlaubte Bereiche (laut Datenpunkt-Liste in websocket_neu.php)
$grenzen = [
    'wwmax'   => [10, 75],
    'wwmin'   => [5, 45],
    'hkrsoll' => [10, 25],
    'modus'   => [0, 7],
];
$fehler = [];

// Leer = keine Aenderung. Ungueltige Werte werden gemeldet und nicht gesendet.
function pruefeWert($name, $wert)
{
    global $grenzen, $fehler;

    if (!is_string($wert))
    {
        $fehler[] = "$name: ungueltiger Wert";
        return "";
    }
    $wert = trim($wert);
    if ($wert === "") return "";

    [$min, $max] = $grenzen[$name];
    // Modus nur als ganze Zahl, sonst Zahl mit optionalen Nachkommastellen (kein 1e3 usw.)
    $muster = ($name === 'modus') ? '/^\d$/D' : '/^\d+(\.\d+)?$/D';
    if (!preg_match($muster, $wert) || $wert < $min || $wert > $max)
    {
        $fehler[] = "$name: erlaubt ist $min bis $max";
        return "";
    }
    return $wert;
}

$wwmax   = pruefeWert('wwmax', $wwmax);
$wwmin   = pruefeWert('wwmin', $wwmin);
$hkrsoll = pruefeWert('hkrsoll', $hkrsoll);
$modus   = pruefeWert('modus', $modus);

// --- WW MAX ---
if (is_numeric($wwmax))
{
    $wwtext_middle = "SP,NR=83,VAL=" . $wwmax . ";";
    $wwtext_front  = "02FDD0E00100007E";
    $wwhex_nocrc   = $wwtext_front . bin2hex($wwtext_middle);
    $crc           = crcCalc($wwhex_nocrc, 1);
    $hex_crc       = strtoupper($wwhex_nocrc . $crc);
    
    if (file_put_contents($befehl_dir . "/wwmax.txt", $hex_crc))
    {
        $trigger_websocket = true;
    }
}

// --- WW MIN ---
if (is_numeric($wwmin))
{
    $wwtext_middle = "SP,NR=85,VAL=" . $wwmin . ";";
    $wwtext_front  = "02FDD0E00100007E";
    $wwhex_nocrc   = $wwtext_front . bin2hex($wwtext_middle);
    $crc           = crcCalc($wwhex_nocrc, 1);
    $hex_crc       = strtoupper($wwhex_nocrc . $crc);
    
    if (file_put_contents($befehl_dir . "/wwmin.txt", $hex_crc))
    {
        $trigger_websocket = true;
    }
}

// --- HKR SOLL ---
if (is_numeric($hkrsoll))
{
    $wwtext_middle = "SP,NR=69,VAL=" . $hkrsoll . ";";
    $wwtext_front  = "02FDD0E00100007E";
    $wwhex_nocrc   = $wwtext_front . bin2hex($wwtext_middle);
    $crc           = crcCalc($wwhex_nocrc, 1);
    $hex_crc       = strtoupper($wwhex_nocrc . $crc);
    
    if (file_put_contents($befehl_dir . "/hkrsoll.txt", $hex_crc))
    {
        $trigger_websocket = true;
    }
}

// --- MODUS (angepasst an commands_alt.php) ---
if (mb_strlen($modus) > 0 && is_numeric($modus))
{
    $wwtext_middle = "SP,NR=13,VAL=" . $modus . ";";
    $wwtext_front  = "02FDD0E00000107E"; // Der spezielle Modus-Header
    $wwhex_nocrc   = $wwtext_front . bin2hex($wwtext_middle);
    $crc           = crcCalc($wwhex_nocrc, 1);
    $hex_crc       = strtoupper($wwhex_nocrc . "3" . $crc); // Die spezielle "3" vor der CRC
    
    if (file_put_contents($befehl_dir . "/modus.txt", $hex_crc))
    {
        $trigger_websocket = true;
    }
}

// Triggerung der websocket_neu.php im Hintergrund
if (1)//$trigger_websocket)
{
    // Mit Befehl: Kurzlauf (nur senden und diesen Wert zuruecklesen), sonst komplette Abfrage
    $modus_arg = $trigger_websocket ? " kurz" : "";
    $cmd = "/usr/bin/php " . $base_dir . "/websocket_neu.php" . $modus_arg . " > /dev/null 2>&1 &";
    exec($cmd);
    if ($fehler)
    {
        http_response_code(400);
        echo "Abgelehnt: " . implode("; ", $fehler);
    }
    else
    {
        echo "Befehl gesendet und Abfrage gestartet.";
    }
}
?>
