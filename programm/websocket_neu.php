<?php
/**
 * Heliotherm Komplett-Steuerung (CLI Version)
 * Features: Retry-Logik, Multi-Command-Handling, 100ms Delay, Lock-Sperre
 * Formatierung: Allman-Stil
 21012026 websocket Programm nun vollständig in php kein scripting mehr, also kann es überall ausgeführt werden! /Programmaufruf alle 5min geändert, da die Befehle sowieso sofort getriggert werden.
 
 //Hex Datenpunkte
                                        //4d502c4e523d303b  = hex von MP,NR=0; !!!!!!!!!!!!!
        read_array.push('02FDD0E00000097E4D502C4E523D303BE5'); //MP,NR=0; Temperatur Aussen / (Float -20/40), NAME=Temp. Aussen
        read_array.push('02FDD0E00000097E4D502C4E523D323BE3'); //MP,NR=2; Temperatur Brauchwasser (Float 0/70), NAME=Temp. Brauchwasser
        read_array.push('02FDD0E00000097E4D502C4E523D333BE0'); //MP,NR=3; Temperatur Vorlauf (Float 0/70), NAME=Temp. Vorlauf
        read_array.push('02FDD0E00000097E4D502C4E523D343BE9'); //MP,NR=4; Temperatur Ruecklauf (Float 0/70), NAME=Temp. Ruecklauf
        read_array.push('02FDD0E00000097E4D502C4E523D363BEF'); //MP,NR=6; Temperatur Energiequelle Eintritt (Float -20/30), NAME=Temp. EQ_Eintritt
        read_array.push('02FDD0E00000097E4D502C4E523D373BEC'); //MP,NR=7; Temperatur Energiequelle Austritt (Float -20/30), NAME=Temp. EQ_Austritt
        read_array.push('02FDD0E00000097E4D502C4E523D393BFE'); //MP,NR=9; Temperatur Sauggas (Float -20/30), NAME=Temp. Sauggas
        read_array.push('02FDD0E000000A7E4D502C4E523D31313BB0'); //MP,NR=11; Temperatur Frischwasser Istwert (Float -0/70), NAME=Temp. Frischwasser_Istwert
        read_array.push('02FDD0E000000A7E4D502C4E523D31323BB5'); //MP,NR=12; Temperatur Verdampfung (Float -50/30), NAME=Temp. Verdampfung
        read_array.push('02FDD0E000000A7E4D502C4E523D31333BB6'); //MP,NR=13; Temperatur Kondensation (Float -50/60), NAME=Temp. Kondensation
        read_array.push('02FDD0E000000A7E4D502C4E523D32303BB6'); //MP,NR=20; Niederdruck (bar) (Float 0/18), NAME=Niederdruck (bar)
        read_array.push('02FDD0E000000A7E4D502C4E523D32313BB5'); //MP,NR=21; Hochdruck (bar) (Float 0/40), NAME=Hochdruck (bar)
        read_array.push('02FDD0E000000A7E4D502C4E523D32323BB0'); //MP,NR=22; Status Heizkreispumpe (Bool 0/1), NAME=Heizkreispumpe
        read_array.push('02FDD0E000000A7E4D502C4E523D32343BBA'); //MP,NR=24; Status Energiequelle Pumpe (Ventilator) (Bool 0/1), NAME=EQ Pumpe (Ventilator)
        read_array.push('02FDD0E000000A7E4D502C4E523D32353BB9'); //MP,NR=25; Status Warmwasservorrang (Bool 0/1), NAME=Warmwasservorrang
        read_array.push('02FDD0E000000A7E53502C4E523D33313BB6'); //MP,NR=31; Status Stoerung (Bool 0/1), NAME=Stoerung
        read_array.push('02FDD0E000000A7E4D502C4E523D35303BBF'); //MP,NR=50; Status Frischwasserpumpe (Int 0/100), NAME=Frischwasserpumpe
        read_array.push('02FDD0E000000A7E4D502C4E523D35323BB9'); // MP,NR=52; Energiezaehlung Heizung Energieoutput (kWh) (0/12157522), NAME=WMZ_Heizung (kWh)
        read_array.push('02FDD0E000000A7E4D502C4E523D35333BBA'); // MP,NR=53; Energiezaehlung Heizung Energieinput (kWh) (0/12157522), NAME=Stromz_Heizung (kWh)
        read_array.push('02FDD0E000000A7E4D502C4E523D35343BB3'); // MP,NR=54; Energiezaehlung Warmwasser Energieoutput (0/12157522), NAME=WMZ_Brauchwasser (kWh)
        read_array.push('02FDD0E000000A7E4D502C4E523D35353BB0'); // MP,NR=55; Energiezaehlung Warmwasser Energieinput (kWh) (0/12157522), NAME=Stromz_Brauchwasser (kWh)
        read_array.push('02FDD0E000000A7E4D502C4E523D35363BB5'); //MP,NR=56; Verdichter Anforderung (Int 0/5), NAME=Verdichteranforderung // 2=Heizen
        read_array.push('02FDD0E000000A7E4D502C4E523D35373BB6'); //MP,NR=57; Heizkreis Sollwert (Float 0/50), NAME=HKR_Sollwert
        //read_array.push('02FDD0E000000A7E4D502C4E523D37353BB6');//MP,NR=75; Energiezaehlung Gesamt Energieinput (kWh) (0/141006544), NAME=Stromz_Gesamt (kWh)
        //read_array.push('02FDD0E000000A7E4D502C4E523D37363BB3');//MP,NR=76; Spannung L1-N (0/250), NAME=Volt L1-N
        //read_array.push('02FDD0E000000A7E4D502C4E523D37373BB0');//MP,NR=77; Spannung L2-N (0/250), NAME=Volt L2-N
        //read_array.push('02FDD0E000000A7E4D502C4E523D37383BA1');//MP,NR=78; Spannung L3-N (0/250), NAME=Volt L3-N
        //read_array.push('02FDD0E000000A7E4D502C4E523D37393BA2');//MP,NR=79; Strom L1 (0/100), NAME=Strom L1
        //read_array.push('02FDD0E000000A7E4D502C4E523D38303BA8');//MP,NR=80; Strom L2 (0/100), NAME=Strom L2
        //read_array.push('02FDD0E000000A7E4D502C4E523D38313BAB');//MP,NR=81; Strom L3 (0/100), NAME=Strom L3
        //read_array.push('02FDD0E000000A7E4D502C4E523D38323BAE');//MP,NR=83; Netzfrequenz (0/60), NAME=Netzfrequenz
        //read_array.push('02FDD0E000000A7E4D502C4E523D38333BAD');//MP,NR=83; Waermemengenzaehler Aufnahmeleistung (0/141006544), NAME=Stromz_Leistung (W)
        //read_array.push('02FDD0E000000A7E4D502C4E523D38343BA4');//MP,NR=84; Energiezaehlung Gesamt Energieoutput (kWh) (0/141006544), NAME=WMZ_Gesamt (kWh)
        //read_array.push('02FDD0E000000A7E4D502C4E523D38353BA7');//MP,NR=85; Waermemengenzaehler Durchfluss (l/h) (0/1000000000), NAME=WMZ_Durchfluss
        //read_array.push('02FDD0E000000A7E4D502C4E523D38363BA2');//MP,NR=86; Waermemengenzaehler Temperatur Eintritt (0/100), NAME=WMZ_Temp. Ein.
        //read_array.push('02FDD0E000000A7E4D502C4E523D38373BA1');//MP,NR=87; Waermemengenzaehler Temperatur Austritt (0/100), NAME=WMZ_Temp. Aus.
        //read_array.push('02FDD0E000000A7E4D502C4E523D38383BB0');//MP,NR=88; Waermemengenzaehler Temperatur Differenz (0/70), NAME=WMZ_Leistung2 (W)
        //read_array.push('02FDD0E000000A7E4D502C4E523D38393BB3');//MP,NR=89; Waermemengenzaehler Abgegebene Leistung (kWh) (0/141006544), NAME=WMZ_Leistung (kW)
        //read_array.push('02FDD0E000000A7E4D502C4E523D39323BAD');//MP,NR=92; Waermemengenzaehler COP, NAME=COP   
            
        //BekannteSP-Nummern
        //read_array.push('02FDD0E000000A7E53502C4E523D393BDC'); //SP,NR=9; Software Version //Funktioniert nicht da stürzt der Socket ab!!!!
        read_array.push('02FDD0E000000A7E53502C4E523D31303B91'); //SP,NR=10; Verdichter Status (Int 0/10), NAME=Verdichter_Status // 6=Vorregelzeit, 8=Verdichter laeuft
        read_array.push('02FDD0E000000A7E53502C4E523D31313B92'); //SP,NR=11; Verdichter laueft seit (Int 10/100000), NAME=Verdichter laeuft seit
        read_array.push('02FDD0E000000A7E53502C4E523D31333B94'); //SP,NR=13; Betriebsart (Int 0/7), NAME=Betriebsart // 0=Aus, 1=Automatik, 2=Kuehlen, 3=Sommer, 4=Dauerbetrieb, 5=Absenkung, 6=Urlaub, 7= Party, 8=Ausheizen, 9=EVU-Sperre, 10=Hauptschalter
        read_array.push('02FDD0E000000A7E53502C4E523D36393B83'); //SP,NR=69; Heizkreis Solltemperatur Raum (Float 10/25), NAME=HKR Soll_Raum
        read_array.push('02FDD0E000000A7E53502C4E523D37313B98'); //SP,NR=71; Heizkreis Aufheiztemperatur (K) (Int 1/10), NAME=HKR Aufheiztemp. (K)
        read_array.push('02FDD0E000000A7E53502C4E523D37323B9D'); //SP,NR=72; Heizkreis Absenktemperatur (K) (Int -10/-1), NAME=HKR Absenktemp. (K)
        read_array.push('02FDD0E000000A7E53502C4E523D37363B91'); //SP,NR=76; Heizkreis Heizgrenze (Int 0/45), NAME=HKR Heizgrenze
        read_array.push('02FDD0E000000A7E53502C4E523D38303B8A'); //SP,NR=80; Heizkreis Ruecklauftemperatur Soll oHG (Heizkurve) (Float 15/40), NAME=HKR RLT Soll_oHG (Heizkurve)
        read_array.push('02FDD0E000000A7E53502C4E523D38313B89'); //SP,NR=81; Heizkreis Ruecklauftemperatur Soll 0° (Heizkurve) (Float 20/50), NAME=HKR RLT Soll_0 (Heizkurve)
        read_array.push('02FDD0E000000A7E53502C4E523D38323B8C'); //SP,NR=82; Heizkreis Ruecklauftemperatur Soll uHG (Heizkurve) (Float 25/60), NAME=HKR RLT Soll_uHG (Heizkurve)
        read_array.push('02FDD0E000000A7E53502C4E523D38333B8F'); //SP,NR=83; Warmwasser Normaltemperatur (Int 10/75), NAME=WW Normaltemp.
        read_array.push('02FDD0E000000A7E53502C4E523D38353B85'); //SP,NR=85; Warmwasser Minimaltemperatur (Int 5/45), NAME=WW Minimaltemp.
        read_array.push('02FDD0E000000B7E53502C4E523D3137313BC8'); //SP,NR=171; BetriebsstundenVerdichterWarmwasser
        read_array.push('02FDD0E000000B7E53502C4E523D3137323BCD'); //SP,NR=172; BetriebsstundenVerdichterHKR
        read_array.push('02FDD0E000000B7E53502C4E523D3137333BCE'); //SP,NR=173; BetriebsstundenVerdichterGesamt
        read_array.push('02FDD0E000000B7E53502C4E523D3232323BC7'); //SP,NR=222; MKR2 Aktiviert (Int 0/2), NAME=MKR2 Aktiviert
        read_array.push('02FDD0E000000B7E53502C4E523D3236333BC8'); //SP,NR=263; Energiezaehler (Int 0/2), NAME=Energiezaehler
        
        read_array.push('02FDD0E00000067E4C4F55543B92'); //logout
        
     /*   
    // MP Data
                                                                                    // MP   1 Temperatur Aussen verzoegert / (Float -20/40)
                                                                                    // MP   8 Temperatur Verdichterfuss (Float -20/70)
                                                                                    // MP  14 Temperatur KM Unterkuehlung (Float 0/60)
                                                                                    // MP  15 Temperatur Heissgas (Float 0/150)
                                                                                    // MP  26 Status Carterheizung (Bool 0/1)
                                                                                    // MP  29 Status Zirkulationspumpe Warmwasser (Bool 0/1)
                                                                                    // MP  30 Status Verdichter (Bool 0/1)
                                                                                    // MP  32 Status Vierwegeventil Luft (Bool 0/1)
                                                                                    // MP  33 Status Hochdruckschalter (Bool 0/1)
                                                                                    // MP  34 Status Energiequelle Motorschutz (Bool 0/1)
                                                                                    // MP  36 Status Hauptschalter (Bool 0/1)
                                                                                    // MP  38 Status Frischwasserstation Stroemungsschalter (Bool 0/1)
                                                                                    // MP  39 Status Energiequelle Druckwaechter (Bool 0/1)
                                                                                    // MP  47 AO1 HKP (0/100)
                                                                                    // MP  48 AO2 Energiequelle (0/100)
                                                                                    // MP  49 Anforderung 2. Stufe (0/100)
                                                                                    // MP  51 Expansionsventil (0/100)
    
    // SP Data
                                                                                    // SP   0 Language (Int 0/4)
                                                                                    // SP   1 TBF_BIT (Bool 0/1)
                                                                                    // SP   2 Rueckruferlaubnis (Bool 0/1)
                                                                                    // SP  14 Entstoerung
                                                                                    // SP  84 Warmwasser Normaltemperatur Hysterese  (Int 1/10)
                                                                                    // SP  86 Warmwasser Minimaltemperatur Hysterese (Int 1/10)
                                                                                    // SP 153 Betriebstundenzaehler Heizkreispumpe Betriebsstunden (Int 0/100000)
                                                                                    // SP 155 Betriebstundenzaehler Heizkreispumpe Schaltzyklen  (Int 0/100000)
                                                                                    // SP 162 Betriebstundenzaehler Energiequellenpumpe Betriebsstunden (Int 0/100000)
                                                                                    // SP 164 Betriebstundenzaehler Energiequellenpumpe Schaltzyklen (Int 0/100000)
                                                                                    // SP 165 Betriebstundenzaehler Frischwasserpumpe Betriebsstunden (Int 0/100000)
                                                                                    // SP 167 Betriebstundenzaehler Frischwasserpumpe Schaltzyklen (Int 0/100000)
                                                                                    // SP 168 Betriebstundenzaehler Zirkulationspumpe Betriebsstunden (Int 0/100000)
                                                                                    // SP 170 Betriebstundenzaehler Zirkulationspumpe Schaltzyklen (Int 0/100000)
    */


