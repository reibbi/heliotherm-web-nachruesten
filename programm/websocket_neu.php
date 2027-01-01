<?php
/**
 * Heliotherm Komplett-Steuerung (CLI Version)
 * Features: Retry-Logik, Multi-Command-Handling, 100ms Delay, Lock-Sperre
 * Formatierung: Allman-Stil
 History:
 01012027    claude: Ohne Adresse der Waermepumpe gleich beenden, ohne Adresse fuer UDP nichts versenden (cld0022)
 01012027    claude: Leistung und Stromzaehler der Waermepumpe mitlesen, auf Wunsch statt Shelly fuer den COP (cld0021)
 01012027    claude: Modell vom Shelly kommt aus den Einstellungen (cld0020)
 01012027    claude: Ist die Abfrage in den Einstellungen ausgeschaltet, endet das Programm sofort, nur der Testlauf geht (cld0019)
 01012027    claude: Messung fuer den Durchfluss, wenn sie auf der Website gestartet wurde (cld0018)
 01012027    claude: Durchfluss kommt auch aus den Einstellungen der Website (cld0017)
 01012027    claude: Testlauf "php websocket_neu.php test ADRESSE PORT" prueft die Verbindung, liest nur die Aussentemperatur (cld0016)
 01012027    claude: Adressen und Ports kommen aus verbindung.json, einstellbar auf der Website (cld0015)
 31122026    claude: Durchfluss des Heizkreises oben einstellbar, damit wird die Waerme berechnet (cld0014)
 31122026    claude: Verlauf von Aussentemperatur, Warmwasser und Leistung mitschreiben (cld0013)
 31122026    claude: Strom vom Shelly und Waerme fuer den COP mitschreiben, Adresse oben einstellbar (cld0012)
 31122026    claude: Zeitprogramme der Pumpe lesen (stuendlich) und schreiben, Befehle fuer Absenk- und Aufheiztemperatur (cld0011)
 31122026    claude: Befehle fuer die drei Punkte der Heizkurve (cld0010)
 31122026    claude: Pumpenuhr wird einmal am Tag geprueft und nur bei mehr als 2 Minuten Abweichung gestellt (cld0009)
 31122026    claude: Weitere Werte der Pumpe fuer die Website (details.json) und fuer Loxone in eigenen UDP-Paketen (cld0008)
 31122026    claude: Messwerte werden mit MR gesammelt statt einzeln gelesen, dadurch ist die Abfrage kuerzer (cld0007)
 31122026    claude: Auch der Kurzlauf sendet letzte_aktualisierung an Loxone mit (cld0006)
 31122026    claude: Zeitstempel letzte_aktualisierung stimmt jetzt auch in der Sommerzeit, vorher 1 Stunde zu frueh (cld0005)
 31122026    claude: Sperrdatei bleibt liegen und gestartete Laeufe warten kurz, damit nie zwei Verbindungen zur Pumpe offen sind (cld0004)
 31122026    claude: Kurzlauf "php websocket_neu.php kurz" sendet nur wartende Befehle, liest nur diese Werte zurueck
             und meldet sie mit Befehl_OK sofort an Loxone. Eine laufende Abfrage schiebt neue Befehle ein (cld0003)
 31122026    claude: Befehle werden erst nach einer Antwort der Pumpe geloescht und verfallen nach 15 Minuten (cld0002)
 31122026    claude: Abfrage der Stoerung korrigiert, MP statt SP (cld0001)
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
        read_array.push('02FDD0E000000A7E4D502C4E523D33313BB6'); //MP,NR=31; Status Stoerung (Bool 0/1), NAME=Stoerung //cld0001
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
// START Adressen und Ports: auf der Website einstellbar, der Standard steht in json_hilfe.php //cld0015
require_once __DIR__ . "/json_hilfe.php";
$verbindung  = lies_verbindung(__DIR__ . "/verbindung.json");
$websocketip = $verbindung['pumpe_adresse'];
$websockport = $verbindung['pumpe_port'];
$loxurl      = $verbindung['loxone_adresse'];
$loxurlport  = $verbindung['loxone_port'];
$shelly_adresse  = $verbindung['shelly_adresse']; // leer = kein COP //cld0012
// ENDE Adressen und Ports //cld0015
$warmwasser_watt = 600; // Startwert fuer die Leistung der Warmwasser-Waermepumpe, wird im Betrieb genauer gelernt //cld0012
$durchfluss = (int)$verbindung['durchfluss']; // Liter pro Stunde im Heizkreis, 0 = Waermezaehler der Pumpe //cld0014 //cld0017
$base_dir    = __DIR__;
$max_retries = 3; 
$delay_us    = 100000; // 100ms (Stabilster Wert für serielle Kommunikation)
$befehl_max_alter = 900; // Sekunden: damit nicht Stunden spaeter ein alter Befehl etwas umschaltet //cld0002
$kurzlauf    = (isset($argv[1]) && $argv[1] === "kurz"); //cld0003
// START Testlauf mit den Adressen aus dem Aufruf, sie sind vielleicht noch nicht gespeichert //cld0016
$testlauf    = (isset($argv[1], $argv[2], $argv[3]) && $argv[1] === "test");
if($testlauf)
{
    $websocketip = $argv[2];
    $websockport = $argv[3];
}
// ENDE Testlauf //cld0016
// Nichts an die Waermepumpe, nichts an Loxone und nichts mitschreiben //cld0019
if($verbindung['abfrage'] === "aus" && !$testlauf)
{
    exit(0);
}

// Frisch installiert und noch nicht eingestellt //cld0022
if($websocketip === "")
{
    exit(0);
}

// --- 0. Instanz-Check (Locking) ---
// START Sperre: die Datei bleibt liegen, sonst koennten zwei Laeufe gleichzeitig starten //cld0004
$f_lock = fopen($base_dir . "/script.lock", "c");
if(!$f_lock)
{
    exit("Abbruch: Sperrdatei nicht beschreibbar.\n");
}

// Der Kurzlauf wartet laenger, damit kein Befehl bis zum naechsten Cronlauf liegen bleibt
$wartezeit = 5;
if($kurzlauf)
{
    $wartezeit = 30;
}

$warte_bis = microtime(true) + $wartezeit;
while(!flock($f_lock, LOCK_EX | LOCK_NB))
{
    if(microtime(true) > $warte_bis)
    {
        exit("Abbruch: Script laeuft bereits.\n");
    }
    usleep(100000);
}
// ENDE Sperre //cld0004

// --- 1. Befehls-Logik ---
$befehl_dir = $base_dir . "/befehle";
$befehl_fehler = false; // true: ein Befehl wurde gesendet, aber nicht beantwortet //cld0003

// START Befehle laden und erst nach dem Senden loeschen //cld0002
// Rueckgabe: Dateiname => Hex-Befehl
function lade_befehle()
{
    global $befehl_dir, $befehl_max_alter;
    $befehle = [];
    clearstatcache();

    $dateien = ["wwmax.txt", "wwmin.txt", "hkrsoll.txt", "modus.txt", "kurve_warm.txt", "kurve_null.txt", "kurve_kalt.txt"]; //cld0010
    $dateien = array_merge($dateien, ["absenk.txt", "aufheiz.txt"]); //cld0011
    foreach($dateien as $datei) //cld0010
    {
        $pfad = $befehl_dir . "/" . $datei;
        if(!file_exists($pfad))
        {
            continue;
        }

        // Leere Datei wird evtl. gerade geschrieben, der naechste Durchgang holt sie
        $hex = preg_replace('/\s+/', '', file_get_contents($pfad));
        if($hex === "")
        {
            continue;
        }

        if(!ctype_xdigit($hex) || strlen($hex) % 2 !== 0)
        {
            echo "Ungueltiger Befehl verworfen: $datei\n";
            unlink($pfad);
            continue;
        }

        if(time() - filemtime($pfad) > $befehl_max_alter)
        {
            echo "Befehl zu alt, verworfen: $datei\n";
            unlink($pfad);
            continue;
        }

        $befehle[$datei] = $hex;
    }

    return $befehle;
}

// Wurde inzwischen ein neuer Wert abgelegt, bleibt die Datei stehen
function befehl_erledigt($datei, $hex)
{
    global $befehl_dir;
    $pfad = $befehl_dir . "/" . $datei;

    if(file_exists($pfad) && preg_replace('/\s+/', '', file_get_contents($pfad)) === $hex)
    {
        unlink($pfad);
    }
}
// ENDE Befehle laden und erst nach dem Senden loeschen //cld0002

// START Loxone-Zeit //cld0005
// Loxone zaehlt Sekunden seit 1.1.2009 in Ortszeit, daher Zeitzone samt Sommerzeit dazurechnen
function hole_loxone_zeit()
{
    $jetzt = time();
    return $jetzt + (int)date('Z', $jetzt) - gmmktime(0, 0, 0, 1, 1, 2009);
}
// ENDE Loxone-Zeit //cld0005

// START Kurzlauf-Funktionen //cld0003
// Name und Wert aus einer Antwort der Pumpe holen, null wenn keine Zahl enthalten ist
function zerlege_antwort($antwort)
{
    $name = "";
    $wert = "";

    foreach(explode(",", $antwort) as $teil)
    {
        if(str_contains($teil, "NAME="))
        {
            $name = mb_substr($teil, strpos($teil, "NAME=") + 5);
        }
        if(str_contains($teil, "VAL="))
        {
            $wert = mb_substr($teil, strpos($teil, "VAL=") + 4);
        }
    }

    $wert = preg_replace('/[^0-9\.\-]/', '', $wert);
    if($name === "" || !is_numeric($wert))
    {
        return null;
    }

    return ['name' => $name, 'wert' => $wert];
}

function sende_loxone($json)
{
    global $loxurl, $loxurlport;

    if($loxurl === "") //cld0022
    {
        return;
    }

    $sock = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
    if(!$sock)
    {
        return;
    }

    socket_sendto($sock, $json, strlen($json), 0, $loxurl, (int)$loxurlport);
    socket_close($sock);
    echo "An Loxone gesendet: $json\n";
}

// Einen Wert in live_data.json austauschen, damit die Website ihn sofort zeigt
function ersetze_live_wert($name, $wert)
{
    global $base_dir;
    $pfad = $base_dir . "/live_data.json";

    if(!file_exists($pfad))
    {
        return;
    }

    // Nur den Text tauschen: json_encode wuerde Zahlen wie 43.60 anders schreiben
    $json_alt = file_get_contents($pfad);
    $suche    = '/("' . preg_quote($name, '/') . '":)[-0-9.]+/';
    $json_neu = preg_replace($suche, '${1}' . $wert, $json_alt, 1);

    if($json_neu && $json_neu !== $json_alt)
    {
        file_put_contents($pfad, $json_neu);
    }
}

// START Anfrage bauen //cld0007
// Aus Text wie "SP,NR=83;" den fertigen Befehl mit Laenge und Pruefsumme machen
function baue_anfrage($text)
{
    $anfrage    = hex2bin("02FDD0E00000") . chr(strlen($text) + 1) . "~" . $text;
    $pruefsumme = 0;

    foreach(str_split($anfrage) as $zeichen)
    {
        $pruefsumme ^= ord($zeichen);
        $pruefsumme ^= (ord($zeichen) << 1) & 0xFF;
    }

    return $anfrage . chr($pruefsumme);
}
// ENDE Anfrage bauen //cld0007

// Genau einen Datenpunkt lesen ($typ ist SP oder MP).
// Rueckgabe: null wenn keine passende Antwort kommt, false bei Verbindungsfehler.
// $antworten sammelt alles Empfangene, auch verspaetete Antworten auf fruehere Abfragen.
function lese_einzelwert($sp, $typ, $nummer, &$antworten) //cld0007
{
    global $delay_us;

    if(ws_send_frame($sp, baue_anfrage($typ . ",NR=" . $nummer . ";")) === false) //cld0007
    {
        return false;
    }
    usleep($delay_us);

    for($versuch = 0; $versuch < 4; $versuch++)
    {
        $antwort = ws_receive_frame($sp);
        if(!$antwort)
        {
            return null;
        }

        $antworten[] = bin2hex($antwort);
        if(preg_match('/' . $typ . ',NR=' . $nummer . '[,;]/', $antwort)) //cld0007
        {
            return zerlege_antwort($antwort);
        }

        // Unbekannte Nummer: nicht auf weitere Antworten warten //cld0007
        if(str_contains($antwort, "ERR,"))
        {
            return null;
        }
    }

    return null;
}

// START Mehrere Messwerte auf einmal lesen //cld0007
// $namen: Nummer => Name. Rueckgabe: Name => Wert, false bei Verbindungsfehler
function lese_messwerte($sp, $namen)
{
    global $delay_us;
    $gelesen = [];

    // Kleine Pakete, weil sehr lange Antworten abgeschnitten werden
    foreach(array_chunk(array_keys($namen), 25) as $paket)
    {
        if(ws_send_frame($sp, baue_anfrage("MR," . implode(",", $paket) . ";")) === false)
        {
            return false;
        }
        usleep($delay_us);

        // Die Antwort kann auf mehrere Teile verteilt sein
        $text   = "";
        $fehlen = $paket;
        for($teil = 0; $teil < 10 && $fehlen; $teil++)
        {
            $antwort = ws_receive_frame($sp);
            if(!$antwort)
            {
                break;
            }

            // Kennt die Pumpe MR nicht, sofort einzeln weiterlesen statt zu warten
            if(str_contains($antwort, "ERR,"))
            {
                break;
            }

            $text .= $antwort;
            preg_match_all('/MA,(\d+),(-?[0-9.]+),\d+;/', $text, $treffer, PREG_SET_ORDER);
            foreach($treffer as $eintrag)
            {
                $gelesen[(int)$eintrag[1]] = $eintrag[2];
            }
            $fehlen = array_diff($paket, array_keys($gelesen));
        }
    }

    // Was fehlt, wie frueher einzeln holen. Beim ersten Fehlschlag aufhoeren, sonst dauert der Lauf zu lange
    $werte = [];
    $einzeln_moeglich = true;
    foreach($namen as $nummer => $name)
    {
        if(isset($gelesen[$nummer]))
        {
            $werte[$name] = $gelesen[$nummer];
            continue;
        }
        if(!$einzeln_moeglich)
        {
            continue;
        }

        $antworten = [];
        $einzelwert = lese_einzelwert($sp, "MP", $nummer, $antworten);
        if($einzelwert === false)
        {
            return false;
        }
        if($einzelwert === null)
        {
            $einzeln_moeglich = false;
            continue;
        }
        $werte[$name] = $einzelwert['wert'];
    }

    return $werte;
}
// ENDE Mehrere Messwerte auf einmal lesen //cld0007

// START Weitere Werte fuer Website und Loxone lesen und senden //cld0008
// Eigene Pakete, weil ein einziges grosses Paket im Netz zerteilt werden muesste
function sende_details_loxone($werte)
{
    $text = "";
    foreach($werte as $name => $wert)
    {
        $eintrag = '"' . $name . '":' . $wert;
        if($text !== "" && strlen($text) + strlen($eintrag) > 1200)
        {
            sende_loxone("{" . $text . "}");
            $text = "";
        }
        if($text !== "")
        {
            $text .= ",";
        }
        $text .= $eintrag;
    }

    if($text !== "")
    {
        sende_loxone("{" . $text . "}");
    }
}

function lade_details()
{
    global $base_dir;
    $details = [];
    $pfad = $base_dir . "/details.json";

    if(file_exists($pfad))
    {
        $details = json_decode(file_get_contents($pfad), true);
    }
    if(!is_array($details) || !isset($details['werte']))
    {
        $details = ['werte' => []];
    }

    return $details;
}

// Das Paket dieser Minute lesen. Fehlende Werte sind nicht schlimm, der alte Stand bleibt dann stehen
function lese_detail_paket($sp, $details)
{
    global $sp_details, $detail_pakete;

    $pakete = array_chunk($sp_details, (int)ceil(count($sp_details) / $detail_pakete));
    $nummer_paket = (int)date('i') % $detail_pakete;
    if(!isset($pakete[$nummer_paket]))
    {
        return $details;
    }

    foreach($pakete[$nummer_paket] as $nummer)
    {
        $antworten = [];
        $einzelwert = lese_einzelwert($sp, "SP", $nummer, $antworten);
        if(!$einzelwert)
        {
            break;
        }
        $details['werte'][$einzelwert['name']] = $einzelwert['wert'];
    }

    return $details;
}
// ENDE Weitere Werte fuer Website und Loxone lesen und senden //cld0008

// START Zeitprogramme //cld0011
// Nummern der Pumpe: 0 = Warmwasser, 1 = Zirkulationspumpe, 2 = Heizung
$zeit_programme = [2, 0, 1];

// Rueckgabe: Tag (0 = Montag) => 7 Abschnitte [Zustand, Beginn, Ende], null wenn unvollstaendig, false bei Verbindungsfehler
function lese_zeitprogramm($sp, $nummer)
{
    if(ws_send_frame($sp, baue_anfrage("PRD" . $nummer . ";")) === false)
    {
        return false;
    }

    // Die Liste kommt in mehreren Stuecken, die auch mitten in einem Eintrag getrennt sein koennen
    $text = "";
    $warte_bis = microtime(true) + 8;
    while(microtime(true) < $warte_bis && !preg_match('/PR=' . $nummer . ',DAY=6,EV=6,[^;]*;/', $text))
    {
        $stueck = ws_receive_frame($sp);
        if(!$stueck)
        {
            break;
        }
        $text .= $stueck;
        if(str_contains($stueck, "ERR,"))
        {
            break;
        }
    }

    preg_match_all('/PRE,PR=' . $nummer . ',DAY=([0-6]),EV=([0-6]),ST=(\d),BEG=(\d\d:\d\d),END=(\d\d:\d\d);/', $text, $treffer, PREG_SET_ORDER);
    $tage = [];
    foreach($treffer as $eintrag)
    {
        $tage[(int)$eintrag[1]][(int)$eintrag[2]] = [(int)$eintrag[3], $eintrag[4], $eintrag[5]];
    }

    for($tag = 0; $tag < 7; $tag++)
    {
        if(!isset($tage[$tag]) || count($tage[$tag]) !== 7)
        {
            return null;
        }
    }
    return $tage;
}

function speichere_zeitprogramm($nummer, $tage)
{
    global $base_dir;

    // Der allererste gelesene Stand wird Standard, damit es immer einen Weg zurueck gibt
    foreach(["zeitprogramme.json" => true, "zeiten_standard.json" => false] as $datei => $ersetzen)
    {
        $pfad = $base_dir . "/" . $datei;
        $daten = [];
        if(file_exists($pfad))
        {
            $daten = json_decode(file_get_contents($pfad), true);
            if(!is_array($daten))
            {
                $daten = [];
            }
        }

        if($ersetzen || !isset($daten[$nummer]))
        {
            $daten[$nummer] = ['tage' => $tage, 'gelesen' => time()];
            file_put_contents($pfad . ".neu", json_encode((object)$daten));
            rename($pfad . ".neu", $pfad);
        }
    }
}

// Zeiten aendern sich selten: hoechstens ein Programm pro Lauf, jedes einmal in der Stunde
function lese_faelliges_programm($sp)
{
    global $base_dir, $zeit_programme;

    $daten = [];
    if(file_exists($base_dir . "/zeitprogramme.json"))
    {
        $daten = json_decode(file_get_contents($base_dir . "/zeitprogramme.json"), true);
    }

    foreach($zeit_programme as $nummer)
    {
        if(isset($daten[$nummer]['gelesen']) && time() - $daten[$nummer]['gelesen'] < 3600)
        {
            continue;
        }

        $tage = lese_zeitprogramm($sp, $nummer);
        if($tage)
        {
            speichere_zeitprogramm($nummer, $tage);
        }
        return;
    }
}

// Rueckgabe: Pfad => Inhalt der wartenden Auftraege aus zeiten.php
function lade_zeit_auftraege()
{
    global $befehl_dir, $befehl_max_alter, $zeit_programme;
    $auftraege = [];
    clearstatcache();

    foreach($zeit_programme as $nummer)
    {
        $pfad = $befehl_dir . "/zeiten_" . $nummer . ".json";
        if(!file_exists($pfad))
        {
            continue;
        }

        if(time() - filemtime($pfad) > $befehl_max_alter)
        {
            echo "Zeitprogramm zu alt, verworfen: $pfad\n";
            unlink($pfad);
            continue;
        }
        $auftraege[$pfad] = file_get_contents($pfad);
    }
    return $auftraege;
}

// Schreibt nur, was sich vom Stand der Pumpe unterscheidet. Rueckgabe: false bei Verbindungsfehler
function bearbeite_zeit_auftraege($sp, &$versucht)
{
    global $delay_us;

    foreach(lade_zeit_auftraege() as $pfad => $inhalt)
    {
        if(isset($versucht[$pfad]) && $versucht[$pfad] === $inhalt)
        {
            continue;
        }
        $versucht[$pfad] = $inhalt;

        $auftrag = json_decode($inhalt, true);
        $tage = lese_zeitprogramm($sp, $auftrag['programm']);
        if($tage === false)
        {
            return false;
        }
        if($tage === null)
        {
            continue;
        }

        foreach($auftrag['tage'] as $tag => $abschnitte)
        {
            foreach($abschnitte as $position => $abschnitt)
            {
                if($tage[$tag][$position] === $abschnitt)
                {
                    continue;
                }

                $text = "PRE,PR=" . $auftrag['programm'] . ",DAY=" . $tag . ",EV=" . $position;
                $text .= ",ST=" . $abschnitt[0] . ",BEG=" . $abschnitt[1] . ",END=" . $abschnitt[2] . ";";
                if(ws_send_frame($sp, baue_anfrage($text)) === false)
                {
                    return false;
                }
                usleep($delay_us);
                ws_receive_frame($sp);
            }
        }

        // Die Website vergleicht diesen Stand mit dem Auftrag und erkennt so, ob alles angekommen ist
        sleep(1); // die Pumpe braucht Zeit zum Speichern
        $tage = lese_zeitprogramm($sp, $auftrag['programm']);
        if($tage)
        {
            speichere_zeitprogramm($auftrag['programm'], $tage);
            if(file_exists($pfad) && file_get_contents($pfad) === $inhalt)
            {
                unlink($pfad);
            }
        }
    }
    return true;
}
// ENDE Zeitprogramme //cld0011

// START Pumpenuhr //cld0009
// Abweichung der Pumpenuhr in Sekunden (negativ = geht nach), null wenn nicht lesbar
function lese_uhr_abweichung($sp)
{
    global $delay_us;

    if(ws_send_frame($sp, baue_anfrage("CLK;")) === false)
    {
        return null;
    }
    usleep($delay_us);

    $antwort = ws_receive_frame($sp);
    if(!$antwort || !preg_match('/CLK,DA=([0-9.]+),TI=([0-9:]+),/', $antwort, $treffer))
    {
        return null;
    }

    $pumpenzeit = DateTime::createFromFormat('d.m.y H:i:s', $treffer[1] . " " . $treffer[2]);
    if(!$pumpenzeit)
    {
        return null;
    }

    return $pumpenzeit->getTimestamp() - time();
}

// Der Pi hat keine eigene Uhr mit Batterie. Ohne frischen Zeitabgleich darf er die Pumpe nicht stellen
function pi_uhr_sicher()
{
    $pfad = "/run/systemd/timesync/synchronized";
    return file_exists($pfad) && time() - filemtime($pfad) < 3 * 3600;
}

// Einmal am Tag ab 4 Uhr, dann ist auch eine Zeitumstellung schon vorbei
function pruefe_pumpenuhr($sp, $details)
{
    global $delay_us;
    $heute = date('Y-m-d');

    if((int)date('G') < 4 || !pi_uhr_sicher())
    {
        return $details;
    }
    if(isset($details['uhr_geprueft']) && substr($details['uhr_geprueft'], 0, 10) === $heute)
    {
        return $details;
    }

    $abweichung = lese_uhr_abweichung($sp);
    $gestellt   = false;
    if($abweichung !== null && abs($abweichung) > 120)
    {
        $befehl = "CLK,DA=" . date('d.m.y') . ",TI=" . date('H:i:s') . ",WD=" . date('N') . ";";
        if(ws_send_frame($sp, baue_anfrage($befehl)) !== false)
        {
            usleep($delay_us);
            ws_receive_frame($sp);
            $gestellt   = true;
            $abweichung = lese_uhr_abweichung($sp);
        }
        echo "Pumpenuhr gestellt\n";
    }

    $details['uhr_geprueft']   = date('Y-m-d H:i');
    $details['uhr_abweichung'] = $abweichung;
    $details['uhr_gestellt']   = $gestellt;
    return $details;
}
// ENDE Pumpenuhr //cld0009

// Wartende Befehle senden, nur diese Werte zuruecklesen und sofort an Loxone melden.
// $versucht verhindert, dass ein unbeantworteter Befehl in derselben Verbindung endlos wiederholt wird.
// Rueckgabe: empfangene Antworten (hex), false bei Verbindungsfehler
function bearbeite_befehle($sp, &$versucht)
{
    global $delay_us, $befehl_fehler;
    $alle_antworten = [];

    foreach(lade_befehle() as $datei => $hex)
    {
        if(isset($versucht[$datei]) && $versucht[$datei] === $hex)
        {
            continue;
        }
        $versucht[$datei] = $hex;

        echo "Befehl: $datei\n";
        $befehl = hex2bin($hex);
        if(ws_send_frame($sp, $befehl) === false)
        {
            return false;
        }
        usleep($delay_us);

        $antworten = [];
        $antwort = ws_receive_frame($sp);
        if($antwort)
        {
            $antworten[] = bin2hex($antwort);
        }
        sleep(1); // die Pumpe braucht Zeit zum Speichern

        $gelesen = null;
        $sollwert = "";
        if(preg_match('/SP,NR=(\d+),VAL=([0-9.\-]+)/', $befehl, $treffer))
        {
            $sollwert = $treffer[2];
            $gelesen  = lese_einzelwert($sp, "SP", $treffer[1], $antworten); //cld0007
            if($gelesen === false)
            {
                return false;
            }
        }
        $alle_antworten = array_merge($alle_antworten, $antworten);

        // Ohne jede Antwort bleibt die Datei liegen, der naechste Lauf versucht es erneut
        if(!$antworten)
        {
            $befehl_fehler = true;
            continue;
        }
        befehl_erledigt($datei, $hex);

        if($gelesen === null)
        {
            sende_loxone('{"Befehl_OK":0}');
            continue;
        }

        $befehl_ok = 0;
        if(abs((float)$gelesen['wert'] - (float)$sollwert) < 0.01)
        {
            $befehl_ok = 1;
        }

        ersetze_live_wert($gelesen['name'], $gelesen['wert']);

        // START Zeit mitsenden: der Wert ist frisch gelesen, Loxone soll das sehen //cld0006
        $json  = '{"' . $gelesen['name'] . '":' . $gelesen['wert'];
        $json .= ',"Befehl_OK":' . $befehl_ok;
        $json .= ',"letzte_aktualisierung":' . hole_loxone_zeit() . '}';
        sende_loxone($json);
        // ENDE Zeit mitsenden //cld0006
    }

    return $alle_antworten;
}
// ENDE Kurzlauf-Funktionen //cld0003

// Hat die laufende Abfrage den Befehl schon erledigt, ist im Kurzlauf nichts mehr zu tun //cld0003
if($kurzlauf && !lade_befehle() && !lade_zeit_auftraege()) //cld0011
{
    exit("Keine wartenden Befehle.\n");
}

file_put_contents($base_dir . "/alive.txt", "hallo");

// --- 2. Abfrage-Array aufbauen ---
// START Abfrage-Array //cld0003
$login_array =
[
    '02FDD0E00000057E4C494E3B4C', // LOGIN
    '02FDD0E00000057E5249443B70'  // RID
];
$logout = '02FDD0E00000067E4C4F55543B92';
// ENDE Abfrage-Array //cld0003

// Standard-Abfragen
// START Messwerte, die gesammelt mit MR gelesen werden //cld0007
// MR liefert nur Nummer und Wert, die Namen muessen exakt so bleiben, weil Loxone danach sucht
$mp_live =
[
    0  => 'Temp. Aussen',
    2  => 'Temp. Brauchwasser',
    3  => 'Temp. Vorlauf',
    4  => 'Temp. Ruecklauf',
    6  => 'Temp. EQ_Eintritt',
    7  => 'Temp. EQ_Austritt',
    9  => 'Temp. Sauggas',
    11 => 'Temp. Frischwasser_Istwert',
    12 => 'Temp. Verdampfung',
    13 => 'Temp. Kondensation',
    20 => 'Niederdruck (bar)',
    21 => 'Hochdruck (bar)',
    22 => 'Heizkreispumpe',
    24 => 'EQ Pumpe (Ventilator)',
    25 => 'Warmwasservorrang',
    31 => 'Stoerung',
    50 => 'Frischwasserpumpe',
    52 => 'WMZ_Heizung (kWh)',
    53 => 'Stromz_Heizung (kWh)',
    54 => 'WMZ_Brauchwasser (kWh)',
    55 => 'Stromz_Brauchwasser (kWh)',
    56 => 'Verdichteranforderung',
    57 => 'HKR_Sollwert'
];
// ENDE Messwerte //cld0007

// START Weitere Werte fuer Website und Loxone //cld0008
$mp_details =
[
    1  => 'Temp. Aussen verzoegert',
    5  => 'Temp. Pufferspeicher',
    14 => 'Temp. KM_Unterkuehlung',
    15 => 'Temp. Heissgas',
    16 => 'Temp. Raumfuehler1',
    17 => 'Temp. Raumfuehler2',
    18 => 'Temp. Raumfuehler3',
    19 => 'Temp. Raumfuehler4',
    23 => 'Pufferladepumpe',
    26 => 'Carterheizung',
    28 => 'Externe Pumpe',
    29 => 'Zirkulationspumpe WW',
    30 => 'Verdichter',
    32 => 'Vierwegeventil Luft',
    33 => 'Hochdruckschalter',
    34 => 'EQ Motorschutz',
    35 => 'Externe Anforderung',
    36 => 'Hauptschalter',
    37 => 'EVU_Sperre',
    39 => 'EQ Druckwaechter',
    41 => 'BSZ Verdichter Schaltungen',
    49 => 'Anforderung 2.Stufe',
    51 => 'Expansionsventil',
    58 => 'Heissgassollwert',
    59 => 'Druckdifferenz HD_ND',
    62 => 'VL_RL_Temp.diff.',
    75 => 'Stromz_Gesamt (kWh)', //cld0021
    83 => 'Stromz_Leistung (W)' //cld0021
];

// Einstellungen und Zaehler aendern sich selten: pro Minute nur ein Paket, damit die Abfrage kurz bleibt
$sp_details =
[
    12, 37, 49, 50, 73, 74, 75, 77, 78, 79, 84, 86, 87, 100, 105, 110, 120, 125,
    130, 135, 140, 142, 153, 155, 162, 164, 165, 167, 174, 175, 188, 189, 249, 264, 293
];
$detail_pakete = 10;
// ENDE Weitere Werte //cld0008

// Einstellwerte (SP) kann MR nicht lesen, sie werden weiter einzeln abgefragt //cld0007
$abfragen = [
    '02FDD0E000000A7E53502C4E523D31303B91', '02FDD0E000000A7E53502C4E523D31313B92',
    '02FDD0E000000A7E53502C4E523D31333B94', '02FDD0E000000A7E53502C4E523D36393B83',
    '02FDD0E000000A7E53502C4E523D37313B98', '02FDD0E000000A7E53502C4E523D37323B9D',
    '02FDD0E000000A7E53502C4E523D37363B91', '02FDD0E000000A7E53502C4E523D38303B8A',
    '02FDD0E000000A7E53502C4E523D38313B89', '02FDD0E000000A7E53502C4E523D38323B8C',
    '02FDD0E000000A7E53502C4E523D38333B8F', '02FDD0E000000A7E53502C4E523D38353B85',
    '02FDD0E000000B7E53502C4E523D3137313BC8', '02FDD0E000000B7E53502C4E523D3137323BCD',
    '02FDD0E000000B7E53502C4E523D3137333BCE', '02FDD0E000000B7E53502C4E523D3232323BC7',
    '02FDD0E000000B7E53502C4E523D3236333BC8'
];
// Der Kurzlauf braucht nur Login und Logout, die Befehle kommen dazwischen //cld0003
$read_array = array_merge($login_array, $abfragen, [$logout]); //cld0003
if($kurzlauf) //cld0003
{
    $read_array = array_merge($login_array, [$logout]); //cld0003
}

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

    // START Ganze Antwort lesen: lange Antworten kommen in mehreren Stuecken an //cld0007
    $daten = "";
    while(strlen($daten) < $len)
    {
        $stueck = fread($sp, $len - strlen($daten));
        if($stueck === false || $stueck === "")
        {
            return false;
        }
        $daten .= $stueck;
    }
    return $daten;
    // ENDE Ganze Antwort lesen //cld0007
}

// START Verbindung aufbauen, gemeinsam fuer Abfrage und Testlauf //cld0016
// Rueckgabe: null wenn niemand antwortet. In $antwort steht, was der Wandler auf die Anmeldung sagt
function verbinde_pumpe($adresse, $port, $wartezeit, &$antwort)
{
    $sp = @fsockopen($adresse, $port, $errno, $errstr, $wartezeit);
    if(!$sp)
    {
        return null;
    }

    stream_set_timeout($sp, $wartezeit);
    $key = base64_encode(openssl_random_pseudo_bytes(16));
    $handshake = "GET / HTTP/1.1\r\nHost: $adresse\r\nUpgrade: websocket\r\nConnection: Upgrade\r\nSec-WebSocket-Key: $key\r\nSec-WebSocket-Version: 13\r\n\r\n";
    fwrite($sp, $handshake);
    $antwort = (string)fread($sp, 1024);
    return $sp;
}
// ENDE Verbindung aufbauen //cld0016

// START Testlauf: nur anmelden und die Aussentemperatur lesen, nichts verstellen //cld0016
function teste_pumpe($adresse, $port)
{
    global $login_array, $logout, $delay_us;

    $antwort = "";
    $sp = verbinde_pumpe($adresse, $port, 3, $antwort);
    if($sp === null)
    {
        return ['ok' => false, 'text' => "Wandler nicht erreichbar, Adresse und Port prüfen"];
    }
    if(!str_contains($antwort, " 101 "))
    {
        fclose($sp);
        return ['ok' => false, 'text' => "Gerät antwortet, aber nicht als WebSocket, Port prüfen"];
    }

    foreach($login_array as $hex)
    {
        ws_send_frame($sp, hex2bin($hex));
        usleep($delay_us);
        if(!ws_receive_frame($sp))
        {
            fclose($sp);
            return ['ok' => false, 'text' => "Wandler ok, aber die Wärmepumpe antwortet nicht. Kabel, Baudrate und Kommunikation an der Pumpe prüfen"];
        }
    }

    $antworten = [];
    $gelesen = lese_einzelwert($sp, "MP", 0, $antworten);
    ws_send_frame($sp, hex2bin($logout));
    usleep($delay_us);
    fclose($sp);

    if(!$gelesen)
    {
        return ['ok' => false, 'text' => "Wärmepumpe antwortet, liefert aber keine Werte"];
    }
    return ['ok' => true, 'text' => "antwortet, außen " . str_replace(".", ",", $gelesen['wert']) . " °C"];
}

if($testlauf)
{
    echo json_encode(teste_pumpe($websocketip, $websockport)) . "\n";
    exit;
}
// ENDE Testlauf //cld0016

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
    
    $handshake_antwort = ""; //cld0016
    $sp = verbinde_pumpe($websocketip, $websockport, 5, $handshake_antwort); //cld0016
    
    if ($sp)
    {
        $temp_codes = [];
        $loop_error = false;
        $versucht = []; //cld0003
        $messwerte = []; //cld0007
        $details = lade_details(); //cld0008
        $befehl_fehler = false; //cld0003
        
        foreach($read_array as $position => $hex) //cld0003
        {
            // START Befehle einschieben: nach dem Login haben sie vor jeder Abfrage Vorrang //cld0003
            if($position >= count($login_array))
            {
                $antworten = bearbeite_befehle($sp, $versucht);
                if($antworten === false)
                {
                    echo "Socket Error bei Befehl\n";
                    $loop_error = true;
                    break;
                }
                $temp_codes = array_merge($temp_codes, $antworten);

                if(bearbeite_zeit_auftraege($sp, $versucht) === false) //cld0011
                {
                    echo "Socket Error bei Zeitprogramm\n";
                    $loop_error = true;
                    break;
                }
            }
            // ENDE Befehle einschieben //cld0003

            // START Messwerte gesammelt lesen, einmal direkt nach dem Login //cld0007
            if(!$kurzlauf && $position === count($login_array))
            {
                $messwerte = lese_messwerte($sp, $mp_live + $mp_details);
                if($messwerte === false)
                {
                    echo "Socket Error bei Messwerten\n";
                    $loop_error = true;
                    break;
                }
            }
            // ENDE Messwerte gesammelt lesen //cld0007

            // START Zusatzwerte zum Schluss, die wichtigen Werte sind dann schon gelesen //cld0008
            if(!$kurzlauf && $hex === $logout)
            {
                $details = lese_detail_paket($sp, $details);
                $details = pruefe_pumpenuhr($sp, $details); //cld0009
                lese_faelliges_programm($sp); //cld0011
            }
            // ENDE Zusatzwerte //cld0008

            if (ws_send_frame($sp, hex2bin($hex)) === false)
            {
                echo "Socket Error bei: $hex\n";
                $loop_error = true;
                break;
            }
            // Im Kurzlauf nicht auf die Logout-Antwort warten, das spart Zeit //cld0003
            if($kurzlauf && $hex === $logout)
            {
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

// START Befehl nicht zugestellt: die Datei bleibt fuer den naechsten Lauf liegen //cld0003
if((!$success || $befehl_fehler) && lade_befehle())
{
    sende_loxone('{"Befehl_OK":0}');
}
// ENDE Befehl nicht zugestellt //cld0003

// --- 5. Datenaufbereitung & Versand (nur normale Abfrage) ---
if($success && !$kurzlauf) //cld0003
{
    // START Werte sammeln //cld0003
    // Spaetere Antworten ersetzen fruehere, damit jeder Name nur einmal mit dem neuesten Wert vorkommt
    $werte = [];
    // START Messwerte aufteilen: das bisherige Paket und live_data.json bleiben unveraendert //cld0007
    foreach($messwerte as $name => $wert)
    {
        if(in_array($name, $mp_live, true))
        {
            $werte[$name] = $wert;
        }
        else
        {
            $details['werte'][$name] = $wert; //cld0008
        }
    }
    // ENDE Messwerte aufteilen //cld0007
    foreach ($received_hex_codes as $hex_line)
    {
        $antwort = zerlege_antwort(hex2bin($hex_line));
        if($antwort !== null)
        {
            $werte[$antwort['name']] = $antwort['wert'];
        }
    }
    // ENDE Werte sammeln //cld0003

    if($werte) //cld0003
    {
        $endwert = "";
        foreach($werte as $name => $wert) //cld0003
        {
            $endwert .= '"' . $name . '":' . $wert . ',';
        }

        $loxzeit = hole_loxone_zeit(); //cld0005
        $json = "{" . $endwert . "\"letzte_aktualisierung\":$loxzeit}";
        
        sende_loxone($json); //cld0003
        file_put_contents($base_dir . "/live_data.json", $json);
        file_put_contents($base_dir . "/details.json", json_encode($details)); //cld0008
        sende_details_loxone($details['werte']); //cld0008

        // START COP: erst nach dem Senden, damit ein langsamer Shelly nichts aufhaelt //cld0012
        require_once $base_dir . "/cop_messen.php";
        $shelly = null; //cld0013
        $werte_strom = $werte; //cld0021
        $strom_intern = ($verbindung['strom_quelle'] === "pumpe"); //cld0021
        // START Strom vom Zaehler in der Waermepumpe //cld0021
        if($strom_intern)
        {
            $shelly = strom_der_pumpe($details['werte']);
            // Eine eigene Warmwasser-Waermepumpe haengt nicht an diesem Zaehler, also auch nichts fuer sie abziehen
            if($verbindung['warmwasser_pumpe'] === "eigen")
            {
                $werte_strom['Warmwasservorrang'] = 0;
            }
            verbuche_cop($base_dir . "/messwerte", time(), $shelly, $werte_strom, $warmwasser_watt, $durchfluss);
        }
        // ENDE Strom vom Zaehler in der Waermepumpe //cld0021
        elseif($shelly_adresse !== "") //cld0021
        {
            $shelly = lese_shelly($shelly_adresse, $verbindung['shelly_modell']); //cld0013 //cld0020
            verbuche_cop($base_dir . "/messwerte", time(), $shelly, $werte, $warmwasser_watt, $durchfluss); //cld0013 //cld0014
        }
        // ENDE COP //cld0012
        // START Messung fuer den Durchfluss: den Raum Soll sendet der naechste Lauf wie jeden anderen Befehl //cld0018
        $verdichter_watt = null;
        if($shelly !== null)
        {
            $verdichter_watt = $shelly['watt'];
            $cop_stand = json_decode((string)@file_get_contents($base_dir . "/messwerte/stand.json"), true);
            if((float)($werte_strom['Warmwasservorrang'] ?? 0) > 0 && isset($cop_stand['warmwasser_watt'])) //cld0021
            {
                $verdichter_watt -= $cop_stand['warmwasser_watt'];
            }
        }
        $raum_datei = $befehl_dir . "/hkrsoll.txt";
        $auftrag = verbuche_messung($base_dir . "/messung.json", time(), $werte, $verdichter_watt, $verbindung['warmwasser_pumpe'] !== "eigen", file_exists($raum_datei));
        if($auftrag !== null)
        {
            // Ein Befehl von jemand anderem bleibt stehen, nur der eigene erhoehte Wert darf ersetzt werden
            $befehl_erhoeht = strtoupper(bin2hex(baue_anfrage("SP,NR=69,VAL=" . $auftrag['erhoeht'] . ";")));
            if(!file_exists($raum_datei) || trim(file_get_contents($raum_datei)) === $befehl_erhoeht)
            {
                file_put_contents($raum_datei, strtoupper(bin2hex(baue_anfrage("SP,NR=69,VAL=" . $auftrag['soll'] . ";"))));
            }
        }
        // ENDE Messung fuer den Durchfluss //cld0018
        schreibe_verlauf($base_dir . "/verlauf", time(), $shelly, $werte); //cld0013
    }
}

$duration = round(microtime(true) - $start_time, 2);
echo "\n--- STATISTIK ---\n";
echo "Dauer: " . $duration . " Sek.\n";
echo "Antworten erhalten: " . count($received_hex_codes) . "\n";
echo "Timeouts: " . $total_timeouts . "\n";
echo "-----------------\n";

flock($f_lock, LOCK_UN);
fclose($f_lock);
?>