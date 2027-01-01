<?php
/*
    History:
    01012027    claude: Ablehnungen auf Wunsch englisch, Aufrufe von Loxone bekommen weiter den deutschen Text (cld0007)
    01012027    claude: Befehle werden abgelehnt, solange die Abfrage ausgeschaltet ist (cld0006)
    31122026    claude: Absenktemperatur (absenk, -10 bis -1) und Aufheiztemperatur (aufheiz, 1 bis 10) einstellbar (cld0005)
    31122026    claude: Warmwasser und Heizkreis Soll auch mit Kommawerten und einstelligen Werten, vorher war
                die Pruefsumme dafuer falsch (cld0004)
    31122026    claude: Heizkurve einstellbar mit kurve_warm (+18), kurve_null (0) und kurve_kalt (-15 Grad aussen) (cld0003)
    31122026    claude: Mit Befehl wird websocket_neu.php im Kurzlauf gestartet, damit die Rueckmeldung sofort kommt (cld0002)
    31122026    claude: Grenzwerte, Werte ausserhalb des erlaubten Bereichs werden mit HTTP 400 abgelehnt (cld0001)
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
$kurve_warm = (isset($_GET['kurve_warm']) ? $_GET['kurve_warm'] : ""); //cld0003
$kurve_null = (isset($_GET['kurve_null']) ? $_GET['kurve_null'] : ""); //cld0003
$kurve_kalt = (isset($_GET['kurve_kalt']) ? $_GET['kurve_kalt'] : ""); //cld0003
$absenk  = (isset($_GET['absenk'])  ? $_GET['absenk'] : "");  //cld0005
$aufheiz = (isset($_GET['aufheiz']) ? $_GET['aufheiz'] : ""); //cld0005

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

// START Grenzwerte: schuetzt die Heizung vor Tippfehlern und falschen Aufrufen //cld0001
// Bereiche stammen aus der Datenpunkt-Liste in websocket_neu.php
$grenzen =
[
    'wwmax'   => [10, 75],
    'wwmin'   => [5, 45],
    'hkrsoll' => [10, 25],
    'modus'   => [0, 7],
    // Die Pumpe liesse mehr zu, aber ueber 40 Grad Ruecklauf ist ihr eigener Hoechstwert (HKR RLT_max) //cld0003
    'kurve_warm' => [15, 40], //cld0003
    'kurve_null' => [20, 40], //cld0003
    'kurve_kalt' => [25, 40], //cld0003
    'absenk'  => [-10, -1], //cld0005
    'aufheiz' => [1, 10], //cld0005
];
$fehler = [];

// Leer bedeutet "keine Aenderung" und ist deshalb kein Fehler
function pruefe_wert($name, $wert)
{
    global $grenzen, $fehler;

    if(!is_string($wert))
    {
        $fehler[] = $name . ": ungueltiger Wert";
        return "";
    }

    $wert = trim($wert);
    if($wert === "")
    {
        return "";
    }

    $minimum = $grenzen[$name][0];
    $maximum = $grenzen[$name][1];

    // Schreibweisen wie 1e3 wuerde is_numeric erlauben, die Pumpe versteht sie aber nicht
    $muster = '/^\d+(\.\d+)?$/D';
    if($name === 'modus')
    {
        $muster = '/^\d$/D';
    }
    // Die Pumpe kennt hier nur ganze Grade //cld0005
    if($name === 'absenk' || $name === 'aufheiz')
    {
        $muster = '/^-?\d+$/D';
    }

    if(!preg_match($muster, $wert) || $wert < $minimum || $wert > $maximum)
    {
        $fehler[] = $name . ": erlaubt ist " . $minimum . " bis " . $maximum;
        return "";
    }

    return $wert;
}

$wwmax   = pruefe_wert('wwmax', $wwmax);
$wwmin   = pruefe_wert('wwmin', $wwmin);
$hkrsoll = pruefe_wert('hkrsoll', $hkrsoll);
$modus   = pruefe_wert('modus', $modus);
$kurve_warm = pruefe_wert('kurve_warm', $kurve_warm); //cld0003
$kurve_null = pruefe_wert('kurve_null', $kurve_null); //cld0003
$kurve_kalt = pruefe_wert('kurve_kalt', $kurve_kalt); //cld0003
$absenk  = pruefe_wert('absenk', $absenk);   //cld0005
$aufheiz = pruefe_wert('aufheiz', $aufheiz); //cld0005
// ENDE Grenzwerte //cld0001

// START Abfrage ausgeschaltet: sofort ablehnen, sonst wuerde der Befehl ohne Meldung verfallen //cld0006
require_once __DIR__ . "/json_hilfe.php";
if(ist_abfrage_aus())
{
    http_response_code(503);
    echo uebersetze_meldung("Abgelehnt: Die Abfrage ist in den Einstellungen ausgeschaltet."); //cld0007
    exit;
}
// ENDE Abfrage ausgeschaltet //cld0006

// --- WW MAX ---
if($wwmax !== "" && lege_befehl_ab('wwmax', 83, $wwmax)) //cld0004
{
    $trigger_websocket = true;
}

// --- WW MIN ---
if($wwmin !== "" && lege_befehl_ab('wwmin', 85, $wwmin)) //cld0004
{
    $trigger_websocket = true;
}

// --- HKR SOLL ---
if($hkrsoll !== "" && lege_befehl_ab('hkrsoll', 69, $hkrsoll)) //cld0004
{
    $trigger_websocket = true;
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

// START Heizkurve //cld0003
function lege_befehl_ab($name, $nummer, $wert)
{
    global $befehl_dir;

    // Die Laenge gehoert zur Pruefsumme. Der alte feste Kopf 02FDD0E00100007E passte nur bei zweistelligen ganzen
    // Zahlen, Werte wie 23.5 lehnt die Pumpe damit ab (ERR,CHECKSUM)
    $text = "SP,NR=" . $nummer . ",VAL=" . $wert . ";";
    $hex = "02FDD0E00000" . sprintf("%02X", strlen($text) + 1) . "7E" . bin2hex($text);
    // Einstellige Pruefsummen brauchen eine fuehrende Null, sonst ist der Befehl ungueltig
    $hex .= str_pad(crcCalc($hex, 0), 2, "0", STR_PAD_LEFT);

    return file_put_contents($befehl_dir . "/" . $name . ".txt", strtoupper($hex)) !== false;
}

$weitere_befehle =
[
    'kurve_warm' => [80, $kurve_warm],
    'kurve_null' => [81, $kurve_null],
    'kurve_kalt' => [82, $kurve_kalt],
    'aufheiz' => [71, $aufheiz], //cld0005
    'absenk'  => [72, $absenk],  //cld0005
];
foreach($weitere_befehle as $name => $befehl)
{
    if($befehl[1] !== "" && lege_befehl_ab($name, $befehl[0], $befehl[1]))
    {
        $trigger_websocket = true;
    }
}
// ENDE Heizkurve //cld0003

// Triggerung der websocket_neu.php im Hintergrund
if (1)//$trigger_websocket)
{
    // START Kurzlauf: ohne Befehl bleibt es bei der kompletten Abfrage //cld0002
    $lauf_art = "";
    if($trigger_websocket)
    {
        $lauf_art = " kurz";
    }
    $cmd = "/usr/bin/php " . $base_dir . "/websocket_neu.php" . $lauf_art . " > /dev/null 2>&1 &";
    // ENDE Kurzlauf //cld0002
    exec($cmd);
    // START Rueckmeldung: abgelehnte Werte sichtbar machen //cld0001
    if($fehler)
    {
        http_response_code(400);
        echo htmlspecialchars(uebersetze_meldung("Abgelehnt: " . implode("; ", $fehler)), ENT_QUOTES, 'UTF-8'); //cld0007
    }
    else
    {
        echo "Befehl gesendet und Abfrage gestartet.";
    }
    // ENDE Rueckmeldung //cld0001
}
?>