date_default_timezone_set('Europe/Berlin');

// --- Konfiguration ---
$websocketip = "waermepumpe.local";
$websockport = "4001";
$loxurl      = "loxone.local";
$loxurlport  = "1245";
$base_dir    = __DIR__;
$max_retries = 3; 
$delay_us    = 100000; // 100ms (Stabilster Wert für serielle Kommunikation)

// --- 0. Instanz-Check (Locking) ---
$lock_file = $base_dir . "/script.lock";
$f_lock = fopen($lock_file, "w+");

if (!flock($f_lock, LOCK_EX | LOCK_NB))
{
    exit("Abbruch: Script laeuft bereits.\n");
}

// --- 1. Befehls-Logik (Alle wartenden Befehle laden) ---
$befehl_dir = $base_dir . "/befehle";
$commands_to_send = [];

if (file_exists($befehl_dir . "/wwmax.txt"))
{
    $commands_to_send[] = trim(file_get_contents($befehl_dir . "/wwmax.txt"));
    unlink($befehl_dir . "/wwmax.txt");
}
if (file_exists($befehl_dir . "/wwmin.txt"))
{
    $commands_to_send[] = trim(file_get_contents($befehl_dir . "/wwmin.txt"));
    unlink($befehl_dir . "/wwmin.txt");
}
if (file_exists($befehl_dir . "/hkrsoll.txt"))
{
    $commands_to_send[] = trim(file_get_contents($befehl_dir . "/hkrsoll.txt"));
    unlink($befehl_dir . "/hkrsoll.txt");
}
if (file_exists($befehl_dir . "/modus.txt"))
{
    $commands_to_send[] = trim(file_get_contents($befehl_dir . "/modus.txt"));
    unlink($befehl_dir . "/modus.txt");
}

file_put_contents($base_dir . "/alive.txt", "hallo");

// --- 2. Abfrage-Array aufbauen ---
$read_array = [];
$read_array[] = '02FDD0E00000057E4C494E3B4C'; // LOGIN
$read_array[] = '02FDD0E00000057E5249443B70'; // RID

// Befehle einreihen mit Pause-Marker
if (!empty($commands_to_send))
{
    foreach ($commands_to_send as $cmd)
    {
        $read_array[] = $cmd;
        $read_array[] = "PAUSE_1SEC"; 
    }
}

// Standard-Abfragen
$abfragen = [
    '02FDD0E00000097E4D502C4E523D303BE5', '02FDD0E00000097E4D502C4E523D323BE3',
    '02FDD0E00000097E4D502C4E523D333BE0', '02FDD0E00000097E4D502C4E523D343BE9',
    '02FDD0E00000097E4D502C4E523D363BEF', '02FDD0E00000097E4D502C4E523D373BEC',
    '02FDD0E00000097E4D502C4E523D393BFE', '02FDD0E000000A7E4D502C4E523D31313BB0',
    '02FDD0E000000A7E4D502C4E523D31323BB5', '02FDD0E000000A7E4D502C4E523D31333BB6',
    '02FDD0E000000A7E4D502C4E523D32303BB6', '02FDD0E000000A7E4D502C4E523D32313BB5',
    '02FDD0E000000A7E4D502C4E523D32323BB0', '02FDD0E000000A7E4D502C4E523D32343BBA',
    '02FDD0E000000A7E4D502C4E523D32353BB9', '02FDD0E000000A7E53502C4E523D33313BB6',
    '02FDD0E000000A7E4D502C4E523D35303BBF', '02FDD0E000000A7E4D502C4E523D35323BB9',
    '02FDD0E000000A7E4D502C4E523D35333BBA', '02FDD0E000000A7E4D502C4E523D35343BB3',
    '02FDD0E000000A7E4D502C4E523D35353BB0', '02FDD0E000000A7E4D502C4E523D35363BB5',
    '02FDD0E000000A7E4D502C4E523D35373BB6', '02FDD0E000000A7E53502C4E523D31303B91',
    '02FDD0E000000A7E53502C4E523D31313B92', '02FDD0E000000A7E53502C4E523D31333B94',
    '02FDD0E000000A7E53502C4E523D36393B83', '02FDD0E000000A7E53502C4E523D37313B98',
    '02FDD0E000000A7E53502C4E523D37323B9D', '02FDD0E000000A7E53502C4E523D37363B91',
    '02FDD0E000000A7E53502C4E523D38303B8A', '02FDD0E000000A7E53502C4E523D38313B89',
    '02FDD0E000000A7E53502C4E523D38323B8C', '02FDD0E000000A7E53502C4E523D38333B8F',
    '02FDD0E000000A7E53502C4E523D38353B85', '02FDD0E000000B7E53502C4E523D3137313BC8',
    '02FDD0E000000B7E53502C4E523D3137323BCD', '02FDD0E000000B7E53502C4E523D3137333BCE',
    '02FDD0E000000B7E53502C4E523D3232323BC7', '02FDD0E000000B7E53502C4E523D3236333BC8'
];
$read_array = array_merge($read_array, $abfragen);
$read_array[] = '02FDD0E00000067E4C4F55543B92'; // LOGOUT

// --- 3. WebSocket Funktionen ---
function ws_send_frame($sp, $data)
{
    if (!is_resource($sp)) return false;
    $len = strlen($data);
    $frame = chr(0x82); 
    if ($len <= 125) $frame .= chr($len | 0x80);
    elseif ($len <= 65535) $frame .= chr(126 | 0x80) . pack("n", $len);
    else $frame .= chr(127 | 0x80) . pack("J", $len);
    $mask = openssl_random_pseudo_bytes(4);
    $frame .= $mask;
    for ($i = 0; $i < $len; $i++) $frame .= $data[$i] ^ $mask[$i % 4];
    return @fwrite($sp, $frame);
}

function ws_receive_frame($sp)
{
    if (!is_resource($sp)) return false;
    $header = @fread($sp, 2);
    if (!$header || strlen($header) < 2) return false;
    $len = ord($header[1]) & 0x7F;
    if ($len === 126)
    {
        $d = fread($sp, 2);
        if (!$d) return false;
        $len = unpack("n", $d)[1];
    }
    elseif ($len === 127)
    {
        $d = fread($sp, 8);
        if (!$d) return false;
        $len = unpack("J", $d)[1];
    }
    return fread($sp, $len);
}

// --- 4. Ablauf mit Retry-Logik & Zeitmessung ---
$start_time = microtime(true);
echo "Start: " . date("H:i:s") . "\n";

$attempt = 0;
$success = false;
$received_hex_codes = [];
$total_timeouts = 0;

while ($attempt < $max_retries && !$success)
{
    $attempt++;
    if ($attempt > 1) echo "Retry-Versuch $attempt...\n";
    
    $sp = @fsockopen($websocketip, $websockport, $errno, $errstr, 5);
    
    if ($sp)
    {
        stream_set_timeout($sp, 5);
        $key = base64_encode(openssl_random_pseudo_bytes(16));
        $handshake = "GET / HTTP/1.1\r\nHost: $websocketip\r\nUpgrade: websocket\r\nConnection: Upgrade\r\nSec-WebSocket-Key: $key\r\nSec-WebSocket-Version: 13\r\n\r\n";
        fwrite($sp, $handshake);
        fread($sp, 1024);

        $temp_codes = [];
        $loop_error = false;
        
        foreach ($read_array as $hex)
        {
            if ($hex === "PAUSE_1SEC")
            {
                echo "Pause fuer Speicherung...\n";
                sleep(1);
                continue;
            }

            $hex = preg_replace('/\s+/', '', $hex);
            if (ws_send_frame($sp, hex2bin($hex)) === false)
            {
                echo "Socket Error bei: $hex\n";
                $loop_error = true;
                break;
            }
            usleep($delay_us); 
            $res = ws_receive_frame($sp);
            if ($res)
            {
                $temp_codes[] = bin2hex($res);
            }
            else
            {
                $total_timeouts++;
            }
        }
        
        fclose($sp);
        
        if (!$loop_error && count($temp_codes) > 0)
        {
            $received_hex_codes = $temp_codes;
            $success = true;
        }
    }
    
    if (!$success && $attempt < $max_retries) sleep(1);
}

// --- 5. Datenaufbereitung & Versand ---
if ($success)
{
    $endwert = "";
    foreach ($received_hex_codes as $hex_line)
    {
        $bin_data = hex2bin($hex_line);
        if (!$bin_data) continue;
        $parts = explode(",", $bin_data);
        $name = $value = "";
        foreach ($parts as $temp)
        {
            if (str_contains($temp, "NAME=")) $name = mb_substr($temp, strpos($temp, "NAME=") + 5);
            if (str_contains($temp, "VAL="))  $value = mb_substr($temp, strpos($temp, "VAL=") + 4);
        }
        if ($name !== "")
        {
            $value = preg_replace('/[^0-9\.\-]/', '', $value);
            if (is_numeric($value)) $endwert .= "\"$name\":$value,";
        }
    }

    if ($endwert !== "")
    {
        $loxzeit = time() - strtotime("2009-01-01 00:00:00");
        $json = "{" . trim($endwert, ",") . ",\"letzte_aktualisierung\":$loxzeit}";
        
        echo "\n#########\n" . $json . "\n########\n";
        
        $sock = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
        if ($sock)
        {
            socket_sendto($sock, $json, strlen($json), 0, $loxurl, $loxurlport);
            socket_close($sock);
            echo "Daten an Loxone gesendet.\n";
            
            // ... nach dem Senden an Loxone ...
            file_put_contents($base_dir . "/live_data.json", $json);
        }
    }
}

$duration = round(microtime(true) - $start_time, 2);
echo "\n--- STATISTIK ---\n";
echo "Dauer: " . $duration . " Sek.\n";
echo "Antworten erhalten: " . count($received_hex_codes) . " / " . (count($read_array) - (count($commands_to_send) * 1)) . "\n";
echo "Timeouts: " . $total_timeouts . "\n";
echo "-----------------\n";

flock($f_lock, LOCK_UN);
fclose($f_lock);
unlink($lock_file);
?>
