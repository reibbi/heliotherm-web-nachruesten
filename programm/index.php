<?php
/*
    History:
    01012027    claude: Einstellungen sind eine eigene Seite statt einem Fenster, Anleitung und Info ist jetzt dort (cld0069)
    01012027    claude: Zeiten: Pfeil als eine Form gezeichnet, aus zwei Haelften passte er im Firefox nicht zusammen (cld0068)
    01012027    claude: Zeiten: Pfeil zum Aufklappen groesser und in der Farbe vom Stil (cld0067)
    01012027    claude: Zeichen auf den runden Tasten gezeichnet statt geschrieben, je nach Schrift waren sie nicht mittig (cld0066)
    01012027    claude: Zahnrad neben den Seiten oeffnet die Einstellungen, Werte und Info heisst nur noch Werte (cld0065)
    01012027    claude: Stil mit eigenen Farben, fuenf Farben waehlen, der Rest wird daraus gerechnet (cld0064)
    01012027    claude: Sprache in den Einstellungen umschaltbar, Deutsch oder Englisch (cld0063)
    01012027    claude: Zehn Stile zur Auswahl in den Einstellungen, alle Farben stehen jetzt an einer Stelle (cld0062)
    01012027    claude: Tasten - und + und alle Pfeile sind rund (cld0061)
    01012027    claude: Alle Diagramme: abgelesener Wert und gezogener Kurvenpunkt kleiner (cld0060)
    01012027    claude: Startseite: Tippen auf den Raum Soll oeffnet ein Fenster mit Zifferntasten zum Eingeben (cld0059)
    01012027    claude: Exportieren und Importieren in einem eigenen Fenster, der Knopf dazu steht oben in den Einstellungen (cld0058)
    01012027    claude: Importieren: ein eigenes Fenster fragt, was uebernommen werden soll (cld0057)
    01012027    claude: Version in der Fusszeile (cld0056)
    01012027    claude: Anleitung: Schutz vor dem Einbrennen auf einem Dauerdisplay erklaert (cld0055)
    01012027    claude: Startseite: Tippen auf den Betriebsmodus oeffnet ein Fenster zum Auswaehlen (cld0054)
    01012027    claude: Einstellungen exportieren und importieren, mit COP- und Verlaufswerten. Ist die Abfrage nach dem Speichern
                noch aus, steht das dabei (cld0053)
    01012027    claude: Startseite: Aussentemperatur kleiner und ganz rechts (cld0052)
    01012027    claude: Kleine Kurven auf der Startseite durchsichtiger, Linien in allen Diagrammen feiner (cld0051)
    01012027    claude: Startseite: kleine Kurve der letzten 24 Stunden statt Pfeil bei allen Werten mit Diagramm (cld0050)
    01012027    claude: Hinweis auf die Einstellungen, solange keine Waermepumpe eingetragen ist. Inhaber in der Fusszeile geaendert (cld0049)
    01012027    claude: Einstellungen: Leistungsmessung intern oder mit Shelly, dazu steht, was gerade gemessen wird (cld0048)
    01012027    claude: Einstellungen: UDP Datenversand statt Loxone. Anleitung mit Beispielen zum Steuern per HTTP (cld0047)
    01012027    claude: Einstellungen: Modell vom Shelly waehlen, umschalten ob die Pumpe ihre Waerme selbst zaehlt. Durchfluss messen
                hat einen eigenen Knopf und erscheint erst, wenn alles dafuer da ist (cld0046)
    01012027    claude: Schalter in den Einstellungen zum Ausschalten der Abfrage, solange sie aus ist steht das auf allen Seiten (cld0045)
    01012027    claude: Anleitung neu gegliedert, Einstellungen als Liste (cld0044)
    01012027    claude: Einstellungen verweisen auf die Anleitung (cld0043)
    01012027    claude: Laufende Messung auf allen Seiten sichtbar, vor jeder Aenderung an der Pumpe kommt die Warnung,
                dass sie dadurch abgebrochen wird (cld0042)
    01012027    claude: Messen fragt nach dem Durchfluss und zeigt Heizleistung und COP zur Kontrolle, die Heizleistung
                aus dem Datenblatt ist nur noch eine grobe Schaetzung (cld0041)
    01012027    claude: COP erst zeigen, wenn er berechnet ist, und Hinweis auf die getestete Anlage ohne Gewaehr (cld0040)
    01012027    claude: Durchfluss gefuehrt messen, auf Wunsch mit erhoehtem Raum Soll, dazu Angabe zum Warmwasser (cld0039)
    01012027    claude: Durchfluss in den Einstellungen und Anleitung zum Messen (cld0038)
    01012027    claude: Kommunikation testen in den Einstellungen (cld0037)
    01012027    claude: Seite Werte heisst Werte und Info, dort Anleitung und Einstellungen fuer Adressen und Ports (cld0036)
    01012027    claude: Startseite: Grad Celsius neben den grossen Werten groesser,
                Hinweis zu Loxone entfernt (cld0035)
    01012027    claude: Auf allen Seiten gleiche Tasten - und + und gleiche Darstellung der Grad, statt Pfeile auf der Startseite (cld0034)
    01012027    claude: Heizkurve mit den Reglern - und + direkt unter dem Diagramm, nebeneinander stehende Bloecke gleich hoch (cld0033)
    01012027    claude: Startseite nur mehr ein Block: Raum Soll, Warmwasser Min und Max und Betriebsmodus werden mit Pfeilen direkt
                beim Wert geaendert, gesendet wird 3 Sekunden nach dem letzten Tippen. Spalte Einstellen entfernt (cld0032)
    01012027    claude: Kurve vom Werk als feine Linie in der Heizkurve, darunter kurz erklaert, was Raum-Versatz und Punkte machen (cld0031)
    01012027    claude: Unscheinbarer Knopf Test neben dem Burn in Protection Timer, zeigt den Farbwechsel 5 Sekunden (cld0030)
    01012027    claude: Diagramme auf Tag, Woche oder Monat umschaltbar, COP dann als Balken je Tag (cld0029)
    01012027    claude: Antippen von COP auf der Startseite oeffnet die Seite COP (cld0028)
    01012027    claude: Leistung jetzt auf der Startseite groesser (cld0027)
    01012027    claude: Abgelesene Werte stehen gross im Diagramm, Rueckmeldungen beim Senden und Speichern erscheinen
                als grosses farbiges Fenster (cld0026)
    31122026    claude: COP steht mit ca. da, weil die Waerme aus einem geschaetzten Durchfluss berechnet wird (cld0025)
    31122026    claude: Aktuelle Leistung auf der Startseite, Antippen von Aussen, Warmwasser oder Leistung
                zeigt den Verlauf als Graph (cld0024)
    31122026    claude: Verdichter zeigt MISST, wenn nur die Heizkreispumpe kurz laeuft (cld0023)
    31122026    claude: Heizkurve ist gesperrt, bis die Frage Kurve bearbeiten bejaht wird (cld0022)
    31122026    claude: Startseite meldet, ob die Pumpe die gesendeten Werte uebernommen hat, statt nur "gesendet" (cld0021)
    31122026    claude: Seite COP im Querformat gleich aufgeteilt wie Start und Heizkurve (cld0020)
    31122026    claude: Uhrzeiten der Zeitfenster mittig (cld0019)
    31122026    claude: Seite Zeiten im Querformat mit mehr Abstand und Tasten wie auf der Startseite, je nach freiem Platz (cld0018)
    31122026    claude: Startseite im Querformat gleich aufgeteilt wie die Heizkurve (cld0017)
    31122026    claude: Heizkurve im Querformat schmaeler, dafuer mehr Platz fuer die Regler (cld0016)
    31122026    claude: COP als vierter Hauptwert auf der Startseite, Hauptwerte zwei mal zwei (cld0015)
    31122026    claude: Einheitliches Aussehen: eine Flaeche mit feinen Linien statt vieler Kaesten, Zahlen ueberall mit Komma (cld0014)
    31122026    claude: Am Handy als App installierbar (cld0013)
    31122026    claude: Querformat am Handy: Navigation links, Inhalte nebeneinander, ohne Scrollen (cld0012)
    31122026    claude: Neue Seite COP mit Linie ueber den Tag, Tages- und Monatswerten (cld0011)
    31122026    claude: Neue Seite Zeiten mit Absenktemperatur, Aufheiztemperatur und den Zeitprogrammen der Pumpe (cld0010)
    31122026    claude: Neues Design, Tasten der Startseite passen jetzt auch am Handy ganz hinein (cld0009)
    31122026    claude: Punkte der Heizkurve im Diagramm mit dem Finger ziehen, Minusgrade stehen links (cld0008)
    31122026    claude: Mehrere Heizkurven mit Namen speichern, laden und loeschen (cld0007)
    31122026    claude: Heizkurve einstellen mit Raum-Versatz, drei Punkten und Standard zum Zurueckkehren (cld0006)
    31122026    claude: Drei Seiten zum Wischen statt Aufklapp-Bereich: Start, Heizkurve, Werte (cld0005)
    31122026    claude: Diagramm der Heizkurve mit Knick bei 0 °C, Beschriftung mit den Aussentemperaturen laut Anleitung (cld0004)
    31122026    claude: Viele weitere Werte der Pumpe werden angezeigt, nur lesend (cld0003)
    31122026    claude: Neue Kachel Stoerung, wird bei einer Stoerung rot (cld0001)
*/

// START Weitere Werte (nur Anzeige) //cld0003
// Aufbau: Gruppe => [Name bei der Pumpe, Beschriftung, Einheit]
// Einheit "an" zeigt AN/AUS statt 1/0
$detail_gruppen =
[
    'Heizkreis und Heizkurve' =>
    [
        ['HKR_Sollwert', 'Rücklauf Soll jetzt', '°C'],
        ['HKR RLT Soll_oHG (Heizkurve)', 'Rücklauf Soll bei +18 °C', '°C'], //cld0004
        ['HKR RLT Soll_0 (Heizkurve)', 'Rücklauf Soll bei 0 °C', '°C'], //cld0004
        ['HKR RLT Soll_uHG (Heizkurve)', 'Rücklauf Soll bei -15 °C', '°C'], //cld0004
        ['Temp. Aussen verzoegert', 'Außen verzögert', '°C'],
        ['HKR Soll_RaumVerst', 'Raumverstärkung', ''],
        ['HKR RLT_min', 'Rücklauf Minimum', '°C'],
        ['HKR RLT_max', 'Rücklauf Maximum', '°C'],
        ['HKR Soll_Hys_oHG', 'Hysterese warm', 'K'],
        ['HKR Soll_Hys_uHG', 'Hysterese kalt', 'K'],
        ['HKR AT_Hysterese', 'Hysterese Außen', 'K'],
        ['HKR Party RLT min.', 'Party Rücklauf min.', '°C'],
        ['HKP_Modus', 'Heizpumpe Modus', ''],
    ],
    'Warmwasser' =>
    [
        ['WW Hysterese Normaltemp.', 'Hysterese Max', 'K'],
        ['WW Hysterese Minimaltemp.', 'Hysterese Min', 'K'],
        ['Zirkulationspumpe WW', 'Zirkulationspumpe', 'an'],
        ['WW Zirk.Pumpe Sperrzeit (Sec)', 'Zirkulation Sperrzeit', 's'],
        ['WW Zirk.Pumpe Nachl.Zeit (Sec)', 'Zirkulation Nachlauf', 's'],
        ['Frischwasserpumpe', 'Frischwasserpumpe', '%'],
        ['Temp. Frischwasser_Istwert', 'Frischwasser', '°C'],
        ['FWS Zieltemp', 'Frischwasser Ziel', '°C'],
    ],
    'Temperaturen' =>
    [
        ['VL_RL_Temp.diff.', 'Differenz Vorlauf / Rücklauf', 'K'],
        ['Temp. Heissgas', 'Heißgas', '°C'],
        ['Heissgassollwert', 'Heißgas Soll', '°C'],
        ['Temp. KM_Unterkuehlung', 'Unterkühlung', '°C'],
        ['Temp. Sauggas', 'Sauggas', '°C'],
        ['Temp. Verdampfung', 'Verdampfung', '°C'],
        ['Temp. Kondensation', 'Kondensation', '°C'],
        ['Temp. EQ_Eintritt', 'Energiequelle Eintritt', '°C'],
        ['Temp. EQ_Austritt', 'Energiequelle Austritt', '°C'],
        ['Temp. Pufferspeicher', 'Pufferspeicher', '°C'],
        ['Temp. Raumfuehler1', 'Raumfühler 1', '°C'],
        ['Temp. Raumfuehler2', 'Raumfühler 2', '°C'],
        ['Temp. Raumfuehler3', 'Raumfühler 3', '°C'],
        ['Temp. Raumfuehler4', 'Raumfühler 4', '°C'],
    ],
    'Verdichter und Kältekreis' =>
    [
        ['Verdichter', 'Verdichter', 'an'],
        ['Verdichteranforderung', 'Anforderung', ''],
        ['Verdichter laeuft seit', 'Läuft seit', 's'],
        ['Verdichter Einschaltverz.(sec)', 'Einschaltverzögerung', 's'],
        ['Niederdruck (bar)', 'Niederdruck', 'bar'],
        ['Hochdruck (bar)', 'Hochdruck', 'bar'],
        ['Druckdifferenz HD_ND', 'Druckdifferenz', 'bar'],
        ['Expansionsventil', 'Expansionsventil', '%'],
        ['Anforderung 2.Stufe', 'Anforderung 2. Stufe', ''],
        ['Vierwegeventil Luft', 'Vierwegeventil', 'an'],
        ['Carterheizung', 'Carterheizung', 'an'],
        ['EQ Pumpe (Ventilator)', 'Quellenpumpe / Ventilator', 'an'],
    ],
    'Kontakte (1 / 0 wie an der Pumpe)' =>
    [
        ['Hauptschalter', 'Hauptschalter', ''],
        ['EVU_Sperre', 'EVU-Sperre', ''],
        ['Hochdruckschalter', 'Hochdruckschalter', ''],
        ['EQ Motorschutz', 'Motorschutz Quelle', ''],
        ['EQ Druckwaechter', 'Druckwächter Quelle', ''],
        ['Externe Anforderung', 'Externe Anforderung', ''],
        ['Externe Pumpe', 'Externe Pumpe', ''],
        ['Pufferladepumpe', 'Pufferladepumpe', ''],
    ],
    'Betriebsstunden und Schaltungen' =>
    [
        ['BSZ Verdichter Betriebsst. HKR', 'Verdichter Heizung', 'h'],
        ['BSZ Verdichter Betriebsst. WW', 'Verdichter Warmwasser', 'h'],
        ['BSZ Verdichter Schaltungen', 'Verdichter Schaltungen', ''],
        ['BSZ Verdichter akt. Laufzeit', 'Verdichter aktuelle Laufzeit', ''],
        ['BSZ HKP Betriebsstunden', 'Heizpumpe', 'h'],
        ['BSZ HKP Schaltung', 'Heizpumpe Schaltungen', ''],
        ['BSZ WWV Betriebsstunden', 'Warmwasservorrang', 'h'],
        ['BSZ WWV Schaltungen', 'Warmwasservorrang Schaltungen', ''],
        ['BSZ EQ Betriebsstunden', 'Energiequelle', 'h'],
        ['BSZ EQ Schaltungen', 'Energiequelle Schaltungen', ''],
        ['BSZ Abtau Betriebsstunden', 'Abtauung', 'h'],
        ['BSZ Abtau Schaltungen', 'Abtauungen', ''],
    ],
    'Energie' =>
    [
        ['WMZ_Heizung (kWh)', 'Wärme Heizung', 'kWh'],
        ['Stromz_Heizung (kWh)', 'Strom Heizung', 'kWh'],
        ['WMZ_Brauchwasser (kWh)', 'Wärme Warmwasser', 'kWh'],
        ['Stromz_Brauchwasser (kWh)', 'Strom Warmwasser', 'kWh'],
    ],
    'Grenzwerte und Kühlen' =>
    [
        ['HD Transm. Grenzwert', 'Hochdruck Grenze', 'bar'],
        ['ND Transm. Grenzwert', 'Niederdruck Grenze', 'bar'],
        ['HG Begrenzung Grenzwert', 'Heißgas Grenze', '°C'],
        ['KondTemp Grenzwert (C)', 'Kondensation Grenze', '°C'],
        ['Sauggas Grenzwert', 'Sauggas Grenze', '°C'],
        ['EQ Diff. Maximaltemp. (K)', 'Quelle max. Differenz', 'K'],
        ['EQ Aus. Minimaltemp. (K)', 'Quelle Austritt min.', '°C'],
        ['Abtaufreigabetemp. Verdampfung', 'Abtaufreigabe', '°C'],
        ['Abtauzeit maximal', 'Abtauzeit max.', 's'],
        ['Kuehlen', 'Kühlen', ''],
        ['Kuehlgrenze', 'Kühlgrenze', '°C'],
        ['Kuehlen RLT min.', 'Kühlen Rücklauf min.', '°C'],
    ],
];
// ENDE Weitere Werte //cld0003

// START Hinweis, womit der COP gerechnet wird //cld0038
require_once __DIR__ . "/json_hilfe.php";
$verbindung = lies_verbindung(__DIR__ . "/verbindung.json"); //cld0040
$cop_eingerichtet = ($verbindung['shelly_adresse'] !== "" || $verbindung['strom_quelle'] === "pumpe"); //cld0040 //cld0048
$cop_berechnung = "berechnet mit dem eingestellten Durchfluss.";
if($verbindung['durchfluss'] === "0") //cld0040
{
    $cop_berechnung = "berechnet mit dem Wärmezähler der Pumpe.";
}
// ENDE Hinweis //cld0038
// START Sprache und Stil //cld0062 //cld0063
$stil = lies_auswahl('stil', $stile);
$sprache = lies_auswahl('sprache', $sprachen);
$gebiet = "de-DE"; // wie Zahlen und Datum geschrieben werden
$komma = ",";
if($sprache === 'en')
{
    $gebiet = "en-GB";
    $komma = ".";
    ob_start('uebersetze_seite');
}
// ENDE Sprache und Stil //cld0062 //cld0063
?>
<!DOCTYPE html>
<html lang="<?php echo $sprache; ?>" data-stil="<?php echo $stil; ?>"> <!-- cld0062 cld0063 -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=0.8, minimum-scale=0.5, user-scalable=yes">
    <title>Heliotherm Control</title>
    <!-- START Als App installieren --> <!-- cld0013 -->
    <link rel="manifest" href="manifest.json">
    <link rel="icon" href="symbole/app-192.png">
    <link rel="apple-touch-icon" href="symbole/app-192.png">
    <meta name="theme-color" content="#0b1220">
    <!-- ENDE Als App installieren --> <!-- cld0013 -->
    <style>
        /* START Grunddesign */ /* cld0009 */
        /* START Stile: jeder setzt alle Werte, damit auch die Muster im Auswahlfenster stimmen. Neue auch in $stile eintragen */ /* cld0062 */
        :root, [data-stil="blau"] 
        { 
            --bg: #0b1220;
            --card: #141d2e;
            --karte: #141d2e;
            --feld: #1e2a40;
            --linie: #2a3852;
            --primary: #38bdf8;
            --auf-primary: #06202e;
            --text: #eef2f8;
            --leise: #9aa8bf;
            --matt: #64748b;
            --ok: #22c55e;
            --auf-ok: #052e13;
            --fehler: #dc2626;
            --fehler-text: #fca5a5;
            --meldung-ok: #14532d;
            --meldung-fehler: #991b1b;
            --werk: #fbbf24;
            --vergleich: #94a3b8;
            --warmwasser: #d97706;
            --rundung: 18px;
            --rundung-taste: 12px;
            --schrift: system-ui, -apple-system, Roboto, sans-serif; 
        }
        [data-stil="schwarz"] /* wenig Licht, gut fuer Dauerdisplays */
        { 
            --bg: #000000;
            --card: #0a0a0a;
            --karte: #000000;
            --feld: #1c1c1c;
            --linie: #333333;
            --primary: #2dd4bf;
            --auf-primary: #02231f;
            --text: #f5f5f5;
            --leise: #a3a3a3;
            --matt: #737373;
            --ok: #22c55e;
            --auf-ok: #052e13;
            --fehler: #dc2626;
            --fehler-text: #fca5a5;
            --meldung-ok: #14532d;
            --meldung-fehler: #991b1b;
            --werk: #fbbf24;
            --vergleich: #a3a3a3;
            --warmwasser: #d97706;
            --rundung: 10px;
            --rundung-taste: 8px;
            --schrift: system-ui, -apple-system, Roboto, sans-serif; 
        }
        [data-stil="hell"] 
        { 
            --bg: #e6ebf2;
            --card: #ffffff;
            --karte: #ffffff;
            --feld: #e2e8f0;
            --linie: #cbd5e1;
            --primary: #2563eb;
            --auf-primary: #ffffff;
            --text: #0f172a;
            --leise: #475569;
            --matt: #64748b;
            --ok: #4ade80;
            --auf-ok: #052e13;
            --fehler: #dc2626;
            --fehler-text: #b91c1c;
            --meldung-ok: #dcfce7;
            --meldung-fehler: #fee2e2;
            --werk: #b45309;
            --vergleich: #64748b;
            --warmwasser: #d97706;
            --rundung: 18px;
            --rundung-taste: 12px;
            --schrift: system-ui, -apple-system, Roboto, sans-serif; 
        }
        [data-stil="abend"] 
        { 
            --bg: #160d29;
            --card: #271a45;
            --karte: linear-gradient(135deg, #2b1b52, #4a1d4f);
            --feld: #43306e;
            --linie: #5b4590;
            --primary: #f0abfc;
            --auf-primary: #3b0a45;
            --text: #f8f2ff;
            --leise: #c4b5e3;
            --matt: #9d8cc4;
            --ok: #34d399;
            --auf-ok: #022c1e;
            --fehler: #dc2626;
            --fehler-text: #fca5a5;
            --meldung-ok: #065f46;
            --meldung-fehler: #991b1b;
            --werk: #fbbf24;
            --vergleich: #c4b5e3;
            --warmwasser: #e08a1e;
            --rundung: 26px;
            --rundung-taste: 20px;
            --schrift: system-ui, -apple-system, Roboto, sans-serif; 
        }
        [data-stil="papier"] 
        { 
            --bg: #ded1b8;
            --card: #faf3e3;
            --karte: #faf3e3;
            --feld: #ebdfc6;
            --linie: #cfbf9f;
            --primary: #00695f;
            --auf-primary: #ffffff;
            --text: #33281c;
            --leise: #6b5a43;
            --matt: #7a6a52;
            --ok: #86b36b;
            --auf-ok: #1a2e0f;
            --fehler: #b3261e;
            --fehler-text: #9b1c14;
            --meldung-ok: #dfeacb;
            --meldung-fehler: #f6d5cc;
            --werk: #b45309;
            --vergleich: #7a6a52;
            --warmwasser: #b45309;
            --rundung: 6px;
            --rundung-taste: 4px;
            --schrift: Georgia, "Noto Serif", serif; 
        }
        [data-stil="wald"] 
        { 
            --bg: #0b1710;
            --card: #15271c;
            --karte: #15271c;
            --feld: #22402e;
            --linie: #335a42;
            --primary: #bef264;
            --auf-primary: #1a2e05;
            --text: #eefbe9;
            --leise: #a3bfa9;
            --matt: #78977f;
            --ok: #34d399;
            --auf-ok: #022c1e;
            --fehler: #dc2626;
            --fehler-text: #fca5a5;
            --meldung-ok: #14532d;
            --meldung-fehler: #991b1b;
            --werk: #fbbf24;
            --vergleich: #a3bfa9;
            --warmwasser: #e08a1e;
            --rundung: 18px;
            --rundung-taste: 12px;
            --schrift: system-ui, -apple-system, Roboto, sans-serif; 
        }
        [data-stil="glut"] /* Akzent ist orange, deshalb Warmwasser hier blau */
        { 
            --bg: #140d0a;
            --card: #261a15;
            --karte: linear-gradient(160deg, #2c1d17, #1d1310);
            --feld: #432d23;
            --linie: #5e4032;
            --primary: #fb923c;
            --auf-primary: #2b1204;
            --text: #fff3ea;
            --leise: #cdb0a0;
            --matt: #9c8072;
            --ok: #4ade80;
            --auf-ok: #052e13;
            --fehler: #dc2626;
            --fehler-text: #fca5a5;
            --meldung-ok: #14532d;
            --meldung-fehler: #991b1b;
            --werk: #fde047;
            --vergleich: #cdb0a0;
            --warmwasser: #38bdf8;
            --rundung: 14px;
            --rundung-taste: 10px;
            --schrift: system-ui, -apple-system, Roboto, sans-serif; 
        }
        [data-stil="rose"] 
        { 
            --bg: #f3d9e1;
            --card: #fff8fa;
            --karte: #fff8fa;
            --feld: #f9dce5;
            --linie: #ecc0ce;
            --primary: #be185d;
            --auf-primary: #ffffff;
            --text: #3f1526;
            --leise: #7f4a5f;
            --matt: #8f6273;
            --ok: #86d3a0;
            --auf-ok: #0b3019;
            --fehler: #dc2626;
            --fehler-text: #b91c1c;
            --meldung-ok: #dcfce7;
            --meldung-fehler: #fecaca;
            --werk: #b45309;
            --vergleich: #8f6273;
            --warmwasser: #d97706;
            --rundung: 24px;
            --rundung-taste: 18px;
            --schrift: system-ui, -apple-system, Roboto, sans-serif; 
        }
        [data-stil="minze"] 
        { 
            --bg: #cfe9dc;
            --card: #f6fdf9;
            --karte: #f6fdf9;
            --feld: #d6efe2;
            --linie: #aedbc4;
            --primary: #047857;
            --auf-primary: #ffffff;
            --text: #0f2f23;
            --leise: #446b5a;
            --matt: #5c7f70;
            --ok: #6ee7a0;
            --auf-ok: #052e13;
            --fehler: #dc2626;
            --fehler-text: #b91c1c;
            --meldung-ok: #c9f7d8;
            --meldung-fehler: #fee2e2;
            --werk: #b45309;
            --vergleich: #5c7f70;
            --warmwasser: #d97706;
            --rundung: 18px;
            --rundung-taste: 12px;
            --schrift: system-ui, -apple-system, Roboto, sans-serif; 
        }
        [data-stil="retro"] /* wie ein alter gruener Bildschirm */
        { 
            --bg: #000000;
            --card: #051005;
            --karte: #051005;
            --feld: #0d260d;
            --linie: #1f5220;
            --primary: #7dff7d;
            --auf-primary: #032103;
            --text: #b6ffb6;
            --leise: #6fc56f;
            --matt: #4f954f;
            --ok: #39d353;
            --auf-ok: #021a06;
            --fehler: #dc2626;
            --fehler-text: #ff9d9d;
            --meldung-ok: #0c3f16;
            --meldung-fehler: #7f1d1d;
            --werk: #ffd84d;
            --vergleich: #6fc56f;
            --warmwasser: #e0a11e;
            --rundung: 3px;
            --rundung-taste: 2px;
            --schrift: "Courier New", "Roboto Mono", monospace; 
        }
        /* ENDE Stile */ /* cld0062 */
        body 
        { 
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            height: 100vh;
            height: 100dvh;
            max-width: 1100px;
            margin: auto;
            padding: 10px;
            overflow: hidden;
            font-family: var(--schrift);
            background: var(--bg);
            color: var(--text);
            transition: padding 1s ease-in-out;
        }
        h2, h3 
        { 
            margin: 0 0 10px 0;
            font-size: 1.05em;
            font-weight: 600; 
        }
        .main-layout 
        { 
            display: flex;
            gap: 12px;
            align-items: stretch; /* cld0033 */
        }
        .column-left, .column-right 
        { 
            box-sizing: border-box;
            background: var(--karte);
            padding: 16px;
            border-radius: var(--rundung); 
        }
        .column-left 
        { 
            flex: 1.2; 
        }
        .column-right 
        { 
            flex: 0.8;
            position: sticky;
            top: 0;
        }
        .einheit 
        { 
            font-size: 0.55em;
            font-style: normal;
            font-weight: 400;
            color: var(--leise); 
        }
        /* START Grosse Zahlen */
        .haupt-werte 
        { 
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* cld0015 */
        }
        .haupt-wert /* cld0014 */
        { 
            padding: 10px 6px 16px 6px;
            border-bottom: 1px solid var(--linie);
            text-align: center;
            font-size: min(1.9em, 7vw); /* cld0035 */
            white-space: nowrap; 
        }
        .haupt-wert span 
        { 
            display: block;
            margin-bottom: 4px;
            font-size: 0.45em;
            color: var(--leise); 
        }
        .haupt-wert b 
        { 
            font-weight: 600; 
        }
        /* START Werte mit Pfeilen direkt aendern */ /* cld0032 */
        .wert-aendern > div 
        { 
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px; 
        }
        /* Alle grossen Zahlen auf gleicher Hoehe, auch die ohne Pfeile */
        .start-anzeige .haupt-wert > div 
        { 
            line-height: max(44px, 1.2em); 
        }
        /* Raum Soll braucht wegen der Pfeile mehr Breite als die anderen */
        .start-anzeige .haupt-werte 
        { 
            grid-template-columns: 1.35fr 1fr; /* unter 1fr bliebe rechts Platz leer */ /* cld0035 cld0052 */
        }
        .start-anzeige .haupt-wert.wert-aendern > div 
        { 
            gap: clamp(12px, 1.6vw, 22px); 
        }
        .wert-pfeil 
        { 
            font-size: 1.4rem; /* cld0034 */
            color: var(--primary); 
        }
        .modus-zeile .wert-pfeil /* cld0034 */
        { 
            font-size: 16px; 
        }
        /* START Betriebsmodus im Fenster auswaehlen */ /* cld0054 */
        .start-zeilen .modus-knopf 
        { 
            width: 100%;
            min-height: 0;
            padding: 6px 0;
            background: none;
            color: inherit;
            font: inherit; 
        }
        .modus-auswahl 
        { 
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px; 
        }
        .modus-auswahl button 
        { 
            min-height: 52px;
            padding: 4px;
            font-size: 1em; 
        }
        .modus-auswahl button.aktiv 
        { 
            background: var(--primary);
            color: var(--auf-primary); 
        }
        /* ENDE Betriebsmodus im Fenster auswaehlen */ /* cld0054 */
        /* START Wert mit Zifferntasten eingeben */ /* cld0059 */
        .start-anzeige .haupt-wert .wert-knopf 
        { 
            min-height: 0;
            padding: 0;
            background: none;
            color: inherit;
            font: inherit;
            white-space: nowrap; 
        }
        .verlauf-fenster.eingabe-fenster 
        { 
            max-width: 380px; 
        }
        .eingabe-zahl 
        { 
            padding: 8px 16px;
            border: 1px solid var(--linie);
            border-radius: var(--rundung-taste);
            background: var(--bg);
            font-size: 2.4em;
            font-weight: 600;
            line-height: 1.2;
            text-align: right; 
        }
        /* Noch nichts getippt: der bisherige Wert steht blass da */
        .eingabe-zahl.eingabe-alt 
        { 
            color: var(--leise); 
        }
        .eingabe-hinweis 
        { 
            margin: 8px 0 12px 0;
            color: var(--leise); 
        }
        .eingabe-hinweis.eingabe-falsch 
        { 
            color: var(--fehler-text);
            font-weight: 600; 
        }
        .eingabe-tasten 
        { 
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px; 
        }
        .eingabe-tasten button 
        { 
            min-height: 58px;
            padding: 0;
            font-size: 1.5em; 
        }
        /* ENDE Wert mit Zifferntasten eingeben */ /* cld0059 */
        .wert-geaendert 
        { 
            color: var(--primary); 
        }
        .start-zeilen .zeile 
        { 
            align-items: center;
            min-height: 46px;
            padding: 5px 2px;
            font-size: 1.1em; 
        }
        .start-zeilen .zeile span 
        { 
            font-size: 1em; 
        }
        .start-zeilen .einheit 
        { 
            font-size: 0.9em; 
        }
        /* Feste Breite, sonst wandern die Pfeile beim Tippen unter dem Finger weg */
        .start-zeilen .wert-aendern > div > div 
        { 
            min-width: 4.2em;
            text-align: center;
            white-space: nowrap; 
        }
        /* Betriebsmodus mittig, der Name steht hochkant darueber und im Querformat links daneben */
        .start-zeilen .modus-zeile 
        { 
            position: relative;
            flex-direction: column;
            justify-content: center;
            padding: 8px 2px 10px 2px; 
        }
        .start-zeilen .modus-zeile span 
        { 
            flex: none; 
        }
        .start-zeilen .modus-zeile > div > div 
        { 
            min-width: 8.6em;
            font-size: 1.35em; 
        }
        .start-anzeige .haupt-wert span 
        { 
            font-size: 0.52em; 
        }
        .start-anzeige .haupt-wert .einheit /* cld0035 */
        { 
            font-size: 0.65em; 
        }
        /* Aussen ist nur zum Ablesen da, deshalb kleiner als die anderen */ /* cld0052 */
        .haupt-aussen b 
        { 
            font-size: 0.68em; 
        }
        .start-anzeige .haupt-wert.haupt-aussen .einheit 
        { 
            font-size: 0.55em; 
        }
        /* Ohne COP sind es nur drei Werte */ /* cld0040 */
        .haupt-werte.ohne-cop > .haupt-aussen /* cld0052 */
        { 
            grid-column: 1 / -1; 
        }
        .nur-vorlesen 
        { 
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip-path: inset(50%); 
        }
        @media (min-width: 769px) 
        { 
            .start-anzeige .haupt-werte { grid-template-columns: 1.35fr 1fr 0.9fr 0.7fr; } /* cld0052 */
            .start-anzeige .haupt-werte.ohne-cop { grid-template-columns: 1.35fr 1fr 0.7fr; } /* cld0040 cld0052 */
            .haupt-werte.ohne-cop > .haupt-aussen { grid-column: auto; } /* cld0040 cld0052 */
            .start-zeilen { display: grid; grid-template-columns: 1fr 1fr; column-gap: 32px; } 
            .start-zeilen .modus-zeile { grid-column: 1 / span 2; } 
            .start-zeilen .modus-zeile span { position: absolute; left: 2px; } 
        }
        /* ENDE Werte mit Pfeilen direkt aendern */ /* cld0032 */
        /* ENDE Grosse Zahlen */
        /* START Zeilen: links Name, rechts Wert */
        .zeile, .werte-gruppe .card 
        { 
            display: flex;
            align-items: baseline;
            gap: 4px;
            padding: 11px 2px;
            border-bottom: 1px solid var(--linie); 
        }
        .zeile span, .werte-gruppe .card span 
        { 
            flex: 1;
            font-size: 0.9em;
            color: var(--leise); 
        }
        .zeile b, .werte-gruppe .card b 
        { 
            font-weight: 600; 
        }
        /* ENDE Zeilen */
        /* START Zustand: AN, AUS, Stoerung */
        .zustaende 
        { 
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-top: 14px; 
        }
        .zustand 
        { 
            text-align: center; 
        }
        .zustand span 
        { 
            display: block;
            margin-bottom: 5px;
            font-size: 0.75em;
            color: var(--leise); 
        }
        .status-pill 
        { 
            padding: 6px 2px;
            border-radius: 99px;
            font-size: 0.75em;
            font-weight: 600;
            background: var(--feld);
            color: var(--leise); 
        }
        .active 
        { 
            background: var(--ok);
            color: var(--auf-ok); 
        }
        /* ENDE Zustand */
        /* START Kachel Stoerung */ /* cld0001 */
        .stoerung 
        { 
            background: var(--fehler);
            color: white; 
        }
        /* ENDE Kachel Stoerung */ /* cld0001 */
        .control-group 
        { 
            margin-bottom: 14px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--linie); 
        }
        label 
        { 
            display: block;
            margin-bottom: 6px;
            font-size: 0.9em;
            color: var(--leise); 
        }
        input, button 
        { 
            box-sizing: border-box;
            width: 100%;
            min-height: 44px;
            padding: 5px 10px;
            border: none;
            border-radius: var(--rundung-taste);
            font-family: inherit;
            font-size: 1em;
            background: var(--feld);
            color: var(--text); 
        }
        button 
        { 
            font-weight: 600;
            cursor: pointer;
            touch-action: manipulation; 
        }
        button:active 
        { 
            filter: brightness(1.25); 
        }
        /* START Runde Tasten: jede Stelle setzt nur die Groesse --rund */ /* cld0061 */
        .wert-pfeil, .btn-step 
        { 
            --rund: 46px;
            flex: none;
            justify-self: center;
            width: var(--rund);
            height: var(--rund);
            min-height: 0;
            padding: 0;
            border-radius: 50%;
            line-height: 1; 
        }
        /* ENDE Runde Tasten */ /* cld0061 */
        /* START Zeichen auf den runden Tasten, als Form gezeichnet und damit in jeder Schrift mittig */ /* cld0066 */
        .zeichen 
        { 
            display: block;
            width: 16px;
            height: 16px;
            margin: auto;
            background: currentColor; 
        }
        .zeichen-minus 
        { 
            clip-path: polygon(0 42%, 100% 42%, 100% 58%, 0 58%); 
        }
        .zeichen-plus 
        { 
            clip-path: polygon(42% 0, 58% 0, 58% 42%, 100% 42%, 100% 58%, 58% 58%, 58% 100%, 42% 100%, 42% 58%, 0 58%, 0 42%, 42% 42%); 
        }
        .zeichen-links 
        { 
            clip-path: polygon(2% 50%, 86% 6%, 86% 94%); 
        }
        .zeichen-rechts 
        { 
            clip-path: polygon(98% 50%, 14% 6%, 14% 94%); 
        }
        .zeichen-zurueck 
        { 
            clip-path: polygon(58% 4%, 70% 15%, 38% 50%, 70% 85%, 58% 96%, 16% 50%); 
        }
        .zeichen-vor 
        { 
            clip-path: polygon(42% 4%, 30% 15%, 62% 50%, 30% 85%, 42% 96%, 84% 50%); 
        }
        /* ENDE Zeichen auf den runden Tasten */ /* cld0066 */
        .btn-senden 
        { 
            min-height: 48px;
            background: var(--primary);
            color: var(--auf-primary);
            font-size: 1.1em; 
        }
        .befehl-zeile 
        { 
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px; 
        }
        .befehl-zeile label 
        { 
            flex: 1;
            margin: 0; 
        }
        .befehl-zeile .stepper 
        { 
            width: 210px; 
        }
        .befehl-zeile .regler-wert /* cld0010 */
        { 
            flex: 1;
            text-align: center; 
        }
        .stepper 
        { 
            display: flex;
            gap: 4px;
            align-items: center; 
        }
        .btn-step 
        { 
            font-size: 1.4rem; /* cld0034 */
            color: var(--primary); /* cld0034 */
        }
        /* ENDE Grunddesign */ /* cld0009 */
        /* START Weitere Werte */ /* cld0003 */
        .werte-gruppe 
        { 
            background: var(--karte);
            border-radius: var(--rundung);
            padding: 16px;
            margin-bottom: 12px; 
        }
        .werte-gruppe .grid 
        { 
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            column-gap: 30px; 
        }
        .detail-info 
        { 
            margin-top: 8px;
            font-size: 0.85em;
            color: var(--leise); 
        }
        .werte-gruppe .nicht-belegt 
        { 
            display: none; 
        }
        /* ENDE Weitere Werte */ /* cld0003 */

        /* START Drei Seiten zum Wischen */ /* cld0005 */
        .rahmen 
        { 
            flex: 1;
            min-height: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: transform 1s ease-in-out;
            will-change: transform; 
        }
        [hidden] /* cld0040 */
        { 
            display: none !important; 
        }
        .seiten-nav 
        { 
            display: flex;
            gap: 4px;
            padding: 4px;
            background: var(--karte);
            border-radius: var(--rundung); 
        }
        .seiten-nav button 
        { 
            padding: 5px 2px; /* cld0011 */
            font-size: min(0.95em, 3.4vw); /* cld0011 cld0065 */
            background: transparent;
            color: var(--leise); 
        }
        .seiten-nav button.aktiv 
        { 
            background: var(--feld);
            color: var(--primary); 
        }
        /* START Zahnrad */ /* cld0065 */
        .seiten-nav .nav-zahnrad 
        { 
            flex: none;
            width: clamp(36px, 11vw, 48px); 
        }
        .nav-zahnrad svg 
        { 
            display: block;
            width: 26px;
            height: 26px;
            margin: auto;
            fill: none;
            stroke: currentColor; 
        }
        .zahnrad-zaehne 
        { 
            stroke-width: 3.4;
            stroke-dasharray: 3.73; /* Umfang durch 16: 8 Zaehne und 8 Luecken */
        }
        .zahnrad-ring 
        { 
            stroke-width: 4.4; 
        }
        /* ENDE Zahnrad */ /* cld0065 */
        .seiten 
        { 
            flex: 1;
            min-height: 0;
            display: flex;
            gap: 12px;
            overflow-x: auto;
            overflow-y: hidden;
            scroll-snap-type: x mandatory;
            scrollbar-width: none; 
        }
        .seiten::-webkit-scrollbar 
        { 
            display: none; 
        }
        .seite 
        { 
            flex: 0 0 100%;
            box-sizing: border-box;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: none;
            scroll-snap-align: start;
            scroll-snap-stop: always; 
        }
        /* ENDE Drei Seiten zum Wischen */ /* cld0005 */
        /* START Diagramm Heizkurve */ /* cld0004 */
        #heizkurve-bild 
        { 
            display: block;
            width: 100%; 
        }
        .kurve-gitter 
        { 
            stroke: var(--linie);
            stroke-width: 1; 
        }
        .kurve-text 
        { 
            fill: var(--leise);
            font-size: 11px; 
        }
        .kurve-wert 
        { 
            fill: var(--text);
            font-size: 14px;
            font-weight: bold;
            paint-order: stroke;
            stroke: var(--card);
            stroke-width: 4; 
        }
        .kurve-flaeche 
        { 
            fill: var(--primary);
            fill-opacity: 0.12; 
        }
        .kurve-linie 
        { 
            fill: none;
            stroke: var(--primary);
            stroke-width: 3;
            stroke-linejoin: round;
            stroke-linecap: round; 
        }
        .kurve-standard 
        { 
            fill: none;
            stroke: var(--vergleich);
            stroke-width: 1.5;
            stroke-dasharray: 6 4; 
        }
        /* START Kurve vom Werk und Erklaerung */ /* cld0031 */
        .kurve-werk 
        { 
            fill: none;
            stroke: var(--werk);
            stroke-width: 1;
            stroke-opacity: 0.8; 
        }
        .kurve-legende .legende-werk 
        { 
            border-top: 1px solid var(--werk); 
        }
        .kurve-erklaerung b 
        { 
            color: var(--text); 
        }
        .kurve-erklaerung span 
        { 
            display: block; 
        }
        /* ENDE Kurve vom Werk und Erklaerung */ /* cld0031 */
        .kurve-punkt 
        { 
            fill: var(--primary);
            stroke: var(--card);
            stroke-width: 2; 
        }
        /* START Punkte ziehen */ /* cld0008 */
        .kurve-rahmen 
        { 
            position: relative;
            max-width: 640px;
            margin: 8px auto 0 auto; 
        }
        .kurve-griff 
        { 
            position: absolute;
            width: 60px;
            height: 60px;
            transform: translate(-50%, -50%);
            cursor: pointer;
            user-select: none;
            -webkit-user-select: none;
            -webkit-touch-callout: none; 
        }
        .kurve-punkt-aktiv 
        { 
            fill: var(--text); 
        }
        /* ENDE Punkte ziehen */ /* cld0008 */
        /* START Kurve erst nach Rueckfrage bearbeiten */ /* cld0022 */
        .kurve-frei .kurve-griff 
        { 
            cursor: ns-resize;
            touch-action: none; /* nur auf den Punkten, sonst ginge das Wischen nicht mehr */
        }
        .kurve-frage 
        { 
            position: fixed;
            left: 50%;
            bottom: 20px;
            transform: translateX(-50%);
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 12px 12px 18px;
            border: 1px solid var(--linie);
            border-radius: var(--rundung);
            background: var(--karte);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.6);
            font-weight: 600;
            white-space: nowrap; 
        }
        .kurve-frage[hidden] 
        { 
            display: none; 
        }
        .kurve-frage button 
        { 
            min-height: 48px;
            padding: 0 22px; 
        }
        .kurve-frage .btn-senden 
        { 
            width: auto;
            margin: 0; 
        }
        /* ENDE Kurve erst nach Rueckfrage bearbeiten */ /* cld0022 */
        .kurve-zeiger 
        { 
            stroke: var(--vergleich);
            stroke-width: 1; 
        }
        .kurve-legende 
        { 
            display: flex;
            flex-wrap: wrap;
            gap: 4px 18px;
            margin-top: 8px;
            font-size: 0.8em;
            color: var(--leise); 
        }
        .kurve-legende i 
        { 
            display: inline-block;
            width: 20px;
            margin-right: 6px;
            vertical-align: middle;
            border-top: 3px solid var(--primary); 
        }
        .kurve-legende .legende-standard 
        { 
            border-top: 2px dashed var(--vergleich); 
        }
        /* ENDE Diagramm Heizkurve */ /* cld0004 */

        /* START Heizkurve einstellen */ /* cld0006 */
        .regler-wert 
        { 
            font-size: 1.5em;
            font-weight: 600; /* cld0034 */
            white-space: nowrap; /* cld0034 */
        }
        /* Grad klein und hell daneben, wie auf der Startseite */ /* cld0034 */
        .regler-wert .einheit 
        { 
            font-size: 0.65em; 
        }
        .regler-wert .regler-text /* cld0034 */
        { 
            display: block;
            font-size: 0.65em;
            line-height: 1.15;
            white-space: normal; 
        }
        /* START Regler unter dem Diagramm */ /* cld0033 */
        .regler-reihe 
        { 
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px 10px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--linie); 
        }
        .regler 
        { 
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-areas: "name name" "wert wert" "minus plus";
            align-items: center;
            gap: 4px 6px;
            text-align: center; 
        }
        .regler > span 
        { 
            grid-area: name;
            font-size: 0.9em;
            color: var(--leise);
            white-space: nowrap; 
        }
        .regler .regler-wert 
        { 
            grid-area: wert; 
        }
        .regler .btn-step 
        { 
            grid-area: minus; 
        }
        .regler .btn-step:last-child 
        { 
            grid-area: plus; 
        }
        .regler-versatz 
        { 
            grid-column: 1 / -1;
            grid-template-columns: 1fr 1.4fr 1fr;
            grid-template-areas: "name name name" "minus wert plus"; 
        }
        @media (min-width: 769px) 
        { 
            .regler-reihe { grid-template-columns: repeat(4, 1fr); } 
            .regler-versatz { grid-column: auto; grid-template-columns: 1fr 1fr; grid-template-areas: "name name" "wert wert" "minus plus"; } /* cld0061 */
            .regler .regler-wert { font-size: 1.15em; } 
        }
        /* ENDE Regler unter dem Diagramm */ /* cld0033 */
        .kurve-tasten 
        { 
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-top: 8px; 
        }
        .kurve-tasten button 
        { 
            font-size: 0.85em; 
        }
        button:disabled 
        { 
            opacity: 0.4;
            cursor: default; 
        }
        /* ENDE Heizkurve einstellen */ /* cld0006 */

        /* START Gespeicherte Einstellungen */ /* cld0007 */
        .einstellungen 
        { 
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--linie); 
        }
        #einstellungen-liste 
        { 
            margin-bottom: 14px; 
        }
        .einstellung 
        { 
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 0;
            border-bottom: 1px solid var(--linie); 
        }
        .einstellung-text 
        { 
            flex: 1;
            min-width: 0;
            overflow-wrap: anywhere; 
        }
        .einstellung-text small 
        { 
            display: block;
            color: var(--leise); 
        }
        .einstellung button 
        { 
            width: auto;
            font-size: 0.85em; 
        }
        button.sicher 
        { 
            background: var(--fehler); 
        }
        .einstellung-neu 
        { 
            display: flex;
            gap: 8px;
            margin-top: 10px; 
        }
        .einstellung-neu input 
        { 
            flex: 1;
            min-width: 0; 
        }
        .einstellung-neu button 
        { 
            width: auto; 
        }
        /* ENDE Gespeicherte Einstellungen */ /* cld0007 */

        /* START Seite Zeiten */ /* cld0010 */
        .auswahl 
        { 
            display: flex;
            gap: 6px;
            margin-bottom: 12px; 
        }
        .auswahl button 
        { 
            padding: 5px 2px;
            font-size: 0.85em;
            color: var(--leise); 
        }
        .auswahl button.aktiv 
        { 
            background: var(--primary);
            color: var(--auf-primary); 
        }
        .zeit-gruppe 
        { 
            padding: 10px 0;
            cursor: pointer; 
        }
        .zeit-kopf 
        { 
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 6px;
            font-size: 0.9em; 
        }
        .zeit-kopf span 
        { 
            color: var(--leise);
            text-align: right; 
        }
        .zeit-balken 
        { 
            position: relative;
            height: 22px;
            overflow: hidden;
            background: var(--feld);
            border-radius: 7px; 
        }
        .zeit-balken i 
        { 
            position: absolute;
            top: 0;
            bottom: 0;
            background: var(--primary); 
        }
        .zeit-skala 
        { 
            display: flex;
            justify-content: space-between;
            font-size: 0.7em;
            color: var(--leise); 
        }
        .zeit-editor 
        { 
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid var(--linie); 
        }
        .zeit-fenster 
        { 
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px; 
        }
        .zeit-fenster select 
        { 
            flex: 1;
            min-width: 0;
            min-height: 44px;
            padding: 5px 8px;
            border: none;
            border-radius: var(--rundung-taste);
            font-family: inherit;
            font-size: 1.1em;
            background: var(--feld);
            color: var(--text); 
        }
        /* Eigener Pfeil, weil der vom Browser Platz braucht und die Uhrzeit aus der Mitte schiebt */ /* cld0019 */
        .zeit-fenster select 
        { 
            appearance: none;
            text-align: center;
            text-align-last: center;
        }
        /* START Pfeil zum Aufklappen, liegt ueber dem Feld und laesst das Tippen durch */ /* cld0067 cld0068 */
        .zeit-wahl 
        { 
            --pfeil-rand: 11%; /* je breiter das Feld, desto weiter weg vom Rand */
            position: relative;
            flex: 1;
            display: flex;
            min-width: 0; 
        }
        .zeit-wahl .zeichen 
        { 
            position: absolute;
            top: 0;
            bottom: 0;
            right: var(--pfeil-rand);
            width: 18px;
            height: 12px;
            margin: auto 0;
            background: var(--primary);
            clip-path: polygon(0 0, 100% 0, 50% 100%);
            pointer-events: none; 
        }
        /* ENDE Pfeil zum Aufklappen */ /* cld0067 cld0068 */
        .zeit-fenster button 
        { 
            width: 48px;
            font-size: 1.2em; 
        }
        .versteckt 
        { 
            display: none; 
        }
        /* ENDE Seite Zeiten */ /* cld0010 */

        /* START Seite COP */ /* cld0011 */
        #cop-bild 
        { 
            display: block;
            width: 100%; 
        }
        .cop-tag 
        { 
            flex: 1;
            text-align: center;
            font-weight: 600; 
        }
        .cop-warmwasser 
        { 
            fill: var(--warmwasser);
            fill-opacity: 0.25; 
        }
        .cop-linie 
        { 
            fill: none;
            stroke: var(--primary);
            stroke-width: 1.4; /* cld0051 */
            stroke-linejoin: round;
            stroke-linecap: round; 
        }
        .kurve-legende .legende-warmwasser 
        { 
            height: 10px;
            border: none;
            background: var(--warmwasser);
            opacity: 0.5; 
        }
        .cop-zahlen 
        { 
            margin-bottom: 14px; 
        }
        /* ENDE Seite COP */ /* cld0011 */

        /* START Verlauf als Graph */ /* cld0024 */
        .antippbar 
        { 
            cursor: pointer;
            touch-action: manipulation; 
        }
        .antippbar:active 
        { 
            filter: brightness(1.25); 
        }
        /* START Kleine Kurve zeigt, dass es ein Diagramm gibt */ /* cld0050 */
        .kurve 
        { 
            display: block;
            width: 72%;
            height: 24px;
            margin: 4px auto 0 auto;
            overflow: visible; 
        }
        .kurve:empty 
        { 
            visibility: hidden; 
        }
        .kurve-linie 
        { 
            fill: none;
            stroke: var(--primary);
            stroke-opacity: 0.45; /* cld0051 */
            stroke-width: 1.1; /* cld0051 */
            stroke-linejoin: round;
            vector-effect: non-scaling-stroke; 
        }
        .kurve-flaeche 
        { 
            fill: var(--primary);
            fill-opacity: 0.08; /* cld0051 */
        }
        .haupt-wert.antippbar 
        { 
            padding-bottom: 8px; 
        }
        .zeile .kurve 
        { 
            flex: 0 1 36%;
            width: auto;
            min-width: 0;
            height: 28px;
            margin: 0 14px; 
        }
        /* ENDE Kleine Kurve */ /* cld0050 */
        .verlauf-fenster 
        { 
            box-sizing: border-box;
            width: calc(100% - 20px);
            max-width: 760px;
            padding: 16px;
            border: 1px solid var(--linie);
            border-radius: var(--rundung);
            background: var(--karte);
            color: var(--text); 
        }
        .verlauf-fenster::backdrop 
        { 
            background: rgba(0, 0, 0, 0.7); 
        }
        .verlauf-kopf 
        { 
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px; 
        }
        .verlauf-kopf h2 
        { 
            margin: 0; 
        }
        .verlauf-kopf button 
        { 
            width: auto;
            padding: 0 18px; 
        }
        #verlauf-bild 
        { 
            display: block;
            width: 100%;
            margin-top: 10px;
            touch-action: none; /* der Finger liest Werte ab */
        }
        /* ENDE Verlauf als Graph */ /* cld0024 */

        /* START Anleitung, Adressen und Ports */ /* cld0036 */
        .info-tasten 
        { 
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px; 
        }
        .info-tasten .btn-senden 
        { 
            margin: 0; 
        }
        .verbindung-felder button /* cld0038 */
        { 
            width: 100%;
            padding: 0;
            font-size: 0.9em; 
        }
        .feld-breit /* cld0038 */
        { 
            grid-column: 1 / -1; 
        }
        .fenster-inhalt p + p, .fenster-inhalt p + ul, .fenster-inhalt ul + p /* cld0038 */
        { 
            margin-top: 6px; 
        }
        .messen-wert /* cld0039 */
        { 
            margin: 6px 0 14px 0;
            font-weight: 600; 
        }
        #messen-ergebnis /* cld0039 */
        { 
            margin-bottom: 2px; /* cld0041 */
            min-height: 1.4em;
            font-size: 1.3em;
            color: var(--primary); 
        }
        #messen-bedingungen:empty /* cld0039 */
        { 
            display: none; 
        }
        .messen-tasten /* cld0039 */
        { 
            margin: 10px 0; 
        }
        #messen-abbrechen, #messen-uebernehmen, #messen-anleitung /* cld0039 */
        { 
            width: 100%;
            margin: 0 0 10px 0; 
        }
        .verbindung-felder select /* cld0039 */
        { 
            box-sizing: border-box;
            width: 100%;
            min-height: 44px;
            padding: 0 10px;
            border: none;
            border-radius: var(--rundung-taste);
            background: var(--feld);
            color: var(--text);
            font: inherit; 
        }
        .beispiele code /* cld0047 */
        { 
            display: block;
            margin: 2px 0 8px 0;
            padding: 6px 10px;
            border-radius: 8px;
            background: var(--feld);
            overflow-wrap: anywhere;
            user-select: all; 
        }
        .schalter-zeile /* cld0045 */
        { 
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 12px;
            margin-bottom: 12px;
            border-bottom: 1px solid var(--linie); 
        }
        .schalter-zeile .auswahl /* cld0045 */
        { 
            flex: none;
            width: 150px;
            margin: 0; 
        }
        .schalter-zeile .auswahl button /* cld0045 */
        { 
            flex: 1;
            min-height: 44px;
            font-size: 1em; 
        }
        .schalter-zeile .sprach-auswahl /* cld0063 */
        { 
            width: 210px; 
        }
        .schalter-zeile .auswahl button.aktiv.aus /* cld0045 */
        { 
            background: #f59e0b;
            color: #0b1220; /* cld0062 */
        }
        .verbindung-felder .schalter-zeile /* cld0046 */
        { 
            flex-wrap: wrap; /* schmale Handys: Tasten unter den Text */
            margin: 4px 0 0 0;
            padding: 12px 0 0 0;
            border-top: 1px solid var(--linie);
            border-bottom: none; 
        }
        .verbindung-felder .schalter-zeile > div:first-child /* cld0046 */
        { 
            flex: 1 1 220px; 
        }
        .verbindung-felder .schalter-zeile .auswahl /* cld0046 */
        { 
            width: 230px; 
        }
        .verbindung-felder .schalter-zeile .auswahl button /* cld0046 */
        { 
            font-size: 0.85em;
            white-space: nowrap; 
        }
        .verbindung-felder #messen-knopf /* cld0046 */
        { 
            min-height: 44px; 
        }
        .schalter-zeile .detail-info /* cld0045 */
        { 
            margin: 0; 
        }
        /* START Exportieren und importieren */ /* cld0053 */
        .sicherung .info-tasten 
        { 
            margin-top: 10px; 
        }
        #sicherung-weiter 
        { 
            width: 100%;
            margin: 12px 0 0 0; 
        }
        .import-tasten /* cld0057 */
        { 
            display: grid;
            gap: 10px; 
        }
        .import-tasten button /* cld0057 */
        { 
            width: 100%;
            min-height: 48px;
            margin: 0;
            font-size: 1em; 
        }
        #sicherung-meldung 
        { 
            min-height: 1.4em;
            margin: 10px 0 0 0;
            font-size: 1em;
            color: var(--text); 
        }
        /* ENDE Exportieren und importieren */ /* cld0053 */
        .einstellungen-seite /* cld0069 */
        { 
            line-height: 1.4; 
        }
        .einstellungen-seite .werte-gruppe > .schalter-zeile:last-of-type /* cld0069 */
        { 
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none; 
        }
        .text-knopf /* cld0043 */
        { 
            display: inline;
            width: auto;
            min-height: 0;
            padding: 6px 0;
            background: none;
            color: var(--primary);
            text-decoration: underline; 
        }
        /* START Laufende Messung */ /* cld0042 */
        .messung-balken 
        { 
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            padding: 5px 6px 5px 12px;
            border: 1px solid #f59e0b;
            border-radius: var(--rundung-taste);
            background: rgba(245, 158, 11, 0.15);
            font-size: 0.9em;
            line-height: 1.25; 
        }
        .messung-balken-text 
        { 
            flex: 1; 
        }
        .messung-balken button 
        { 
            flex: none;
            width: auto;
            min-height: 34px;
            padding: 0 14px;
            font-size: 0.95em; 
        }
        .messung-punkt 
        { 
            flex: none;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #f59e0b;
            animation: messung-blinken 1.6s ease-in-out infinite; 
        }
        @keyframes messung-blinken 
        { 
            50% { opacity: 0.25; } 
        }
        .verlauf-fenster.messung-frage 
        { 
            max-width: 520px;
            border-color: #f59e0b; 
        }
        .messung-frage h2, .messung-frage p 
        { 
            margin: 0 0 12px 0;
            line-height: 1.4; 
        }
        .verbindung-felder .messen-laeuft 
        { 
            background: #f59e0b;
            color: #0b1220; 
        }
        #messen-fortschritt 
        { 
            width: 100%;
            height: 14px;
            margin-bottom: 14px;
            accent-color: #f59e0b; 
        }
        /* ENDE Laufende Messung */ /* cld0042 */
        #messen-schaetzen /* cld0041 */
        { 
            margin: 12px 0; 
        }
        #messen-schaetzen summary /* cld0041 */
        { 
            padding: 6px 0;
            color: var(--primary);
            cursor: pointer; 
        }
        #messen-rechnen label /* cld0039 */
        { 
            margin-top: 10px; 
        }
        #messen-fluss /* cld0039 cld0041 */
        { 
            box-sizing: border-box;
            width: 100%; 
        }
        .verbindung-tasten /* cld0037 */
        { 
            grid-template-columns: repeat(3, 1fr); 
        }
        .verbindung-tasten button /* cld0037 */
        { 
            padding: 4px;
            font-size: min(0.9em, 3.5vw); /* cld0069 */
        }
        #verbindung-meldung /* cld0037 */
        { 
            font-size: 1em;
            color: var(--text); 
        }
        .fenster-inhalt 
        { 
            min-height: 0;
            overflow-y: auto;
            line-height: 1.4; 
        }
        .fenster-inhalt h3 
        { 
            margin: 18px 0 6px 0; /* cld0044 */
            color: var(--primary); /* cld0044 */
        }
        .info-hinweis h3 /* cld0044 */
        { 
            margin-top: 10px;
            color: var(--text); 
        }
        .fenster-inhalt h4 /* cld0044 */
        { 
            margin: 10px 0 2px 0; 
        }
        .fenster-inhalt p 
        { 
            margin: 0; 
        }
        .fenster-inhalt ul, .fenster-inhalt ol 
        { 
            margin: 0;
            padding-left: 22px; 
        }
        .fenster-inhalt li 
        { 
            margin-bottom: 4px; 
        }
        .info-hinweis /* cld0040 */
        { 
            margin-top: 12px;
            padding: 2px 14px 12px 14px;
            border: 1px solid var(--linie);
            border-left: 4px solid #f59e0b;
            border-radius: 10px; 
        }
        .fenster-inhalt a 
        { 
            color: var(--primary); 
        }
        .verbindung-felder 
        { 
            display: grid;
            grid-template-columns: 1fr 90px;
            gap: 10px;
            align-items: end;
            margin-bottom: 14px; 
        }
        .verbindung-felder input 
        { 
            box-sizing: border-box;
            width: 100%; 
        }
        /* ENDE Anleitung, Adressen und Ports */ /* cld0036 */

        /* START Diagramme auf Tag, Woche oder Monat umschalten */ /* cld0029 */
        .cop-balken 
        { 
            fill: var(--primary);
            fill-opacity: 0.75; 
        }
        .cop-balken-gewaehlt 
        { 
            fill-opacity: 1;
            stroke: var(--text);
            stroke-width: 1.5; 
        }
        .verlauf-spanne 
        { 
            stroke: var(--primary);
            stroke-opacity: 0.3;
            stroke-width: 5;
            stroke-linecap: round; 
        }
        .verlauf-punkt 
        { 
            fill: var(--primary); 
        }
        /* ENDE Diagramme auf Tag, Woche oder Monat umschalten */ /* cld0029 */
        /* START Leistung auf der Startseite */ /* cld0027 */
        #start-leistung 
        { 
            font-size: 1.9em;
            line-height: 1.15; 
        }
        /* ENDE Leistung auf der Startseite */ /* cld0027 */
        /* START Stil auswaehlen */ /* cld0062 */
        .stil-auswahl 
        { 
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
            padding: 5px; /* Platz fuer den Rahmen der gewaehlten Kachel */
        }
        .stil-kachel 
        { 
            padding: 10px;
            border: 2px solid var(--linie);
            border-radius: var(--rundung);
            background: var(--karte);
            color: var(--text);
            font-family: var(--schrift);
            text-align: center; 
        }
        .stil-kachel[aria-pressed="true"] 
        { 
            outline: 3px solid var(--primary);
            outline-offset: 1px; 
        }
        .stil-kachel > * 
        { 
            display: block; 
        }
        .stil-name 
        { 
            color: var(--leise); 
        }
        .stil-zahl 
        { 
            margin: 4px 0;
            font-size: 1.7em; 
        }
        .stil-kachel .kurve 
        { 
            width: 90%; 
        }
        .stil-muster 
        { 
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 8px; 
        }
        .stil-muster span 
        { 
            flex: none;
            width: 34px;
            border-radius: 50%;
            background: var(--feld);
            color: var(--primary);
            padding: 9px 0;
            box-sizing: border-box; 
        }
        .stil-muster .status-pill 
        { 
            padding: 7px 8px;
            font-size: 0.8em;
            font-style: normal; 
        }
        /* START Eigene Farben waehlen */ /* cld0064 */
        .farb-auswahl 
        { 
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
            gap: 12px;
            padding: 12px 5px 5px 5px; 
        }
        .farb-auswahl[hidden] 
        { 
            display: none; 
        }
        .farb-auswahl label 
        { 
            margin: 0; 
        }
        .farb-auswahl input 
        { 
            display: block;
            margin-top: 4px;
            padding: 4px;
            border: 1px solid var(--linie);
            cursor: pointer; 
        }
        .farb-auswahl .detail-info, .farb-auswahl button 
        { 
            grid-column: 1 / -1;
            margin: 0; 
        }
        /* ENDE Eigene Farben waehlen */ /* cld0064 */
        /* ENDE Stil auswaehlen */ /* cld0062 */
        /* START Grosse Ablesewerte und Rueckmeldungen */ /* cld0026 */
        .ablese-kasten 
        { 
            fill: var(--bg);
            fill-opacity: 0.94;
            stroke: var(--primary);
            stroke-width: 1.5; 
        }
        .ablese-gross 
        { 
            fill: var(--text);
            font-size: 19px; /* cld0060 */
            font-weight: 700; 
        }
        .ablese-klein 
        { 
            fill: var(--text);
            font-size: 11px; /* cld0060 */
        }
        .kurve-wert-aktiv 
        { 
            font-size: 20px; /* cld0060 */
        }
        .rueckmeldung 
        { 
            position: fixed;
            left: 50%;
            bottom: 20px;
            transform: translateX(-50%);
            z-index: 9;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            gap: 16px;
            width: max-content;
            max-width: min(620px, calc(100% - 24px));
            padding: 18px 24px;
            border: 2px solid var(--primary);
            border-radius: var(--rundung);
            background: var(--feld);
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.8);
            font-size: 1.35em;
            font-weight: 600;
            line-height: 1.3;
            cursor: pointer; 
        }
        .rueckmeldung[hidden] 
        { 
            display: none; 
        }
        .rueckmeldung-zeichen 
        { 
            flex: none;
            font-size: 1.4em;
            line-height: 1; 
        }
        .rueckmeldung-ok 
        { 
            border-color: var(--ok);
            background: var(--meldung-ok); 
        }
        .rueckmeldung-fehler 
        { 
            border-color: var(--fehler-text);
            background: var(--meldung-fehler); 
        }
        .rueckmeldung-wartet .rueckmeldung-zeichen 
        { 
            width: 26px;
            height: 26px;
            box-sizing: border-box;
            border: 4px solid var(--linie);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: rueckmeldung-dreht 1s linear infinite; 
        }
        @keyframes rueckmeldung-dreht 
        { 
            to { transform: rotate(360deg); } 
        }
        /* ENDE Grosse Ablesewerte und Rueckmeldungen */ /* cld0026 */

        .copyright 
        { 
            font-size: 1.1em; 
            opacity: 0.6; 
            margin: 0; 
            white-space: nowrap; /* cld0056 */
        }
        .footer 
        { 
            font-size: 0.75em;
            margin-top: 15px;
            color: var(--vergleich);
            padding: 8px;
            background: transparent;
            border-radius: 6px;
            min-height: 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .footer-info
        {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        /* Anti-Burn-In Overlay */
        #burn-in-cleaner 
        {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 9999;
            display: none;
            pointer-events: none;
        }
        #burn-in-timer 
        {
            color: var(--matt);
            font-size: 0.9em;
        }

        /* START Test fuer Burn in Protection */ /* cld0030 */
        .burn-in-zeile 
        { 
            display: flex;
            align-items: center; 
        }
        /* Unscheinbar, aber mit genug Flaeche fuer den Finger. Der negative Rand haelt die Fusszeile so niedrig wie vorher */
        #burn-in-test 
        { 
            width: auto;
            min-height: 0;
            margin: -12px 0;
            padding: 12px;
            background: none;
            color: var(--matt);
            font-size: 0.9em;
            line-height: 1; 
        }
        /* ENDE Test fuer Burn in Protection */ /* cld0030 */

        @keyframes colorCycle 
        {
            0% { background: #ffffff; }
            25% { background: #ff0000; }
            50% { background: #00ff00; }
            75% { background: #0000ff; }
            100% { background: #ffffff; }
        }

        .cleaning-active 
        {
            display: block !important;
            animation: colorCycle 2s infinite linear;
        }

        @media (max-width: 430px) /* cld0067 */
        { 
            .zeit-wahl { --pfeil-rand: 8%; } 
            .zeit-wahl .zeichen { width: 12px; height: 8px; } 
        }
        @media (max-width: 768px) 
        { 
            .main-layout { flex-direction: column; } 
            .column-right, .column-left { width: 100%; } 
            .werte-gruppe .grid { grid-template-columns: 1fr; } /* cld0009 */
        }

        /* START Handy im Querformat: niedrig und breit */ /* cld0012 */
        @media (orientation: landscape) and (max-height: 560px) 
        { 
            body { max-width: none; padding: 6px; } 
            .rahmen { flex-direction: row; gap: 0; overflow: hidden; background: var(--karte); border-radius: var(--rundung); } /* cld0014 */
            .seiten-nav { flex-direction: column; width: 96px; box-sizing: border-box; background: none; border-radius: 0; border-right: 1px solid var(--linie); } /* cld0014 */
            .seiten-nav button { flex: 1; min-height: 0; font-size: 0.85em; } 
            .seiten-nav .nav-zahnrad { flex: 1; width: 100%; } /* cld0065 */
            .main-layout { flex-direction: row; gap: 0; height: 100%; } 
            .column-left, .column-right { flex: 1; width: auto; min-width: 0; height: 100%; padding: 10px 14px; background: none; border-radius: 0; } /* cld0014 */
            .column-right { border-left: 1px solid var(--linie); } /* cld0014 */
            .werte-gruppe { margin: 0; border-radius: 0; } /* cld0014 */

            h2, h3 { margin-bottom: 6px; font-size: 0.95em; } 
            input, button, .btn-senden, .zeit-fenster select { min-height: 36px; font-size: 0.95em; } 
            .btn-step { --rund: 40px; } /* cld0034 cld0061 */
            .control-group { margin-bottom: 5px; padding-bottom: 5px; } 
            .befehl-zeile { margin-bottom: 5px; } 
            .detail-info { margin-top: 4px; font-size: 0.75em; } 
            label { margin-bottom: 3px; font-size: 0.85em; } 

            /* Die Anzeige bekommt den Platz, das Einstellen ist nur eine schmale Spalte rechts */
            .anzeige-gross { flex: 1; height: 100%; display: flex; flex-direction: column; } 
            .anzeige-gross + .column-right { flex: none; width: max(290px, 38vw); box-sizing: border-box; max-height: 100%; overflow-y: auto; scrollbar-width: none; } /* cld0016 cld0017 cld0020 */
            .footer { margin-top: 4px; padding: 0; white-space: nowrap; } /* cld0014 */
            #burn-in-timer, #burn-in-test { font-size: 9px; } /* cld0014 cld0030 */
            .copyright { font-size: 11px; } /* cld0014 */

            /* Start: grosse Zahlen */
            .start-anzeige .haupt-werte { flex: none; grid-template-columns: 1.35fr 1fr 0.9fr 0.7fr; } /* cld0032 cld0052 */
            .start-anzeige .haupt-werte.ohne-cop { grid-template-columns: 1.35fr 1fr 0.7fr; } /* cld0040 cld0052 */
            .haupt-werte.ohne-cop > .haupt-aussen { grid-column: auto; } /* cld0040 cld0052 */
            .haupt-wert { padding: 4px 2px 8px 2px; font-size: calc((100vw - 136px) * 0.051); } /* cld0032 */
            .start-anzeige .haupt-wert span { margin-bottom: 0; font-size: 17px; } /* cld0032 */
            .einheit { font-size: 0.35em; } 
            .haupt-wert.antippbar { padding-bottom: 5px; } /* cld0050 */
            .haupt-wert .kurve { height: clamp(10px, calc((100vh - 330px) * 0.2), 26px); margin-top: 1px; } /* cld0050 */
            .start-anzeige .haupt-wert .einheit { font-size: 0.48em; } /* cld0035 */
            .start-anzeige .haupt-wert.haupt-aussen .einheit { font-size: 0.4em; } /* cld0052 */
            .wert-pfeil { --rund: clamp(34px, min(4.6vw, 11.5vh), 54px); } /* cld0032 cld0061 */
            .start-anzeige .haupt-wert > div { line-height: max(clamp(34px, 11.5vh, 58px), 1.2em); } /* cld0032 */
            .start-zeilen { flex: 1; min-height: 0; display: grid; grid-template-columns: 1fr 1fr; column-gap: 32px; } /* cld0032 */
            .start-zeilen .modus-zeile { grid-column: 1 / span 2; padding: 2px 4px; } /* cld0032 */
            .start-zeilen .modus-zeile span { position: absolute; left: 4px; } /* cld0032 */
            .start-zeilen .zeile { min-height: 0; padding: 2px 4px; font-size: clamp(15px, min(4.6vh, 1.95vw), 22px); } /* cld0032 */
            #start-leistung { font-size: clamp(20px, calc((100dvh - 300px) * 0.2), 36px); } /* cld0027 */
            .zustaende { margin-top: 9px; } 
            .befehl-zeile { flex: 1; } 
            #absenk-kasten .befehl-zeile { max-height: none; } 
            .befehl-zeile .stepper { width: 158px; } 

            .import-tasten { grid-template-columns: repeat(3, 1fr); } /* cld0058 */

            /* Diagramme fuellen Breite und Hoehe, das Script passt die Zeichnung daran an */
            .diagramm-spalte > h2 { display: none; } 
            .diagramm-spalte .kurve-legende { margin-top: 0; } 
            .kurve-rahmen { flex: 1; min-height: 0; width: 100%; max-width: none; margin: 4px 0 0 0; } 
            #heizkurve-bild { position: absolute; height: 100%; } 
            #cop-bild { flex: 1; min-height: 0; height: 0; } 

            /* Heizkurve: rechts die Regler, darunter die gespeicherten Einstellungen */
            .regler-spalten > h3 { display: none; } 
            .regler-wert { font-size: 1.15em; white-space: nowrap; } 
            .regler-reihe { grid-template-columns: repeat(4, 1fr); gap: 0 clamp(8px, 1.4vw, 18px); margin-top: 6px; padding-top: 6px; } /* cld0033 */
            .regler, .regler-versatz { grid-column: auto; grid-template-columns: auto minmax(0, 1fr) auto; grid-template-areas: "name name name" "minus wert plus"; gap: 3px; } /* cld0033 cld0061 */
            .regler > span { font-size: 0.8em; } /* cld0033 */
            .regler .regler-wert { font-size: clamp(14px, 1.5vw, 20px); } /* cld0033 */
            .regler .btn-step { --rund: clamp(34px, 10vh, 46px); } /* cld0033 cld0061 */
            /* Tasten unter dem Wert, runde haben erst auf sehr breiten Schirmen daneben Platz */ /* cld0034 cld0061 */
            @media (max-width: 1400px) 
            { 
                .regler, .regler-versatz { grid-template-columns: 1fr 1fr; grid-template-areas: "name name" "wert wert" "minus plus"; gap: 1px 4px; } 
                .regler .btn-step { --rund: clamp(34px, 9vh, 46px); } /* cld0061 */
            }
            #standard-info { display: none; } /* steht als gestrichelte Linie im Diagramm */
            .kurve-tasten { gap: 5px; margin-top: 5px; } 
            .kurve-tasten button { padding: 2px; font-size: 0.68em; } 
            .einstellungen { margin-top: 8px; padding-top: 8px; } 
            .einstellung { gap: 5px; padding: 4px 0; } 
            .einstellung-text { font-size: 0.85em; } 
            .einstellung button, .einstellung-neu button { padding: 5px 8px; font-size: 0.75em; } 
            #einstellungen-liste { margin-bottom: 6px; } 
            .einstellung-neu { margin-top: 0; } 

            /* Zeiten: links die Tage, rechts daneben Aendern und Senden */
            #absenk-kasten .befehl-zeile { flex-wrap: wrap; gap: 2px; } 
            #absenk-kasten label { flex: 1 1 100%; } 
            #absenk-kasten .stepper { width: 100%; } 
            #zeit-programme button { padding: 0; font-size: 0.7em; } 
            .zeit-fenster { gap: 5px; } 
            .zeit-fenster button { width: 38px; padding: 0; } 
            .zeit-fenster select { padding: 5px 20px 5px 2px; } /* cld0067 */
            .zeit-wahl .zeichen { width: 14px; height: 10px; } /* cld0068 */
            /* START Schmale Handys: kleiner Pfeil und die Uhrzeit weiter links, ganz schmal ohne Pfeil */ /* cld0067 */
            @media (max-width: 1100px) 
            { 
                .zeit-fenster select { padding-right: 18px; } 
                .zeit-wahl { --pfeil-rand: 6%; } 
                .zeit-wahl .zeichen { width: 12px; height: 8px; } 
            }
            @media (max-width: 840px) 
            { 
                .zeit-fenster select { padding-right: 2px; } 
                .zeit-wahl .zeichen { display: none; } 
            }
            /* ENDE Schmale Handys */ /* cld0067 */
            .auswahl { gap: 4px; } 
            .zeiten-spalten { flex: 2; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); grid-template-rows: auto auto auto auto 1fr; column-gap: 14px; } 
            .zeiten-spalten > * { grid-column: 1; } 
            .zeiten-spalten > .zeit-aendern { grid-column: 2; grid-row: 1 / span 5; margin: 0; padding: 0; border: none; } 
            .zeit-editor { margin-top: 8px; padding-top: 8px; } 
            .zeit-gruppe { padding: 5px 0; } 
            .zeit-balken { height: 16px; } 
            .zeit-kopf { font-size: 0.8em; white-space: nowrap; } 
            .zeit-kopf span { overflow: hidden; text-overflow: ellipsis; } 
            .zeit-fenster, .auswahl { margin-bottom: 5px; } 
            .auswahl button { font-size: 0.75em; } 

            /* Freie Hoehe auf die Abstaende verteilen, auf ganz niedrigen Schirmen bleibt es eng */ /* cld0018 */
            .zeiten-spalten, #absenk-kasten { --luft: clamp(0px, calc((100dvh - 370px) * 0.085), 10px); --taste: clamp(36px, calc(36px + (100dvh - 350px) * 0.26), 62px); } /* cld0018 */
            .zeiten-spalten .auswahl button, .zeiten-spalten .zeit-fenster select, .zeiten-spalten .zeit-fenster button, #zeit-neu, #zeit-senden, #absenk-senden { min-height: var(--taste); } /* cld0018 */
            #absenk-kasten .btn-step { --rund: min(var(--taste), 54px); } /* cld0061 */
            .zeiten-spalten h2, #absenk-kasten h3 { margin-bottom: calc(6px + var(--luft)); } /* cld0018 */
            .zeiten-spalten label, #absenk-kasten label { margin-bottom: calc(3px + var(--luft) / 2); } /* cld0018 */
            .zeiten-spalten .auswahl, .zeiten-spalten .zeit-fenster { margin-bottom: calc(5px + var(--luft)); } /* cld0018 */
            .zeiten-spalten .zeit-gruppe { padding: calc(5px + var(--luft) / 2) 0; } /* cld0018 */
            .zeiten-spalten .zeit-editor:not(.zeit-aendern) { margin-top: calc(8px + var(--luft)); padding-top: calc(8px + var(--luft)); } /* cld0018 */
            .zeiten-spalten .kurve-tasten { margin-top: calc(5px + var(--luft)); } /* cld0018 */
            #absenk-kasten .befehl-zeile { margin-bottom: calc(5px + var(--luft)); } /* cld0018 */
            .zeiten-spalten { column-gap: calc(14px + var(--luft) * 1.5); } /* cld0018 */
            .zeiten-spalten .auswahl, .zeiten-spalten .kurve-tasten, .zeiten-spalten .zeit-fenster { gap: calc(4px + var(--luft) / 2); } /* cld0018 */
            .zeiten-spalten .detail-info, #absenk-kasten .detail-info { margin-top: calc(4px + var(--luft)); } /* cld0018 */

            .cop-spalten .zeile { padding: 5px 2px; font-size: 0.85em; } 
            .cop-zahlen { margin-bottom: 8px; } 
            .zeitraum-zeile { display: flex; align-items: center; gap: min(10px, 1vw); } /* cld0029 */
            .zeitraum-zeile .auswahl { flex: none; width: 22vw; max-width: 220px; margin: 0; } /* cld0029 */
            .zeitraum-zeile .stepper { flex: 1; min-width: 0; } /* cld0029 */
            .zeitraum-zeile .btn-step { --rund: clamp(34px, 4vw, 46px); } /* cld0029 cld0061 */
            .zeitraum-zeile .cop-tag { min-width: 0; font-size: 0.9em; line-height: 1.15; } /* cld0029 */

            /* Graph fuellt den ganzen Schirm */ /* cld0024 */
            .verlauf-fenster { max-width: none; height: calc(100dvh - 12px); max-height: none; width: calc(100% - 12px); margin: auto; padding: 10px 14px; } /* cld0024 */
            .verlauf-fenster[open] { display: flex; flex-direction: column; } /* cld0024 */
            .verlauf-fenster.messung-frage { height: fit-content; max-width: 560px; padding: 16px; } /* cld0042 */
            #stil-fenster { height: fit-content; max-height: calc(100dvh - 12px); } /* cld0062 */
            /* Zahl links, Tasten rechts, sonst reicht die Hoehe nicht */ /* cld0059 */
            .verlauf-fenster.eingabe-fenster { height: fit-content; max-width: 640px; } /* cld0059 */
            .eingabe-inhalt { display: grid; grid-template-columns: 1fr 1.25fr; gap: 16px; } /* cld0059 */
            .eingabe-tasten { gap: 7px; } /* cld0059 */
            .eingabe-tasten button { min-height: clamp(44px, 15vh, 64px); } /* cld0059 */
            .messung-balken { margin-bottom: 5px; padding: 2px 4px 2px 12px; } /* cld0042 */
            .messung-balken button { min-height: 28px; } /* cld0042 */
            /* Niedrige Handys: solange der Balken da ist, macht die Fusszeile Platz */ /* cld0042 */
            @media (max-height: 420px) 
            { 
                .messung-balken { font-size: 0.8em; } 
                .messung-balken button { min-height: 24px; } 
                .messung-balken:not([hidden]) ~ .rahmen .footer { display: none; } 
                .messung-balken:not([hidden]) ~ .rahmen .wert-pfeil { --rund: 30px; } /* cld0061 */
                .messung-balken:not([hidden]) ~ .rahmen .haupt-wert { padding-bottom: 2px; } 
            }
            .verlauf-kopf { margin-bottom: 4px; } /* cld0024 */
            #verlauf-info { font-size: 0.95em; } /* cld0024 */
            #verlauf-bild { flex: 1; min-height: 0; height: 0; margin-top: 4px; } /* cld0024 */
        }
        /* ENDE Handy im Querformat */ /* cld0012 */
    </style>
    <!-- START Eigene Farben, schon hier im Kopf, damit die Seite nicht zuerst im Standard aufblitzt --> <!-- cld0064 -->
    <style id="eigener-stil"></style>
    <script>
        const eigene_namen = ['bg', 'card', 'feld', 'primary', 'text'];
        const farben_standard = ['#0b1220', '#141d2e', '#1e2a40', '#38bdf8', '#eef2f8'];

        // '#rrggbb' in drei Zahlen von 0 bis 255
        function farb_teile(farbe)
        {
            return [1, 3, 5].map(stelle => parseInt(farbe.slice(stelle, stelle + 2), 16));
        }

        // anteil 0 = nur erste, 1 = nur zweite Farbe
        function mische_farben(erste, zweite, anteil)
        {
            const ziel = farb_teile(zweite);
            return '#' + farb_teile(erste).map((teil, i) =>
            {
                return Math.round(teil + (ziel[i] - teil) * anteil).toString(16).padStart(2, '0');
            }).join('');
        }

        // Helligkeit fuer das Auge von 0 bis 1, Rechnung nach WCAG
        function farb_helligkeit(farbe)
        {
            const licht = farb_teile(farbe).map(teil =>
            {
                const anteil = teil / 255;
                if(anteil <= 0.04045)
                {
                    return anteil / 12.92;
                }
                return Math.pow((anteil + 0.055) / 1.055, 2.4);
            });
            return 0.2126 * licht[0] + 0.7152 * licht[1] + 0.0722 * licht[2];
        }

        // 1 = gleich, 21 = Schwarz auf Weiss
        function farb_kontrast(erste, zweite)
        {
            const hell = Math.max(farb_helligkeit(erste), farb_helligkeit(zweite));
            const dunkel = Math.min(farb_helligkeit(erste), farb_helligkeit(zweite));
            return (hell + 0.05) / (dunkel + 0.05);
        }

        // name = farben oder farben_anfang. null, wenn noch keine gemerkt sind
        function lies_farben(name)
        {
            const eintrag = document.cookie.split('; ').find(teil => teil.startsWith(name + '='));
            if(eintrag === undefined)
            {
                return null;
            }
            const farben = eintrag.slice(name.length + 1);
            if(!/^[0-9a-f]{6}(-[0-9a-f]{6}){4}$/.test(farben))
            {
                return null;
            }
            return farben.split('-').map(farbe => '#' + farbe);
        }

        function setze_eigene_farben(farben)
        {
            const [bg, card, feld, primary, text] = farben;
            const leise = mische_farben(text, card, 0.35);
            const werte =
            {
                'bg': bg, 'card': card, 'karte': card, 'feld': feld, 'primary': primary, 'text': text,
                'linie': mische_farben(card, text, 0.18), 'leise': leise, 'vergleich': leise, 'matt': mische_farben(text, card, 0.5),
                'auf-primary': '#ffffff', 'ok': '#22c55e', 'auf-ok': '#052e13', 'fehler': '#dc2626', 'warmwasser': '#d97706',
                'fehler-text': '#fca5a5', 'meldung-ok': '#14532d', 'meldung-fehler': '#991b1b', 'werk': '#fbbf24',
                'rundung': '18px', 'rundung-taste': '12px', 'schrift': 'system-ui, -apple-system, Roboto, sans-serif'
            };
            if(farb_kontrast('#0b1220', primary) > farb_kontrast('#ffffff', primary))
            {
                werte['auf-primary'] = '#0b1220';
            }
            // Auf hellen Flaechen waeren diese Farben nicht zu lesen
            if(farb_helligkeit(card) > 0.3)
            {
                Object.assign(werte, { 'fehler-text': '#b91c1c', 'meldung-ok': '#dcfce7', 'meldung-fehler': '#fee2e2', 'werk': '#b45309' });
            }
            const zeilen = Object.keys(werte).map(name => '--' + name + ': ' + werte[name] + ';');
            document.getElementById('eigener-stil').textContent = '[data-stil=eigen] { ' + zeilen.join(' ') + ' }';
        }

        setze_eigene_farben(lies_farben('farben') || farben_standard);
    </script>
    <!-- ENDE Eigene Farben --> <!-- cld0064 -->
</head>
<body>
    <div id="burn-in-cleaner"></div>
    <!-- START Kurve erst nach Rueckfrage bearbeiten --> <!-- cld0022 -->
    <div id="kurve-frage" class="kurve-frage" role="dialog" aria-label="Kurve bearbeiten?" hidden>
        <span>Kurve bearbeiten?</span>
        <button type="button" onclick="schliesse_kurve_frage()">Nein</button>
        <button type="button" class="btn-senden" onclick="gib_kurve_frei()">Ja</button>
    </div>
    <!-- ENDE Kurve erst nach Rueckfrage bearbeiten --> <!-- cld0022 -->
    <!-- START Grosse Rueckmeldung, vorgelesen wird der kleine Text bei der Taste --> <!-- cld0026 -->
    <div id="rueckmeldung" class="rueckmeldung" aria-hidden="true" onclick="schliesse_rueckmeldung()" hidden>
        <span id="rueckmeldung-zeichen" class="rueckmeldung-zeichen"></span>
        <span id="rueckmeldung-text"></span>
    </div>
    <!-- ENDE Grosse Rueckmeldung --> <!-- cld0026 -->
    <!-- START Anleitung --> <!-- cld0036 -->
    <dialog id="info-fenster" class="verlauf-fenster" aria-labelledby="info-titel">
        <div class="verlauf-kopf">
            <h2 id="info-titel">Anleitung und Info</h2>
            <button type="button" onclick="schliesse_fenster('info-fenster')">Schließen</button>
        </div>
        <div class="fenster-inhalt">
            <h3>Wofür ist das?</h3>
            <p>Anzeigen und Einstellen einer Heliotherm-Wärmepumpe über ihre serielle Schnittstelle (RS232), mit Anbindung an Loxone und andere Systeme.</p>

            <!-- START Getestete Anlage --> <!-- cld0040 -->
            <div class="info-hinweis">
                <h3>Getestet an nur einer einzigen Anlage</h3>
                <ul>
                    <li>Wärmepumpe: Heliotherm HP12E-K-BC (M-TEC), Direktverdampfung</li>
                    <li>Heizung: Fußbodenheizung, 310 m²</li>
                    <li>Heizkreispumpe: Wilo Stratos PARA 1-7</li>
                    <li>Warmwasser: eigene Wärmepumpe</li>
                    <li>Wandler: USR-TCP232-410S</li>
                    <li>Strommessung: Shelly 3EM, misst beide Wärmepumpen zusammen</li>
                </ul>
                <p><b>Keine Gewähr.</b> Ob alles an anderen Anlagen funktioniert, ist nicht bekannt. Das gilt für alle Funktionen, besonders für COP, Wärmemenge und Durchfluss: Das sind berechnete Näherungswerte und keine geeichte Messung. Verwendung auf eigene Verantwortung.</p>
            </div>
            <!-- ENDE Getestete Anlage --> <!-- cld0040 -->

            <!-- START Anleitung in Schritten --> <!-- cld0044 -->
            <h3>Andere Geräte</h3>
            <ul>
                <li><b>Wahrscheinlich geeignet, hier nicht getestet:</b> andere Heliotherm mit gleicher serieller Schnittstelle, zum Beispiel HP08E-K-BC, HP12L-M-BC, HP05S07W-WEB, HP08S10W-WEB, HP10S12W-WEB</li>
                <li>Zuerst nur die Werte mit der Anzeige der Pumpe vergleichen, erst danach etwas verstellen</li>
            </ul>

            <h3 id="info-anschliessen">1. Anschließen</h3> <!-- cld0043 -->
            <ul>
                <li><b>Wandler:</b> Seriell auf LAN (RS232), getestet mit USR-TCP232-410S von USR IOT (<a href="https://www.amazon.de/dp/B07C1TC165" target="_blank" rel="noopener noreferrer">Kaufbeispiel bei Amazon</a>)</li>
                <li><b>Andere Wandler:</b> müssen WebSocket können, ein einfacher TCP-Wandler reicht nicht</li>
                <li><b>Kabel:</b> gekreuztes 9-poliges RS232-Kabel (Nullmodemkabel)</li>
                <li><b>Stecker an der Pumpe:</b> -X26 „Modem COM“</li>
            </ul>

            <h3>2. Wärmepumpe einstellen</h3>
            <p>Am Regler unter „Benutzerebene“ als „Fachmann“ anmelden, den Code kennt der Installateur. Dann im Menü „Modem“:</p>
            <ul>
                <li><b>Verbindungsart:</b> Direkt</li>
                <li><b>Baud Rate:</b> 19200</li>
            </ul>
            <p>Ältere Pumpen haben dieses Menü teilweise nicht, sie laufen anscheinend fest mit 19200. Quelle: <a href="https://loxwiki.atlassian.net/wiki/spaces/LOX/pages/1583089663/Heliotherm+Open+Source" target="_blank" rel="noopener noreferrer">LoxWiki</a></p>

            <h3>3. Wandler einstellen</h3>
            <p>Auf der Webseite des Wandlers:</p>
            <ul>
                <li><b>Baud Rate:</b> 19200, gleich wie an der Pumpe</li>
                <li><b>Data bit:</b> 8</li>
                <li><b>Parity:</b> None</li>
                <li><b>Stop bit:</b> 1</li>
                <li><b>Flow ctrl:</b> XON/XOFF</li>
                <li><b>Websocket Port:</b> 4001</li>
                <li><b>Websocket Direction:</b> RS232</li>
                <li><b>IP:</b> wenn möglich eine fixe IP vergeben</li>
            </ul>

            <h3>4. Diese Seite einstellen</h3>
            <p>Auf das Zahnrad tippen, dort sind die Einstellungen:</p> <!-- cld0065 -->
            <ul>
                <li><b>Wärmepumpe:</b> IP oder Name des Wandlers, Port 4001</li>
                <li><b>UDP Datenversand:</b> IP oder Name und Port des Systems, das die Werte empfängt, zum Beispiel der Miniserver von Loxone. Leer lassen, wenn nichts versendet werden soll</li> <!-- cld0047 -->
                <li><b>Leistungsmessung:</b> „Intern“, wenn die Wärmepumpe einen eigenen Stromzähler hat, sonst „Extern Shelly“. Ob sie etwas meldet, steht dabei</li> <!-- cld0048 -->
                <li><b>Shelly:</b> IP oder Name, leer lassen, wenn es keinen gibt</li>
                <li><b>Modell:</b> dreiphasige Wärmepumpe mit 3EM, Pro 3EM oder 3EM Gen3, einphasige mit einem EM, dort zählt nur der erste Kanal. Getestet ist nur der 3EM der ersten Generation. Am Shelly darf kein Passwort eingestellt sein</li> <!-- cld0046 -->
                <li><b>Warmwasser:</b> eigene Wärmepumpe oder macht die Heizungs-Wärmepumpe mit</li>
                <li><b>Wärmemenge:</b> „Pumpe zählt“, wenn die Wärmepumpe ihre Wärme richtig meldet, sonst „Durchfluss“ und l/h eintragen</li> <!-- cld0046 -->
            </ul>
            <p>Danach „Kommunikation testen“, speichern und oben die Abfrage einschalten, sie ist nach der Installation aus. Nach einer Minute müssen Werte kommen.</p> <!-- cld0053 -->
            <p><b>Abfrage ausschalten:</b> zum Beispiel, wenn der Techniker an der Schnittstelle arbeitet oder ein anderes Gerät die Wärmepumpe abfragt. Es darf immer nur eines abfragen.</p> <!-- cld0045 -->

            <h3 id="info-durchfluss">5. Durchfluss messen</h3> <!-- cld0038 cld0041 -->
            <p>Nur nötig, wenn „Wärme Heizung“ auf der Seite „Werte“ nicht steigt, obwohl der Verdichter läuft. Steigt der Wert, in den Einstellungen „Pumpe zählt“ wählen. Den Strom muss für den COP trotzdem ein Shelly oder ein Zähler in der Wärmepumpe messen.</p> <!-- cld0046 -->
            <h4>Durchfluss bestimmen</h4>
            <p>Alle Heizkreise öffnen, die Heizkreispumpe läuft wie immer.</p>
            <ul>
                <li><b>Empfohlen:</b> Ultraschall-Messgerät außen am Rohr, durch den Installateur oder mit einem Leihgerät</li>
                <li><b>Ablesen:</b> wenn die Umwälzpumpe oder ein Durchflusszähler ihn anzeigt</li>
                <li><b>Schätzen:</b> aus der Kennlinie der Umwälzpumpe oder aus der Heizleistung im Datenblatt, das ist ungenau</li>
            </ul>
            <h4>Prüfen und eintragen</h4>
            <ol>
                <li>In den Einstellungen auf „Durchfluss messen“ tippen und die Messung starten.</li>
                <li>Warten, bis der Verdichter 40 Minuten am Stück nur für die Heizung gelaufen ist. Auf Wunsch wird der Raum Soll so lange erhöht und danach zurückgestellt.</li>
                <li>Den Durchfluss eintippen. Die Seite zeigt Heizleistung und COP dazu.</li>
                <li>Passt die Heizleistung ungefähr zum Typenschild, übernehmen und speichern.</li>
            </ol>
            <h4>Gut zu wissen</h4>
            <ul>
                <li><b>Rechnung:</b> Durchfluss × 1,163 × Unterschied Vorlauf/Rücklauf, zum Beispiel 2500 × 1,163 × 4,5 = rund 13000 Watt</li>
                <li><b>Genauigkeit:</b> Ist der Durchfluss 10 % falsch, ist auch der COP der Heizung 10 % falsch</li>
                <li><b>Gültig:</b> nur solange die Pumpe nicht verstellt wird und keine Heizkreise zugehen</li>
            </ul>

            <h3>6. Bedienen</h3>
            <ul>
                <li><b>Start:</b> mit − und + ändern, den Betriebsmodus mit den Pfeilen. Raum Soll und Betriebsmodus gehen auch durch Antippen. Gesendet wird 3 Sekunden nach dem letzten Tippen</li> <!-- cld0054 cld0059 -->
                <li><b>Verlauf:</b> Werte mit einer kleinen Kurve antippen. Sie zeigt die letzten 24 Stunden, beim COP den heutigen Tag</li> <!-- cld0050 -->
                <li><b>Heizkurve und Zeiten:</b> erst ändern, dann „Senden“</li>
                <li><b>Stil und Sprache:</b> in den Einstellungen, jedes Gerät merkt sich seine eigenen</li> <!-- cld0062 cld0063 -->
                <li><b>COP:</b> braucht eine Leistungsmessung und erscheint erst, wenn etwas berechnet ist</li>
            </ul>

            <!-- START Steuern von anderen Systemen, die Adressen setzt zeige_beispiele ein --> <!-- cld0047 -->
            <h3>7. Loxone und andere Systeme</h3>
            <p>Die Werte kommen jede Minute per UDP als JSON. Zum Steuern reicht ein Aufruf per HTTP (GET):</p>
            <ul class="beispiele">
                <li><b>Raum Soll auf 22,5 °C</b> (10 bis 25, mit Punkt statt Komma)<code data-aufruf="commands.php?hkrsoll=22.5"></code></li>
                <li><b>Warmwasser Min auf 40 °C</b> (5 bis 45)<code data-aufruf="commands.php?wwmin=40"></code></li>
                <li><b>Warmwasser Max auf 55 °C</b> (10 bis 75)<code data-aufruf="commands.php?wwmax=55"></code></li>
                <li><b>Betriebsmodus Automatik</b> (0 = Aus, 1 = Automatik, 3 = Sommer, 5 = Absenken, 6 = Urlaub)<code data-aufruf="commands.php?modus=1"></code></li>
                <li><b>Mehreres auf einmal</b><code data-aufruf="commands.php?hkrsoll=21&amp;wwmax=50"></code></li>
                <li><b>Aktuelle Werte abholen</b> (JSON, ändert nichts)<code data-aufruf="live_data.json"></code></li>
            </ul>
            <h4>Gut zu wissen</h4>
            <ul>
                <li><b>Antwort:</b> „Befehl gesendet“ oder „Abgelehnt“ mit dem Grund, zum Beispiel bei einem Wert außerhalb der Grenzen</li>
                <li><b>Nur bei einer Änderung senden,</b> nicht jede Minute: Die Wärmepumpe speichert jeden Wert dauerhaft</li>
                <li><b>HTTPS:</b> geht, wenn der Webserver oder ein Reverse Proxy davor ein Zertifikat hat, die Adresse beginnt dann mit https://</li>
                <li><b>Kein Passwort:</b> nur im Heimnetz verwenden, von unterwegs über VPN</li>
            </ul>
            <!-- ENDE Steuern von anderen Systemen --> <!-- cld0047 -->
            <h3>8. Dauerdisplay</h3> <!-- cld0055 -->
            <p>Hängt ein Handy oder Tablet immer an dieser Seite, schützt sie den Bildschirm vor dem Einbrennen:</p>
            <ul>
                <li><b>Bild wandert:</b> Jede Minute verschiebt es sich um ein paar Pixel. Das ist Absicht und kein Fehler</li>
                <li><b>Bildschirmschoner:</b> Jede Stunde wechselt der ganze Bildschirm 30 Sekunden lang die Farben, danach kommt die Seite von selbst wieder</li>
                <li><b>Ansehen:</b> Unten auf der Startseite steht, wann er das nächste Mal kommt. „Test“ daneben zeigt ihn 5 Sekunden lang</li>
            </ul>
            <h3 id="info-umzug">9. Umzug auf ein anderes Gerät</h3> <!-- cld0053 -->
            <p>Auf beiden Geräten muss die gleiche Version laufen.</p>
            <ol>
                <li><b>Altes Gerät:</b> in den Einstellungen die Abfrage auf „Aus“ stellen. Dann oben auf „Export / Import“ tippen und „Exportieren“</li> <!-- cld0058 -->
                <li><b>Neues Gerät:</b> in den Einstellungen „Export / Import“, „Importieren“, die Datei wählen und im Fenster auf „Ja, alles importieren“ tippen. Die Abfrage ist danach aus</li> <!-- cld0057 -->
                <li>In den Einstellungen „Kommunikation testen“, dann die Abfrage einschalten</li> <!-- cld0058 -->
                <li>In Loxone und anderen Systemen die neue Adresse eintragen: für die Befehle und beim UDP-Empfang</li>
            </ol>
            <p>Der bisherige Stand liegt nach jedem Import im Ordner „sicherungen“ und lässt sich genauso wieder importieren. Die Abfrage darf nie auf zwei Geräten gleichzeitig laufen.</p>
            <!-- ENDE Anleitung in Schritten --> <!-- cld0044 -->
        </div>
    </dialog>
    <!-- ENDE Anleitung --> <!-- cld0036 -->
    <!-- START Stil auswaehlen, jede Kachel zeigt ihre eigenen Farben --> <!-- cld0062 -->
    <dialog id="stil-fenster" class="verlauf-fenster" aria-labelledby="stil-titel">
        <div class="verlauf-kopf">
            <h2 id="stil-titel">Stil</h2>
            <button type="button" onclick="schliesse_fenster('stil-fenster')">Schließen</button>
        </div>
        <div class="fenster-inhalt"> <!-- cld0064 -->
        <div class="stil-auswahl">
            <?php foreach($stile as $name => $text): ?>
            <button type="button" class="stil-kachel" data-stil="<?php echo $name; ?>" onclick="waehle_stil('<?php echo $name; ?>')" aria-pressed="<?php echo $name === $stil ? "true" : "false"; ?>">
                <span class="stil-name"><?php echo $text; ?></span>
                <b class="stil-zahl">21<?php echo $komma; ?>5<i class="einheit"> °C</i></b>
                <svg class="kurve" viewBox="0 0 100 40" preserveAspectRatio="none" aria-hidden="true">
                    <polygon class="kurve-flaeche" points="0,40 0,28 20,32 40,18 60,8 80,20 100,14 100,40"/>
                    <polyline class="kurve-linie" points="0,28 20,32 40,18 60,8 80,20 100,14"/>
                </svg>
                <span class="stil-muster" aria-hidden="true"><span><i class="zeichen zeichen-minus"></i></span><i class="status-pill active">AKTIV</i><span><i class="zeichen zeichen-plus"></i></span></span> <!-- cld0066 -->
            </button>
            <?php endforeach; ?>
        </div>
        <!-- START Eigene Farben waehlen --> <!-- cld0064 -->
        <div id="farb-auswahl" class="farb-auswahl" hidden>
            <?php foreach(['bg' => "Hintergrund", 'card' => "Flächen", 'feld' => "Tasten", 'primary' => "Akzent", 'text' => "Schrift"] as $name => $text): ?>
            <label><?php echo $text; ?><input type="color" id="farbe-<?php echo $name; ?>" oninput="aendere_farben()"></label>
            <?php endforeach; ?>
            <div id="farb-hinweis" class="detail-info" role="status"></div>
            <button type="button" onclick="beginne_farben()">Farben zurücksetzen</button>
        </div>
        <!-- ENDE Eigene Farben waehlen --> <!-- cld0064 -->
        </div>
    </dialog>
    <!-- ENDE Stil auswaehlen --> <!-- cld0062 -->
    <!-- START Exportieren und importieren --> <!-- cld0053 cld0058 -->
    <dialog id="sicherung-fenster" class="verlauf-fenster" aria-labelledby="sicherung-titel">
        <div class="verlauf-kopf">
            <h2 id="sicherung-titel">Export / Import</h2>
            <button type="button" onclick="schliesse_fenster('sicherung-fenster')">Schließen</button>
        </div>
        <div class="fenster-inhalt sicherung">
            <p>Einstellungen, gespeicherte Heizkurven, COP- und Verlaufswerte in einer Datei. Auf einem anderen Gerät importieren, dann geht es dort weiter.</p>
            <button type="button" class="text-knopf" onclick="zeige_anleitung('info-umzug')">So geht der Umzug</button>
            <div class="info-tasten">
                <button type="button" id="sicherung-export" onclick="exportiere_sicherung()">Exportieren</button>
                <button type="button" id="sicherung-import" onclick="document.getElementById('sicherung-datei').click()">Importieren</button>
            </div>
            <input type="file" id="sicherung-datei" accept=".json,application/json" onchange="lies_sicherung()" aria-label="Datei zum Importieren" hidden>
            <div id="sicherung-meldung" class="detail-info" role="status"></div>
            <button type="button" id="sicherung-weiter" class="btn-senden" onclick="schliesse_fenster('sicherung-fenster')" hidden>Zurück zu den Einstellungen</button>
        </div>
    </dialog>
    <!-- ENDE Exportieren und importieren --> <!-- cld0053 cld0058 -->
    <!-- START Vor dem Importieren fragen --> <!-- cld0057 -->
    <dialog id="sicherung-frage" class="verlauf-fenster messung-frage" aria-labelledby="sicherung-frage-titel" oncancel="brich_import_ab()">
        <h2 id="sicherung-frage-titel">Diese Datei importieren?</h2>
        <p id="sicherung-inhalt"></p>
        <p>Was hier gespeichert ist, wird ersetzt und vorher gesichert. Danach ist die Abfrage aus.</p>
        <div class="import-tasten">
            <button type="button" id="sicherung-alles" class="btn-senden" onclick="importiere_sicherung('alles')">Ja, alles importieren</button>
            <button type="button" id="sicherung-nur" onclick="importiere_sicherung('einstellungen')">Nur die Einstellungen</button>
            <button type="button" onclick="brich_import_ab()">Abbrechen</button>
        </div>
    </dialog>
    <!-- ENDE Vor dem Importieren fragen --> <!-- cld0057 -->
    <!-- START Durchfluss messen --> <!-- cld0039 -->
    <dialog id="messen-fenster" class="verlauf-fenster" aria-labelledby="messen-titel">
        <div class="verlauf-kopf">
            <h2 id="messen-titel">Durchfluss messen</h2>
            <button type="button" onclick="schliesse_fenster('messen-fenster')">Schließen</button>
        </div>
        <div class="fenster-inhalt">
            <div id="messen-stand" class="messen-wert" role="status">--</div>
            <progress id="messen-fortschritt" max="40" value="0" aria-label="Minuten von 40" hidden></progress> <!-- cld0042 -->
            <div id="messen-starten" hidden>
                <p id="messen-frage"></p>
                <div class="info-tasten messen-tasten">
                    <button type="button" id="messen-erhoehen" class="btn-senden" onclick="sende_messen({ start: 'erhoehen' })">Ja, erhöhen und messen</button>
                    <button type="button" onclick="sende_messen({ start: 'warten' })">Nein, nur warten</button>
                </div>
            </div>
            <button type="button" id="messen-abbrechen" class="sicher" onclick="sende_messen({ abbrechen: true })" hidden>Messung abbrechen</button>
            <div id="messen-rechnen" hidden>
            <p id="messen-werte" class="messen-wert"></p>
            <!-- START Durchfluss eingeben, Heizleistung nur zur Kontrolle --> <!-- cld0041 -->
            <label for="messen-fluss"><b>Gemessener Durchfluss in l/h</b></label>
            <input type="text" id="messen-fluss" inputmode="numeric" maxlength="5" autocomplete="off" placeholder="z. B. 2500" oninput="pruefe_durchfluss()">
            <div id="messen-ergebnis" class="messen-wert" role="status"></div>
            <div id="messen-hinweis" class="detail-info"></div>
            <details id="messen-schaetzen">
                <summary>Durchfluss nicht bekannt? Grob schätzen</summary>
                <label for="messen-leistung">Heizleistung laut Datenblatt in kW, nicht die Stromaufnahme. Nur ein Notbehelf: Der COP ist dann auch nur ein Wert vom Datenblatt.</label>
                <div class="einstellung-neu">
                    <input type="text" id="messen-leistung" inputmode="decimal" maxlength="5" autocomplete="off" placeholder="z. B. 12,0">
                    <button type="button" onclick="schaetze_durchfluss()">Schätzen</button>
                </div>
            </details>
            <!-- ENDE Durchfluss eingeben --> <!-- cld0041 -->
            <button type="button" id="messen-uebernehmen" class="btn-senden" onclick="uebernehme_durchfluss()" disabled>Übernehmen</button>
            </div>
            <button type="button" id="messen-anleitung" onclick="zeige_anleitung('info-durchfluss')">Anleitung</button>
        </div>
    </dialog>
    <!-- ENDE Durchfluss messen --> <!-- cld0039 -->
    <!-- START Betriebsmodus auswaehlen --> <!-- cld0054 -->
    <dialog id="modus-fenster" class="verlauf-fenster" aria-labelledby="modus-titel">
        <div class="verlauf-kopf">
            <h2 id="modus-titel">Betriebsmodus</h2>
            <button type="button" onclick="schliesse_fenster('modus-fenster')">Schließen</button>
        </div>
        <div id="modus-auswahl" class="modus-auswahl fenster-inhalt"></div>
    </dialog>
    <!-- ENDE Betriebsmodus auswaehlen --> <!-- cld0054 -->
    <!-- START Wert mit Zifferntasten eingeben --> <!-- cld0059 -->
    <dialog id="eingabe-fenster" class="verlauf-fenster eingabe-fenster" aria-labelledby="eingabe-titel">
        <div class="verlauf-kopf">
            <h2 id="eingabe-titel">Wert eingeben</h2>
            <button type="button" onclick="schliesse_fenster('eingabe-fenster')">Schließen</button>
        </div>
        <div class="eingabe-inhalt">
            <div>
                <div id="eingabe-zahl" class="eingabe-zahl" role="status"></div>
                <div id="eingabe-hinweis" class="eingabe-hinweis" role="status"></div>
                <button type="button" class="btn-senden" onclick="uebernehme_eingabe()" autofocus>Übernehmen</button>
            </div>
            <div id="eingabe-tasten" class="eingabe-tasten">
                <?php foreach(['7', '8', '9', '4', '5', '6', '1', '2', '3', $komma, '0'] as $taste): ?>
                <button type="button" onclick="tippe_eingabe('<?php echo $taste; ?>')"><?php echo $taste; ?></button>
                <?php endforeach; ?>
                <button type="button" onclick="tippe_eingabe('weg')" aria-label="Letzte Ziffer löschen">⌫</button>
            </div>
        </div>
    </dialog>
    <!-- ENDE Wert mit Zifferntasten eingeben --> <!-- cld0059 -->
    <!-- START Verlauf als Graph --> <!-- cld0024 -->
    <dialog id="verlauf-fenster" class="verlauf-fenster" aria-labelledby="verlauf-titel">
        <div class="verlauf-kopf">
            <h2 id="verlauf-titel">Verlauf</h2>
            <button type="button" onclick="schliesse_verlauf()">Schließen</button>
        </div>
        <div class="zeitraum-zeile"> <!-- cld0029 -->
            <div class="auswahl" id="verlauf-zeitraum">
                <button type="button" data-zeitraum="tag" onclick="waehle_zeitraum('verlauf', 'tag')">Tag</button>
                <button type="button" data-zeitraum="woche" onclick="waehle_zeitraum('verlauf', 'woche')">Woche</button>
                <button type="button" data-zeitraum="monat" onclick="waehle_zeitraum('verlauf', 'monat')">Monat</button>
            </div>
            <div class="stepper">
                <button type="button" id="verlauf-zurueck" class="btn-step" onclick="blaettere_verlauf(-1)" aria-label="Zurück" disabled><i class="zeichen zeichen-zurueck"></i></button> <!-- cld0066 -->
                <div id="verlauf-tag" class="cop-tag">--</div>
                <button type="button" id="verlauf-vor" class="btn-step" onclick="blaettere_verlauf(1)" aria-label="Vor" disabled><i class="zeichen zeichen-vor"></i></button> <!-- cld0066 -->
            </div>
        </div>
        <svg id="verlauf-bild" viewBox="0 0 360 210" role="img" aria-labelledby="verlauf-titel"></svg>
        <div id="verlauf-info" class="detail-info" role="status"></div>
    </dialog>
    <!-- ENDE Verlauf als Graph --> <!-- cld0024 -->
    <?php if($verbindung['pumpe_adresse'] === ""): ?> <!-- cld0049 -->
    <div id="einrichten-balken" class="messung-balken" role="status">
        <span class="messung-balken-text"><b>Noch nicht eingerichtet.</b> Zuerst die Adresse des Wandlers eintragen.</span>
        <button type="button" onclick="zeige_seite(5)">Einstellungen</button> <!-- cld0069 -->
    </div>
    <?php endif; ?>
    <div id="abfrage-balken" class="messung-balken" role="status" hidden> <!-- cld0045 -->
        <span class="messung-balken-text"><b>Abfrage ausgeschaltet.</b> <span id="abfrage-balken-text"></span></span>
        <button type="button" onclick="schalte_abfrage('an')">Einschalten</button>
    </div>
    <!-- START Laufende Messung, auf allen Seiten zu sehen --> <!-- cld0042 -->
    <div id="messung-balken" class="messung-balken" role="status" hidden>
        <span class="messung-punkt"></span>
        <span class="messung-balken-text"><b>Messung läuft.</b> <span id="messung-balken-text"></span></span>
        <button type="button" onclick="frage_messung_abbrechen(null)">Abbrechen</button>
    </div>
    <dialog id="messung-frage" class="verlauf-fenster messung-frage" aria-labelledby="messung-frage-titel">
        <h2 id="messung-frage-titel">Gerade läuft eine Messung</h2>
        <p id="messung-frage-text"></p>
        <div class="info-tasten">
            <button type="button" onclick="schliesse_fenster('messung-frage')">Weiter messen</button>
            <button type="button" id="messung-frage-ja" class="sicher" onclick="bestaetige_messung_abbruch()">Messung abbrechen</button>
        </div>
    </dialog>
    <!-- ENDE Laufende Messung --> <!-- cld0042 -->
    <!-- START Drei Seiten zum Wischen --> <!-- cld0005 -->
    <div class="rahmen" id="shifter">
    <nav class="seiten-nav">
        <button type="button" class="aktiv" onclick="zeige_seite(0)">Start</button>
        <button type="button" onclick="zeige_seite(1)">Heizkurve</button>
        <button type="button" onclick="zeige_seite(2)">Zeiten</button> <!-- cld0010 -->
        <button type="button" onclick="zeige_seite(3)" id="cop-knopf" hidden>COP</button> <!-- cld0011 cld0040 -->
        <button type="button" onclick="zeige_seite(4)">Werte</button> <!-- cld0011 cld0036 cld0065 -->
        <button type="button" class="nav-zahnrad" onclick="zeige_seite(5)" aria-label="Einstellungen"> <!-- cld0065 cld0069 -->
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle class="zahnrad-zaehne" cx="12" cy="12" r="9.5"/>
                <circle class="zahnrad-ring" cx="12" cy="12" r="6"/>
            </svg>
        </button>
    </nav>
    <div class="seiten" id="seiten">
    <section class="seite">
    <!-- ENDE Drei Seiten zum Wischen --> <!-- cld0005 -->
    <div class="main-layout">
        <div class="column-left anzeige-gross start-anzeige"> <!-- cld0012 -->
            <!-- START Live Daten --> <!-- cld0009 -->
            <div class="haupt-werte ohne-cop" id="haupt-werte"> <!-- cld0040 -->
                <!-- START Raum Soll mit Pfeilen --> <!-- cld0032 -->
                <div class="haupt-wert wert-aendern"><span>Raum Soll</span>
                    <div>
                        <button type="button" class="wert-pfeil" onclick="aendere_start('hkrsoll', -1)" aria-label="Raum Soll kleiner"><i class="zeichen zeichen-minus"></i></button> <!-- cld0034 --> <!-- cld0066 -->
                        <div><button type="button" class="wert-knopf" onclick="oeffne_eingabe('hkrsoll')" aria-haspopup="dialog"><b id="start-wert-hkrsoll">--</b><i class="einheit"> °C</i></button></div> <!-- cld0059 -->
                        <button type="button" class="wert-pfeil" onclick="aendere_start('hkrsoll', 1)" aria-label="Raum Soll größer"><i class="zeichen zeichen-plus"></i></button> <!-- cld0034 --> <!-- cld0066 -->
                    </div>
                </div>
                <!-- ENDE Raum Soll mit Pfeilen --> <!-- cld0032 -->
                <div class="haupt-wert antippbar" role="button" tabindex="0" data-verlauf="warmwasser"><span>Warmwasser</span><div><b id="val-Temp. Brauchwasser">--</b><i class="einheit"> °C</i></div><svg class="kurve" id="kurve-warmwasser" viewBox="0 0 100 40" preserveAspectRatio="none" aria-hidden="true"></svg></div> <!-- cld0024 -->
                <div class="haupt-wert antippbar" role="button" tabindex="0" id="start-cop-feld" hidden><span id="start-cop-name">COP heute ca.</span><div><b id="start-cop">--</b></div><svg class="kurve" id="kurve-cop" viewBox="0 0 100 40" preserveAspectRatio="none" aria-hidden="true"></svg></div> <!-- cld0015 cld0025 cld0028 -->
                <div class="haupt-wert haupt-aussen antippbar" role="button" tabindex="0" data-verlauf="aussen"><span>Außen</span><div><b id="val-Temp. Aussen">--</b><i class="einheit"> °C</i></div><svg class="kurve" id="kurve-aussen" viewBox="0 0 100 40" preserveAspectRatio="none" aria-hidden="true"></svg></div> <!-- cld0024 cld0052 -->
            </div>
            <!-- START Zeilen, aenderbare Werte mit Pfeilen --> <!-- cld0032 -->
            <div class="start-zeilen">
                <div class="zeile wert-aendern modus-zeile"><span>Betriebsmodus</span>
                    <div>
                        <button type="button" class="wert-pfeil" onclick="aendere_start('modus', -1)" aria-label="Vorheriger Betriebsmodus"><i class="zeichen zeichen-links"></i></button> <!-- cld0066 -->
                        <div><button type="button" class="modus-knopf" onclick="oeffne_modus()" aria-haspopup="dialog"><b id="start-wert-modus">--</b></button></div> <!-- cld0054 -->
                        <button type="button" class="wert-pfeil" onclick="aendere_start('modus', 1)" aria-label="Nächster Betriebsmodus"><i class="zeichen zeichen-rechts"></i></button> <!-- cld0066 -->
                    </div>
                </div>
                <div class="zeile antippbar" role="button" tabindex="0" data-verlauf="leistung"><span>Leistung jetzt</span><svg class="kurve" id="kurve-leistung" viewBox="0 0 100 40" preserveAspectRatio="none" aria-hidden="true"></svg><b id="start-leistung">--</b></div> <!-- cld0024 -->
                <div class="zeile"><span>Vorlauf / Rücklauf</span><b id="val-Temp. Vorlauf">--</b> / <b id="val-Temp. Ruecklauf">--</b> °C</div>
                <div class="zeile wert-aendern"><span>Warmwasser Min</span>
                    <div>
                        <button type="button" class="wert-pfeil" onclick="aendere_start('wwmin', -1)" aria-label="Warmwasser Min kleiner"><i class="zeichen zeichen-minus"></i></button> <!-- cld0034 --> <!-- cld0066 -->
                        <div><b id="start-wert-wwmin">--</b><i class="einheit"> °C</i></div>
                        <button type="button" class="wert-pfeil" onclick="aendere_start('wwmin', 1)" aria-label="Warmwasser Min größer"><i class="zeichen zeichen-plus"></i></button> <!-- cld0034 --> <!-- cld0066 -->
                    </div>
                </div>
                <div class="zeile wert-aendern"><span>Warmwasser Max</span> <!-- cld0035 -->
                    <div>
                        <button type="button" class="wert-pfeil" onclick="aendere_start('wwmax', -1)" aria-label="Warmwasser Max kleiner"><i class="zeichen zeichen-minus"></i></button> <!-- cld0034 --> <!-- cld0066 -->
                        <div><b id="start-wert-wwmax">--</b><i class="einheit"> °C</i></div>
                        <button type="button" class="wert-pfeil" onclick="aendere_start('wwmax', 1)" aria-label="Warmwasser Max größer"><i class="zeichen zeichen-plus"></i></button> <!-- cld0034 --> <!-- cld0066 -->
                    </div>
                </div>
            </div>
            <!-- ENDE Zeilen, aenderbare Werte mit Pfeilen --> <!-- cld0032 -->
            <div class="zustaende">
                <div class="zustand"><span>Verdichter</span><div id="stat-Verdichter_Status" class="status-pill">AUS</div></div>
                <div class="zustand"><span>Heizpumpe</span><div id="stat-Heizkreispumpe" class="status-pill">AUS</div></div>
                <div class="zustand"><span>WW Pumpe</span><div id="stat-Warmwasservorrang" class="status-pill">AUS</div></div>
                <div class="zustand"><span>Störung</span><div id="text-Stoerung" class="status-pill">--</div></div> <!-- cld0001 -->
            </div>
            <!-- ENDE Live Daten --> <!-- cld0009 -->
            <div id="start-meldung" class="nur-vorlesen" role="status"></div> <!-- sichtbar ist das grosse Fenster --> <!-- cld0021 cld0032 -->
            <div class="footer">
                <div class="footer-info">
                    <div class="burn-in-zeile"> <!-- cld0030 -->
                        <div id="burn-in-timer">Burn in Protection Start in: --:--</div>
                        <button type="button" id="burn-in-test" onclick="runBurnInProtection(5)" aria-label="Burn in Protection testen">Test</button> <!-- cld0030 -->
                    </div>
                    <div id="last-update-time">Lade...</div>
                </div>
                <div class="copyright">Version <?php echo htmlspecialchars(PROGRAMM_VERSION, ENT_QUOTES, 'UTF-8'); ?> &middot; &copy; reibbi</div> <!-- cld0049 cld0056 -->
            </div>
        </div>
    </div>
    </section>

    <!-- START Seite Heizkurve --> <!-- cld0006 -->
    <section class="seite">
        <div class="main-layout">
            <div class="column-left anzeige-gross diagramm-spalte"> <!-- cld0012 -->
                <h2>Heizkurve</h2>
                <div class="kurve-legende">
                    <span><i></i>Einstellung</span>
                    <span><i class="legende-standard"></i>Standard</span>
                    <span><i class="legende-werk"></i>Werk</span> <!-- cld0031 -->
                </div>
                <div class="kurve-rahmen" id="kurve-rahmen"> <!-- cld0022 -->
                <svg id="heizkurve-bild" viewBox="0 0 360 230" role="img" aria-label="Heizkurve: Rücklauf-Solltemperatur je Außentemperatur">
                    <g id="kurve-zeichnung"></g>
                </svg>
                <!-- START Punkte ziehen: Reihenfolge wie kurve_punkte. Eigene Flaechen, weil Browser das Scrollen auf SVG-Teilen nicht sperren --> <!-- cld0008 -->
                <div class="kurve-griff"></div>
                <div class="kurve-griff"></div>
                <div class="kurve-griff"></div>
                <!-- ENDE Punkte ziehen --> <!-- cld0008 -->
                </div>
                <div id="kurve-info" class="detail-info">Heizkurve wird geladen...</div>
                <!-- START Regler unter dem Diagramm --> <!-- cld0033 -->
                <div class="regler-reihe">
                    <div class="regler regler-versatz">
                        <span>Raum-Versatz</span>
                        <button type="button" class="btn-step" onclick="aendere_versatz(-1)" aria-label="Raum-Versatz kleiner"><i class="zeichen zeichen-minus"></i></button> <!-- cld0066 -->
                        <div id="versatz-wert" class="regler-wert">--</div>
                        <button type="button" class="btn-step" onclick="aendere_versatz(1)" aria-label="Raum-Versatz größer"><i class="zeichen zeichen-plus"></i></button> <!-- cld0066 -->
                    </div>
                    <div class="regler">
                        <span>−15 °C</span>
                        <button type="button" class="btn-step" onclick="aendere_punkt(2, -1)" aria-label="Punkt bei -15 Grad niedriger"><i class="zeichen zeichen-minus"></i></button> <!-- cld0066 -->
                        <div id="punkt-kalt" class="regler-wert">--</div>
                        <button type="button" class="btn-step" onclick="aendere_punkt(2, 1)" aria-label="Punkt bei -15 Grad höher"><i class="zeichen zeichen-plus"></i></button> <!-- cld0066 -->
                    </div>
                    <div class="regler">
                        <span>0 °C (Knick)</span>
                        <button type="button" class="btn-step" onclick="aendere_punkt(1, -1)" aria-label="Knick bei 0 Grad niedriger"><i class="zeichen zeichen-minus"></i></button> <!-- cld0066 -->
                        <div id="punkt-null" class="regler-wert">--</div>
                        <button type="button" class="btn-step" onclick="aendere_punkt(1, 1)" aria-label="Knick bei 0 Grad höher"><i class="zeichen zeichen-plus"></i></button> <!-- cld0066 -->
                    </div>
                    <div class="regler">
                        <span>+18 °C</span>
                        <button type="button" class="btn-step" onclick="aendere_punkt(0, -1)" aria-label="Punkt bei +18 Grad niedriger"><i class="zeichen zeichen-minus"></i></button> <!-- cld0066 -->
                        <div id="punkt-warm" class="regler-wert">--</div>
                        <button type="button" class="btn-step" onclick="aendere_punkt(0, 1)" aria-label="Punkt bei +18 Grad höher"><i class="zeichen zeichen-plus"></i></button> <!-- cld0066 -->
                    </div>
                </div>
                <!-- ENDE Regler unter dem Diagramm --> <!-- cld0033 -->
            </div>
            <div class="column-right regler-spalten"> <!-- cld0012 -->
                <h3>Übernehmen</h3> <!-- cld0033 -->
                <button type="button" id="kurve-senden" class="btn-senden" onclick="sende_kurve()" disabled>Senden</button>
                <div class="kurve-tasten">
                    <button type="button" id="kurve-verwerfen" onclick="verwerfe_kurve()" disabled>Änderung verwerfen</button>
                    <button type="button" id="kurve-standard" onclick="lade_standard_in_entwurf()" disabled>Zurück zum Standard</button>
                    <button type="button" id="kurve-speichern" onclick="speichere_standard()" disabled>Als Standard speichern</button>
                </div>
                <div id="kurve-meldung" class="detail-info" role="status"></div>
                <div id="standard-info" class="detail-info"></div>
                <div id="kurve-jetzt" class="detail-info"></div>
                <!-- START Erklaerung --> <!-- cld0031 -->
                <div class="detail-info kurve-erklaerung">
                    <span><b>Raum-Versatz:</b> ganze Kurve höher oder tiefer, +1 macht den Raum etwa 1 Grad wärmer.</span>
                    <span><b>−15 °C:</b> wirkt nur bei Frost. <b>0 °C (Knick):</b> wirkt am meisten um 0 °C. <b>+18 °C:</b> wirkt bei mildem Wetter.</span>
                </div>
                <!-- ENDE Erklaerung --> <!-- cld0031 -->

                <!-- START Gespeicherte Einstellungen --> <!-- cld0007 -->
                <div class="einstellungen">
                    <h3>Gespeicherte Einstellungen</h3>
                    <div id="einstellungen-liste"></div>
                    <div class="einstellung-neu">
                        <input type="text" id="einstellung-name" maxlength="30" placeholder="Name, z. B. Winter" aria-label="Name der Einstellung" autocomplete="off">
                        <button type="button" onclick="speichere_einstellung()">Speichern</button>
                    </div>
                    <div id="einstellung-meldung" class="detail-info" role="status"></div>
                </div>
                <!-- ENDE Gespeicherte Einstellungen --> <!-- cld0007 -->
            </div>
        </div>
    </section>
    <!-- ENDE Seite Heizkurve --> <!-- cld0006 -->

    <!-- START Seite Zeiten --> <!-- cld0010 -->
    <section class="seite">
        <div class="main-layout">
            <div class="column-left zeiten-spalten"> <!-- cld0012 -->
                <h2>Zeitprogramme</h2>
                <div class="auswahl" id="zeit-programme">
                    <button type="button" data-programm="2" onclick="waehle_programm(2)">Heizung</button>
                    <button type="button" data-programm="0" onclick="waehle_programm(0)">Warmwasser</button>
                    <button type="button" data-programm="1" onclick="waehle_programm(1)">Zirkulation</button>
                </div>
                <div id="zeit-gruppen">Zeiten werden geladen...</div>
                <div class="zeit-skala"><span>0</span><span>6</span><span>12</span><span>18</span><span>24 Uhr</span></div>
                <div class="zeit-editor zeit-aendern"> <!-- cld0012 -->
                    <label>Gilt für die markierten Tage</label>
                    <div class="auswahl" id="zeit-tage"></div>
                    <label id="zeit-was"></label>
                    <div id="zeit-fenster"></div>
                    <button type="button" id="zeit-neu" onclick="neues_fenster()" disabled>+ Zeitfenster</button>
                </div>
                <div class="zeit-editor">
                    <button type="button" id="zeit-senden" class="btn-senden" onclick="sende_zeiten()" disabled>Senden</button>
                    <div class="kurve-tasten">
                        <button type="button" id="zeit-verwerfen" onclick="verwerfe_zeiten()" disabled>Änderung verwerfen</button>
                        <button type="button" id="zeit-standard" onclick="lade_zeit_standard()" disabled>Zurück zum Standard</button>
                        <button type="button" id="zeit-speichern" onclick="speichere_zeit_standard()" disabled>Als Standard speichern</button>
                    </div>
                    <div id="zeit-meldung" class="detail-info" role="status"></div>
                    <div id="zeit-info" class="detail-info"></div>
                </div>
            </div>
            <div class="column-right" id="absenk-kasten">
                <h3>Absenkung der Heizung</h3>
                <div class="befehl-zeile">
                    <label>Absenktemperatur</label>
                    <div class="stepper">
                        <button type="button" class="btn-step" onclick="aendere_absenkung('absenk', -1)" aria-label="Absenktemperatur kleiner"><i class="zeichen zeichen-minus"></i></button> <!-- cld0066 -->
                        <div id="absenk-wert" class="regler-wert">--</div>
                        <button type="button" class="btn-step" onclick="aendere_absenkung('absenk', 1)" aria-label="Absenktemperatur größer"><i class="zeichen zeichen-plus"></i></button> <!-- cld0066 -->
                    </div>
                </div>
                <div class="befehl-zeile">
                    <label>Aufheiztemperatur</label>
                    <div class="stepper">
                        <button type="button" class="btn-step" onclick="aendere_absenkung('aufheiz', -1)" aria-label="Aufheiztemperatur kleiner"><i class="zeichen zeichen-minus"></i></button> <!-- cld0066 -->
                        <div id="aufheiz-wert" class="regler-wert">--</div>
                        <button type="button" class="btn-step" onclick="aendere_absenkung('aufheiz', 1)" aria-label="Aufheiztemperatur größer"><i class="zeichen zeichen-plus"></i></button> <!-- cld0066 -->
                    </div>
                </div>
                <button type="button" id="absenk-senden" class="btn-senden" onclick="sende_absenkung()" disabled>Senden</button>
                <div id="absenk-meldung" class="detail-info" role="status"></div>
                <div id="absenk-info" class="detail-info"></div>
            </div>
        </div>
    </section>
    <!-- ENDE Seite Zeiten --> <!-- cld0010 -->

    <!-- START Seite COP --> <!-- cld0011 -->
    <section class="seite" id="cop-seite" hidden> <!-- cld0040 -->
        <div class="main-layout">
            <div class="column-left anzeige-gross diagramm-spalte"> <!-- cld0012 -->
                <h2>COP der Heizung (ca.)</h2> <!-- cld0025 -->
                <div class="zeitraum-zeile"> <!-- cld0029 -->
                    <div class="auswahl" id="cop-zeitraum">
                        <button type="button" data-zeitraum="tag" onclick="waehle_zeitraum('cop', 'tag')">Tag</button>
                        <button type="button" data-zeitraum="woche" onclick="waehle_zeitraum('cop', 'woche')">Woche</button>
                        <button type="button" data-zeitraum="monat" onclick="waehle_zeitraum('cop', 'monat')">Monat</button>
                    </div>
                    <div class="stepper">
                        <button type="button" id="cop-zurueck" class="btn-step" onclick="blaettere_cop(-1)" aria-label="Zurück" disabled><i class="zeichen zeichen-zurueck"></i></button> <!-- cld0066 -->
                        <div id="cop-tag" class="cop-tag">--</div>
                        <button type="button" id="cop-vor" class="btn-step" onclick="blaettere_cop(1)" aria-label="Vor" disabled><i class="zeichen zeichen-vor"></i></button> <!-- cld0066 -->
                    </div>
                </div>
                <svg id="cop-bild" viewBox="0 0 360 210" role="img" aria-label="COP der Heizung über den Tag"></svg>
                <div class="kurve-legende">
                    <span><i></i>COP</span>
                    <span><i class="legende-standard"></i>Durchschnitt</span> <!-- cld0029 -->
                    <span id="cop-legende-warmwasser"><i class="legende-warmwasser"></i>Warmwasser läuft</span> <!-- cld0029 -->
                </div>
                <div id="cop-info" class="detail-info">Werte werden geladen...</div>
            </div>
            <div class="column-right cop-spalten"> <!-- cld0012 -->
                <?php
                foreach(['tag' => 'Dieser Tag', 'monat' => 'Dieser Monat'] as $zeitraum => $titel)
                {
                ?>
                <div class="cop-zahlen" id="cop-zahlen-<?php echo $zeitraum; ?>"> <!-- cld0029 -->
                    <h3><?php echo $titel; ?></h3>
                    <div class="zeile"><span>COP Heizung</span><b id="cop-<?php echo $zeitraum; ?>-cop">--</b></div>
                    <div class="zeile"><span>Wärme Heizung</span><b id="cop-<?php echo $zeitraum; ?>-waerme">--</b> kWh</div>
                    <div class="zeile"><span>Strom Heizung</span><b id="cop-<?php echo $zeitraum; ?>-strom_heizung">--</b> kWh</div>
                    <div class="zeile"><span>Strom Warmwasser</span><b id="cop-<?php echo $zeitraum; ?>-strom_warmwasser">--</b> kWh</div>
                    <div class="zeile"><span>Strom Standby</span><b id="cop-<?php echo $zeitraum; ?>-strom_standby">--</b> kWh</div>
                </div>
                <?php
                }
                ?>
            </div>
        </div>
    </section>
    <!-- ENDE Seite COP --> <!-- cld0011 -->

    <!-- START Seite Werte, nur Anzeige --> <!-- cld0003 -->
    <section class="seite">
        <div class="werte-gruppe">
            <h3>Einstellungen der Pumpe</h3> <!-- cld0036 -->
            <div class="grid">
                <div class="card"><span>Heizgrenze</span><b id="val-HKR Heizgrenze">--</b> °C</div>
                <div class="card"><span>Aufheiztemp.</span>+<b id="val-HKR Aufheiztemp. (K)">--</b> °C</div>
                <div class="card"><span>Absenktemp.</span><b id="val-HKR Absenktemp. (K)">--</b> °C</div>
                <div class="card"><span>Verdichter Ges.</span><b id="val-BSZ Verdichter Betriebsst. ges">--</b> h</div>
            </div>
        </div>
        <?php
        foreach($detail_gruppen as $gruppe => $detail_werte)
        {
        ?>
        <div class="werte-gruppe">
            <h3><?php echo htmlspecialchars($gruppe, ENT_QUOTES, 'UTF-8'); ?></h3>
            <div class="grid">
                <?php
                foreach($detail_werte as $detail)
                {
                ?>
                <div class="card">
                    <span><?php echo htmlspecialchars($detail[1], ENT_QUOTES, 'UTF-8'); ?></span>
                    <b data-wert="<?php echo htmlspecialchars($detail[0], ENT_QUOTES, 'UTF-8'); ?>" data-einheit="<?php echo htmlspecialchars($detail[2], ENT_QUOTES, 'UTF-8'); ?>">--</b>
                </div>
                <?php
                }
                ?>
            </div>
        </div>
        <?php
        }
        ?>
        <div id="uhr-info" class="detail-info">Pumpenuhr: noch nicht geprüft</div>
    </section>
    <!-- ENDE Seite Werte --> <!-- cld0003 -->

    <!-- START Seite Einstellungen: Adressen und Ports --> <!-- cld0036 cld0069 -->
    <section class="seite einstellungen-seite">
        <div class="werte-gruppe">
            <h3>Einstellungen</h3>
            <div class="info-tasten">
                <button type="button" onclick="document.getElementById('info-fenster').showModal()">Anleitung und Info</button>
                <button type="button" onclick="oeffne_sicherung()">Export / Import</button> <!-- cld0058 -->
            </div>
        </div>
        <div class="werte-gruppe">
            <!-- START Abfrage ein- und ausschalten, gilt sofort ohne Speichern --> <!-- cld0045 -->
            <div class="schalter-zeile">
                <div>
                    <b>Abfrage der Wärmepumpe</b>
                    <div class="detail-info">Bei „Aus“ kommen keine neuen Werte und es gehen keine Befehle an die Wärmepumpe, auch nicht von Loxone oder anderen Systemen. Die Heizung selbst läuft normal weiter.</div>
                </div>
                <div class="auswahl">
                    <button type="button" id="abfrage-an" onclick="schalte_abfrage('an')" aria-pressed="false" disabled>An</button>
                    <button type="button" id="abfrage-aus" class="aus" onclick="schalte_abfrage('aus')" aria-pressed="false" disabled>Aus</button>
                </div>
            </div>
            <!-- ENDE Abfrage ein- und ausschalten --> <!-- cld0045 -->
            <!-- START Sprache und Stil, gelten sofort und nur auf diesem Geraet --> <!-- cld0062 cld0063 -->
            <div class="schalter-zeile">
                <div>
                    <b lang="de">Sprache / Language</b>
                    <div class="detail-info">Gilt nur auf diesem Gerät.</div>
                </div>
                <div class="auswahl sprach-auswahl">
                    <?php foreach($sprachen as $name => $text): ?>
                    <button type="button" class="<?php echo $name === $sprache ? "aktiv" : ""; ?>" onclick="waehle_sprache('<?php echo $name; ?>')" aria-pressed="<?php echo $name === $sprache ? "true" : "false"; ?>"><?php echo $text; ?></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="schalter-zeile">
                <div>
                    <b>Stil</b>
                    <div class="detail-info">Farben und Schrift der Seite, gilt nur auf diesem Gerät.</div>
                </div>
                <div class="auswahl">
                    <button type="button" id="stil-knopf" onclick="oeffne_stil()" aria-haspopup="dialog"><?php echo $stile[$stil]; ?></button>
                </div>
            </div>
            <!-- ENDE Sprache und Stil --> <!-- cld0062 cld0063 -->
        </div>
        <div class="werte-gruppe">
            <div class="verbindung-felder">
                <div>
                    <label for="pumpe_adresse">Wärmepumpe (Wandler): IP oder Name</label>
                    <input type="text" id="pumpe_adresse" maxlength="253" autocomplete="off" autocapitalize="off" spellcheck="false">
                </div>
                <div>
                    <label for="pumpe_port">Port</label>
                    <input type="text" id="pumpe_port" inputmode="numeric" maxlength="5" autocomplete="off" autocapitalize="off" spellcheck="false">
                </div>
                <div>
                    <label for="loxone_adresse">UDP Datenversand: IP oder Name, leer = aus</label> <!-- cld0047 -->
                    <input type="text" id="loxone_adresse" maxlength="253" autocomplete="off" autocapitalize="off" spellcheck="false">
                </div>
                <div>
                    <label for="loxone_port">Port</label> <!-- cld0047 -->
                    <input type="text" id="loxone_port" inputmode="numeric" maxlength="5" autocomplete="off" autocapitalize="off" spellcheck="false">
                </div>
                <!-- START Woher der Strom kommt --> <!-- cld0048 -->
                <div class="schalter-zeile feld-breit">
                    <div>
                        <b>Leistungsmessung (Strom)</b>
                        <div id="strom-text" class="detail-info"></div>
                    </div>
                    <div class="auswahl">
                        <button type="button" id="strom-pumpe" onclick="waehle_strom('pumpe')" aria-pressed="false">Intern</button>
                        <button type="button" id="strom-shelly" onclick="waehle_strom('shelly')" aria-pressed="false">Extern Shelly</button>
                    </div>
                </div>
                <!-- ENDE Woher der Strom kommt --> <!-- cld0048 -->
                <div id="shelly-adresse-feld" class="feld-breit"> <!-- cld0038 cld0048 -->
                    <label for="shelly_adresse">Shelly: IP oder Name, leer = kein COP</label>
                    <input type="text" id="shelly_adresse" maxlength="253" autocomplete="off" autocapitalize="off" spellcheck="false">
                </div>
                <div id="shelly-modell-feld" class="feld-breit"> <!-- cld0046 cld0048 -->
                    <label for="shelly_modell">Modell vom Shelly</label>
                    <select id="shelly_modell">
                        <option value="3em">3EM (erste Generation), dreiphasig</option>
                        <option value="pro3em">Pro 3EM oder 3EM Gen3, dreiphasig</option>
                        <option value="em">EM, Pro EM, EM Gen3 oder Gen4, einphasig</option>
                    </select>
                </div>
                <div class="feld-breit"> <!-- cld0039 -->
                    <label for="warmwasser_pumpe">Warmwasser</label>
                    <select id="warmwasser_pumpe">
                        <option value="">Bitte wählen</option>
                        <option value="eigen">Eigene Wärmepumpe nur für Warmwasser</option>
                        <option value="gemeinsam">Macht die Heizungs-Wärmepumpe mit</option>
                    </select>
                </div>
                <!-- START Woher die Waermemenge kommt. Gespeichert wird nur der Durchfluss, 0 = Pumpe zaehlt --> <!-- cld0046 -->
                <div class="schalter-zeile feld-breit">
                    <div>
                        <b>Wärmemenge für den COP</b>
                        <div id="waerme-text" class="detail-info"></div>
                    </div>
                    <div class="auswahl">
                        <button type="button" id="waerme-pumpe" onclick="waehle_waerme(true)" aria-pressed="false">Pumpe zählt</button>
                        <button type="button" id="waerme-durchfluss" onclick="waehle_waerme(false)" aria-pressed="false">Durchfluss</button>
                    </div>
                </div>
                <!-- ENDE Woher die Waermemenge kommt --> <!-- cld0046 -->
                <div id="durchfluss-feld" class="feld-breit"> <!-- cld0038 cld0046 -->
                    <label for="durchfluss">Gemessener Durchfluss im Heizkreis in l/h</label>
                    <input type="text" id="durchfluss" inputmode="numeric" maxlength="5" autocomplete="off">
                </div>
                <button type="button" id="messen-knopf" class="feld-breit" onclick="oeffne_messen()" hidden>Durchfluss messen</button> <!-- cld0038 cld0039 cld0046 -->
                <div id="messen-bedingungen" class="detail-info feld-breit"></div> <!-- cld0039 -->
            </div>
            <div class="info-tasten verbindung-tasten"> <!-- cld0037 -->
                <button type="button" id="verbindung-standard" onclick="lade_verbindung_standard()" disabled>Standard eintragen</button>
                <button type="button" id="verbindung-testen" onclick="teste_verbindung()" disabled>Kommunikation testen</button> <!-- cld0037 -->
                <button type="button" id="verbindung-senden" class="btn-senden" onclick="speichere_verbindung()" disabled>Speichern</button>
            </div>
            <div id="verbindung-meldung" class="detail-info" role="status"></div>
        </div>
    </section>
    <!-- ENDE Seite Einstellungen --> <!-- cld0036 cld0069 -->
    </div>
    </div>
    <script>
        const cop_berechnung = <?php echo json_encode($cop_berechnung, JSON_UNESCAPED_UNICODE); ?>; //cld0038 //cld0063
        let cop_eingerichtet = <?php echo json_encode($cop_eingerichtet); ?>; //cld0040 //cld0053
        const modusNamen = { 0: "Wärmepumpe Aus", 1: "Automatik", 2: "Kühlbetrieb", 3: "Sommerbetrieb", 4: "Dauerbetrieb", 5: "Absenkbetrieb", 6: "Urlaub", 7: "Partymodus" };
        // START Drei Seiten zum Wischen //cld0005
        // Nummern der Seiten, die es gerade gibt. Ausgeblendete zaehlen beim Wischen nicht mit //cld0040
        function sichtbare_seiten()
        {
            const nummern = [];
            document.querySelectorAll('.seite').forEach((seite, nummer) =>
            {
                if(!seite.hidden)
                {
                    nummern.push(nummer);
                }
            });
            return nummern;
        }

        let seite_vorher = 0; //cld0069

        function zeige_seite(nummer, bewegung = 'smooth') //cld0069
        {
            const seiten = document.getElementById('seiten');
            const ziel = sichtbare_seiten().indexOf(nummer); //cld0040
            if(ziel >= 0) //cld0040
            {
                seiten.scrollTo({ left: ziel * seiten.clientWidth, behavior: bewegung }); //cld0040 //cld0069
            }
        }

        function markiere_seite()
        {
            const seiten = document.getElementById('seiten');
            const aktuelle = sichtbare_seiten()[Math.round(seiten.scrollLeft / seiten.clientWidth)]; //cld0040
            document.querySelectorAll('.seiten-nav button').forEach((knopf, nummer) =>
            {
                knopf.classList.toggle('aktiv', nummer === aktuelle);
            });
            if(aktuelle !== 1)
            {
                schliesse_kurve_frage(); //cld0022
                sperre_kurve(); //cld0022
            }
            if(aktuelle === 5 && seite_vorher !== 5) //cld0069
            {
                lade_verbindung();
            }
            seite_vorher = aktuelle; //cld0069
        }
        // ENDE Drei Seiten zum Wischen //cld0005

        // START Anleitung, Adressen und Ports //cld0036
        const verbindung_felder = ['pumpe_adresse', 'pumpe_port', 'loxone_adresse', 'loxone_port', 'shelly_adresse', 'durchfluss', 'warmwasser_pumpe', 'shelly_modell']; //cld0038 //cld0039 //cld0046
        let pumpe_zaehlt = false;  // Waermemenge kommt von der Pumpe, dann braucht es keinen Durchfluss //cld0046
        let messen_bereit = false; // alles zum Messen da //cld0046
        let strom_quelle = 'shelly'; // oder pumpe //cld0048
        let zaehler = null;          // was gerade gemessen wird, kommt von messen.php //cld0048
        let verbindung_standard = null;
        let abfrage_ist_aus = false; //cld0053
        let verbindung_gespeichert = null; // Felder, wie sie zuletzt geladen wurden //cld0069

        function schliesse_fenster(name)
        {
            document.getElementById(name).close();
        }

        // Beispiele mit der Adresse, unter der die Seite gerade offen ist, dann passen sie auch bei https //cld0047
        function zeige_beispiele()
        {
            document.querySelectorAll('.beispiele code').forEach(feld =>
            {
                feld.innerText = new URL(feld.dataset.aufruf, location.href).href;
            });
        }
        zeige_beispiele();

        // Oeffnet die Anleitung gleich bei der passenden Ueberschrift //cld0038 //cld0043
        function zeige_anleitung(ueberschrift)
        {
            document.getElementById('info-fenster').showModal();
            document.getElementById(ueberschrift).scrollIntoView();
        }

        function verbindung_meldung(text)
        {
            document.getElementById('verbindung-meldung').innerText = text;
        }

        function zeige_verbindung(werte)
        {
            verbindung_felder.forEach(feld =>
            {
                document.getElementById(feld).value = werte[feld];
            });
            // START 0 steht fuer die Pumpe und soll nicht als Durchfluss im Feld stehen //cld0046
            const zaehlt = (werte.durchfluss === "0");
            if(zaehlt)
            {
                document.getElementById('durchfluss').value = "";
            }
            waehle_waerme(zaehlt);
            waehle_strom(werte.strom_quelle); //cld0048
            // ENDE 0 steht fuer die Pumpe //cld0046
        }

        // START Woher die Waermemenge kommt //cld0046
        function waehle_waerme(zaehlt)
        {
            pumpe_zaehlt = zaehlt;
            const knopf_pumpe = document.getElementById('waerme-pumpe');
            const knopf_durchfluss = document.getElementById('waerme-durchfluss');
            knopf_pumpe.classList.toggle('aktiv', zaehlt);
            knopf_durchfluss.classList.toggle('aktiv', !zaehlt);
            knopf_pumpe.setAttribute('aria-pressed', zaehlt);
            knopf_durchfluss.setAttribute('aria-pressed', !zaehlt);

            zeige_zaehler(); //cld0048
            document.getElementById('durchfluss-feld').hidden = zaehlt;
            zeige_messen_knopf();
        }

        // START Woher der Strom kommt und was gerade gemessen wird //cld0048
        function waehle_strom(quelle)
        {
            strom_quelle = quelle;
            const intern = (quelle === 'pumpe');
            const knopf_pumpe = document.getElementById('strom-pumpe');
            const knopf_shelly = document.getElementById('strom-shelly');
            knopf_pumpe.classList.toggle('aktiv', intern);
            knopf_shelly.classList.toggle('aktiv', !intern);
            knopf_pumpe.setAttribute('aria-pressed', intern);
            knopf_shelly.setAttribute('aria-pressed', !intern);
            document.getElementById('shelly-adresse-feld').hidden = intern;
            document.getElementById('shelly-modell-feld').hidden = intern;
            zeige_zaehler();
        }

        function strom_text()
        {
            if(strom_quelle === 'pumpe')
            {
                if(zaehler === null)
                {
                    return "Kommt vom Stromzähler in der Wärmepumpe.";
                }
                if(zaehler.pumpe_strom === null)
                {
                    return "⚠ Deine Wärmepumpe meldet keinen Strom, sie hat wahrscheinlich keinen Zähler. Ohne Shelly gibt es dann keinen COP.";
                }
                return "Kommt von der Wärmepumpe, jetzt " + Math.round(zaehler.pumpe_strom.watt) + " W, Zähler " + Math.round(zaehler.pumpe_strom.kwh) + " kWh.";
            }
            // Der Messwert gehoert zur gespeicherten Quelle, nicht zu der gerade angetippten
            if(zaehler !== null && zaehler.quelle === 'shelly' && zaehler.watt !== null)
            {
                return "Kommt vom Shelly, jetzt " + zaehler.watt + " W.";
            }
            if(document.getElementById('shelly_adresse').value.trim() === "") //cld0049
            {
                return "Kein Shelly eingetragen, dann gibt es keinen COP.";
            }
            return "Kommt vom Shelly.";
        }

        function waerme_text()
        {
            if(!pumpe_zaehlt)
            {
                return "Wird aus Durchfluss, Vorlauf und Rücklauf berechnet.";
            }
            let text = "Kommt vom Wärmezähler der Pumpe, ein Durchfluss ist nicht nötig.";
            if(zaehler !== null && zaehler.pumpe_waerme !== null)
            {
                text += " Er steht auf " + Math.round(zaehler.pumpe_waerme) + " kWh und muss beim Heizen steigen.";
            }
            return text;
        }

        function zeige_zaehler()
        {
            document.getElementById('strom-text').innerText = strom_text();
            document.getElementById('waerme-text').innerText = waerme_text();
        }
        // ENDE Woher der Strom kommt //cld0048

        // Eine laufende Messung bleibt immer erreichbar, sonst koennte man sie hier nicht abbrechen
        function zeige_messen_knopf()
        {
            const laeuft = (messung_stand !== null && messung_stand.aktiv);
            document.getElementById('messen-knopf').hidden = !laeuft && (pumpe_zaehlt || !messen_bereit);
            document.getElementById('messen-bedingungen').hidden = pumpe_zaehlt;
        }
        // ENDE Woher die Waermemenge kommt //cld0046

        function uebernehme_verbindung(antwort)
        {
            verbindung_standard = antwort.standard;
            zeige_verbindung(antwort.verbindung);
            verbindung_gespeichert = JSON.stringify(lies_verbindung_felder()); //cld0069
            cop_eingerichtet = (antwort.verbindung.shelly_adresse !== "" || antwort.verbindung.strom_quelle === 'pumpe'); //cld0053
            // Den Hinweis gibt es nur auf einer neuen Installation //cld0049
            const einrichten = document.getElementById('einrichten-balken');
            if(einrichten !== null)
            {
                einrichten.hidden = (antwort.verbindung.pumpe_adresse !== "");
            }
            document.getElementById('verbindung-standard').disabled = false;
            document.getElementById('verbindung-testen').disabled = false; //cld0037
            document.getElementById('verbindung-senden').disabled = false;
            lade_messung(); //cld0039
        }

        // START Sprache und Stil, beides merkt sich nur dieses Geraet //cld0062 //cld0063
        const gebiet = <?php echo json_encode($gebiet); ?>;
        const komma = <?php echo json_encode($komma); ?>;

        function merke_auswahl(name, wert)
        {
            document.cookie = name + '=' + wert + '; max-age=34560000; SameSite=Lax'; // 400 Tage, laenger erlaubt kein Browser
        }

        // Die Texte setzt der Server ein, deshalb neu laden
        function waehle_sprache(sprache)
        {
            merke_auswahl('sprache', sprache);
            sessionStorage.setItem('seite', 5); // danach wieder hier weitermachen //cld0069
            location.reload();
        }

        function oeffne_stil()
        {
            document.getElementById('stil-fenster').showModal();
        }

        function waehle_stil(stil)
        {
            // Beim ersten Mal mit den Farben beginnen, die gerade zu sehen sind //cld0064
            if(stil === 'eigen' && lies_farben('farben') === null)
            {
                const jetzt = getComputedStyle(document.documentElement);
                const farben = eigene_namen.map(name => jetzt.getPropertyValue('--' + name).trim());
                merke_auswahl('farben_anfang', farben_text(farben)); // dorthin geht es beim Zuruecksetzen
                merke_farben(farben);
            }
            merke_auswahl('stil', stil);
            zeige_stil(stil);
            zeige_farben(stil); //cld0064
        }

        // START Eigene Farben waehlen //cld0064
        function farben_text(farben)
        {
            return farben.map(farbe => farbe.slice(1)).join('-');
        }

        function merke_farben(farben)
        {
            merke_auswahl('farben', farben_text(farben));
            setze_eigene_farben(farben);
        }

        function zeige_farben(stil)
        {
            const auswahl = document.getElementById('farb-auswahl');
            auswahl.hidden = (stil !== 'eigen');
            if(auswahl.hidden)
            {
                return;
            }
            const farben = lies_farben('farben') || farben_standard;
            eigene_namen.forEach((name, i) => document.getElementById('farbe-' + name).value = farben[i]);
            zeige_farb_hinweis(farben);
            auswahl.scrollIntoView({ block: 'nearest' });
        }

        function zeige_farb_hinweis(farben)
        {
            const [bg, card, feld, primary, text] = farben;
            let hinweis = "Linien und blasse Schrift werden daraus gemischt.";
            if(farb_kontrast(text, card) < 4.5 || farb_kontrast(text, feld) < 3)
            {
                hinweis = "⚠ Die Schrift ist auf Flächen oder Tasten schlecht zu lesen.";
            }
            else if(farb_kontrast(primary, feld) < 2.5)
            {
                hinweis = "⚠ Der Akzent ist auf den Tasten kaum zu sehen.";
            }
            document.getElementById('farb-hinweis').innerText = hinweis;
        }

        function aendere_farben()
        {
            const farben = eigene_namen.map(name => document.getElementById('farbe-' + name).value);
            merke_farben(farben);
            zeige_farb_hinweis(farben);
            zeige_stil('eigen');
        }

        function beginne_farben()
        {
            merke_farben(lies_farben('farben_anfang') || farben_standard);
            waehle_stil('eigen');
        }
        // ENDE Eigene Farben waehlen //cld0064

        function zeige_stil(stil)
        {
            document.documentElement.dataset.stil = stil;
            document.querySelectorAll('.stil-kachel').forEach(kachel =>
            {
                const gewaehlt = (kachel.dataset.stil === stil);
                kachel.setAttribute('aria-pressed', gewaehlt);
                if(gewaehlt)
                {
                    document.getElementById('stil-knopf').innerText = kachel.querySelector('.stil-name').innerText;
                }
            });
            // Leiste oben am Handy in der gleichen Farbe
            const farbe = getComputedStyle(document.documentElement).getPropertyValue('--bg').trim();
            document.querySelector('meta[name="theme-color"]').content = farbe;
        }

        // Bei jedem Oeffnen verlaengern, sonst ist die Auswahl nach 400 Tagen weg
        merke_auswahl('sprache', document.documentElement.lang);
        ['farben', 'farben_anfang'].forEach(name => //cld0064
        {
            const farben = lies_farben(name);
            if(farben !== null)
            {
                merke_auswahl(name, farben_text(farben));
            }
        });
        waehle_stil(document.documentElement.dataset.stil);
        // ENDE Sprache und Stil //cld0062 //cld0063

        // Wer beim Ausfuellen kurz auf eine andere Seite wischt, soll nichts verlieren //cld0069
        function lade_verbindung()
        {
            if(verbindung_gespeichert !== null && verbindung_gespeichert !== JSON.stringify(lies_verbindung_felder()))
            {
                verbindung_meldung("Noch nicht gespeichert.");
                return;
            }
            verbindung_meldung("");
            fetch('verbindung.php').then(res => res.json()).then(uebernehme_verbindung).catch(e => verbindung_meldung("⚠ Einstellungen nicht lesbar."));
        }

        function lade_verbindung_standard()
        {
            zeige_verbindung(verbindung_standard);
            verbindung_meldung("Standard eingetragen. Mit Speichern gilt er.");
        }

        function lies_verbindung_felder() //cld0037
        {
            const daten = {};
            verbindung_felder.forEach(feld =>
            {
                daten[feld] = document.getElementById(feld).value.trim();
            });
            if(pumpe_zaehlt) //cld0046
            {
                daten.durchfluss = "0";
            }
            daten.strom_quelle = strom_quelle; //cld0048
            return daten;
        }

        // START Abfrage ein- und ausschalten //cld0045
        function zeige_abfrage(ist_aus)
        {
            const knopf_an = document.getElementById('abfrage-an');
            const knopf_aus = document.getElementById('abfrage-aus');
            knopf_an.disabled = false;
            knopf_aus.disabled = false;
            knopf_an.classList.toggle('aktiv', !ist_aus);
            knopf_aus.classList.toggle('aktiv', ist_aus);
            knopf_an.setAttribute('aria-pressed', !ist_aus);
            knopf_aus.setAttribute('aria-pressed', ist_aus);
            abfrage_ist_aus = ist_aus; //cld0053
            // Ohne Adresse gibt es nichts einzuschalten, dann reicht der Hinweis zum Einrichten //cld0053
            const einrichten = document.getElementById('einrichten-balken'); //cld0053
            const neu = (einrichten !== null && !einrichten.hidden); //cld0053
            document.getElementById('abfrage-balken').hidden = !ist_aus || neu; //cld0053
            document.getElementById('abfrage-balken-text').innerText = "Die Werte sind nicht aktuell.";
        }

        // Der Balken ist auch ohne offene Einstellungen da, deshalb steht die Meldung an beiden Stellen
        function abfrage_meldung(text)
        {
            verbindung_meldung(text);
            document.getElementById('abfrage-balken-text').innerText = text;
        }

        // Nur den Schalter neu laden, halb ausgefuellte Felder darunter bleiben stehen
        function schalte_abfrage(wert)
        {
            let erfolg = "✅ Abfrage eingeschaltet. Neue Werte kommen in spätestens einer Minute.";
            if(wert === 'aus')
            {
                erfolg = "✅ Abfrage ausgeschaltet.";
            }
            sende_an_speicher('verbindung.php', { abfrage: wert }, erfolg, abfrage_meldung, lade_messung);
        }
        // ENDE Abfrage ein- und ausschalten //cld0045

        // START Durchfluss messen //cld0039
        let messen_ergebnis = null; // letzte Messung
        let messen_durchfluss = null;

        // START Laufende Messung zeigen und vor Aenderungen warnen //cld0042
        let messung_stand = null;
        let nach_messung_abbruch = null; // was der Benutzer eigentlich tun wollte

        // Beim Zurueckstellen ist die Messung selbst schon vorbei
        function messung_laeuft()
        {
            return messung_stand !== null && messung_stand.aktiv && messung_stand.phase !== 'zurueck';
        }

        function ist_raum_erhoeht()
        {
            return messung_stand !== null && messung_stand.aktiv && messung_stand.raum_neu !== null
                && Math.abs(start_pumpe('hkrsoll') - messung_stand.raum_neu) < 0.05;
        }

        function zeige_messung_balken()
        {
            const laeuft = messung_laeuft();
            document.getElementById('messung-balken').hidden = !laeuft;
            if(laeuft)
            {
                document.getElementById('messung-balken-text').innerText = messung_text(messung_stand);
            }

            let knopf_text = "Durchfluss messen"; //cld0046
            if(laeuft)
            {
                knopf_text = "Messung läuft..."; //cld0046
            }
            document.getElementById('messen-knopf').innerText = knopf_text;
            document.getElementById('messen-knopf').classList.toggle('messen-laeuft', laeuft);

            const balken = document.getElementById('messen-fortschritt');
            balken.hidden = !laeuft;
            balken.value = 0;
            if(laeuft && messung_stand.beginn !== null)
            {
                balken.value = (messung_stand.zeit - messung_stand.beginn) / 60;
            }
        }

        // danach: Aenderung, die nach dem Abbrechen gemacht wird, null = nur abbrechen
        function frage_messung_abbrechen(danach)
        {
            nach_messung_abbruch = danach;
            let text = "Soll die Messung wirklich abgebrochen werden?";
            let knopf = "Messung abbrechen";
            if(danach !== null)
            {
                text = "Wenn du jetzt etwas änderst, wird die Messung abgebrochen.";
                knopf = "Abbrechen und ändern";
            }
            if(messung_stand.raum_neu !== null)
            {
                text += " Der Raum Soll wird dann wieder auf " + zahl_text(messung_stand.raum_alt) + " °C gestellt.";
            }
            document.getElementById('messung-frage-text').innerText = text;
            document.getElementById('messung-frage-ja').innerText = knopf;
            document.getElementById('messung-frage').showModal();
        }

        function bestaetige_messung_abbruch()
        {
            const danach = nach_messung_abbruch;
            fetch('messen.php', json_anfrage({ abbrechen: true })).then(res => res.json()).then(antwort =>
            {
                if(antwort.fehler)
                {
                    document.getElementById('messung-frage-text').innerText = "⚠ " + antwort.fehler;
                    return;
                }
                schliesse_fenster('messung-frage');
                zeige_messung(antwort);
                if(danach !== null)
                {
                    danach();
                }
            }).catch(e => document.getElementById('messung-frage-text').innerText = "⚠ Abbrechen fehlgeschlagen, es wurde nichts geändert.");
        }
        // ENDE Laufende Messung zeigen //cld0042

        // Was gerade laeuft, in Worten
        function messung_text(messung)
        {
            if(messung === null)
            {
                return "Noch nicht gemessen.";
            }
            if(!messung.aktiv)
            {
                return messung.hinweis;
            }
            if(messung.phase === 'stellen')
            {
                return "Raum Soll wird auf " + zahl_text(messung.raum_neu) + " °C gestellt, das dauert bis zu 2 Minuten.";
            }
            if(messung.phase === 'zurueck')
            {
                return messung.hinweis + " Raum Soll wird auf " + zahl_text(messung.raum_alt) + " °C zurückgestellt...";
            }

            let zusatz = "";
            if(messung.raum_neu !== null)
            {
                zusatz = " Raum Soll ist so lange " + zahl_text(messung.raum_neu) + " statt " + zahl_text(messung.raum_alt) + " °C.";
            }
            if(messung.beginn === null)
            {
                return "Warte, bis der Verdichter anspringt." + zusatz;
            }
            return "Der Verdichter heizt seit " + Math.round((messung.zeit - messung.beginn) / 60) + " von 40 Minuten." + zusatz;
        }

        function zeige_messung(antwort)
        {
            if(antwort.fehler)
            {
                document.getElementById('messen-stand').innerText = "⚠ " + antwort.fehler;
                return;
            }

            // Messen gibt es erst, wenn alles dafuer da ist
            const messung = antwort.messung;
            const laeuft = (messung !== null && messung.aktiv);
            messung_stand = messung; //cld0042
            zeige_messung_balken(); //cld0042
            zeige_abfrage(antwort.abfrage_aus); //cld0045
            messen_bereit = antwort.bereit; //cld0046
            zeige_messen_knopf(); //cld0046
            zaehler = antwort.zaehler; //cld0048
            zeige_zaehler(); //cld0048
            let fehlt = "";
            if(!antwort.bereit)
            {
                fehlt = "Durchfluss messen geht, sobald das hier überall passt:"; //cld0046
                antwort.bedingungen.forEach(bedingung =>
                {
                    let zeichen = "⚠ ";
                    if(bedingung.ok)
                    {
                        zeichen = "✅ ";
                    }
                    fehlt += "\n" + zeichen + bedingung.text;
                });
            }
            document.getElementById('messen-bedingungen').innerText = fehlt;

            document.getElementById('messen-stand').innerText = messung_text(messung);
            document.getElementById('messen-starten').hidden = laeuft;
            document.getElementById('messen-abbrechen').hidden = (!laeuft || messung.phase === 'zurueck');
            document.getElementById('messen-erhoehen').disabled = (antwort.grund !== "");
            let frage = "Den Raum Soll nicht erhöhen: " + antwort.grund;
            if(antwort.grund === "")
            {
                frage = "Soll der Raum Soll dafür von " + zahl_text(antwort.raum_alt) + " auf " + zahl_text(antwort.raum_neu)
                      + " °C gestellt werden, damit der Verdichter anspringt? Nach der Messung, spätestens nach 2,5 Stunden, wird er von selbst zurückgestellt. Die Seite darf dabei geschlossen sein.";
            }
            if(messung !== null && messung.ergebnis !== null)
            {
                frage = "Noch einmal messen: " + frage;
            }
            document.getElementById('messen-frage').innerText = frage;

            messen_ergebnis = null;
            if(messung !== null)
            {
                messen_ergebnis = messung.ergebnis;
            }
            document.getElementById('messen-rechnen').hidden = (messen_ergebnis === null);
            if(messen_ergebnis !== null)
            {
                document.getElementById('messen-werte').innerText = "✅ " + messen_ergebnis.zeit + ": Vorlauf " + zahl_text(messen_ergebnis.vorlauf)
                    + " °C, Rücklauf " + zahl_text(messen_ergebnis.ruecklauf) + " °C, Unterschied " + messen_ergebnis.unterschied.toFixed(2).replace('.', komma) //cld0063
                    + " °C, außen " + zahl_text(messen_ergebnis.aussen) + " °C, Strom " + messen_ergebnis.watt + " W";
            }
            pruefe_durchfluss(); //cld0041
        }

        function lade_messung()
        {
            fetch('messen.php').then(res => res.json()).then(zeige_messung)
                .catch(e => document.getElementById('messen-stand').innerText = "⚠ Messung nicht lesbar.");
        }

        function sende_messen(auftrag)
        {
            fetch('messen.php', json_anfrage(auftrag)).then(res => res.json()).then(zeige_messung)
                .catch(e => document.getElementById('messen-stand').innerText = "⚠ Senden fehlgeschlagen.");
        }

        // START Durchfluss pruefen: was ergibt er mit den gemessenen Temperaturen und dem gemessenen Strom? //cld0041
        function pruefe_durchfluss()
        {
            const eingabe = document.getElementById('messen-fluss').value.trim();
            const liter = parseInt(eingabe, 10);
            let text = "";
            let hinweis = "";
            messen_durchfluss = null;
            if(eingabe !== "" && (!/^\d+$/.test(eingabe) || liter < 100 || liter > 20000))
            {
                text = "⚠ Erlaubt ist 100 bis 20000 l/h.";
            }
            else if(eingabe !== "" && messen_ergebnis !== null)
            {
                messen_durchfluss = liter;
                // 1 Liter Wasser um 1 Grad erwaermen braucht 1,163 Wh
                const waerme = liter * 1.163 * messen_ergebnis.unterschied;
                const cop = waerme / messen_ergebnis.watt;
                text = "Ergibt " + zahl_text(waerme / 1000) + " kW Heizleistung und COP " + zahl_text(cop);
                hinweis = "Zur Kontrolle mit dem Typenschild der Wärmepumpe vergleichen. Liegt die Heizleistung weit daneben, stimmt der Durchfluss nicht.";
                if(cop < 2 || cop > 8)
                {
                    text = "⚠ " + text;
                    hinweis = "Dieser COP ist sehr ungewöhnlich, bitte den Durchfluss noch einmal prüfen.";
                }
            }
            document.getElementById('messen-ergebnis').innerText = text;
            document.getElementById('messen-hinweis').innerText = hinweis;
            document.getElementById('messen-uebernehmen').disabled = (messen_durchfluss === null);
        }

        // Aus dem Datenblatt gerechnet, auf 50 l/h gerundet, genauer ist es nicht
        function schaetze_durchfluss()
        {
            const leistung = parseFloat(document.getElementById('messen-leistung').value.replace(',', '.'));
            if(leistung > 0 && messen_ergebnis !== null && messen_ergebnis.unterschied >= 1)
            {
                document.getElementById('messen-fluss').value = Math.round(leistung * 1000 / (1.163 * messen_ergebnis.unterschied) / 50) * 50;
                pruefe_durchfluss();
            }
        }
        // ENDE Durchfluss pruefen //cld0041

        function oeffne_messen()
        {
            // Mit dem eingestellten Wert anfangen, 0 heisst Waermezaehler der Pumpe //cld0041
            let liter = document.getElementById('durchfluss').value.trim(); //cld0041
            if(liter === "0") //cld0041
            {
                liter = "";
            }
            document.getElementById('messen-fluss').value = liter; //cld0041
            document.getElementById('messen-fenster').showModal();
            lade_messung();
        }

        function uebernehme_durchfluss()
        {
            document.getElementById('durchfluss').value = messen_durchfluss;
            schliesse_fenster('messen-fenster');
            verbindung_meldung("Durchfluss " + messen_durchfluss + " l/h eingetragen. Mit Speichern gilt er.");
        }
        // Immer nachladen: die Messung kann auch auf einem anderen Geraet gestartet worden sein //cld0042
        setInterval(() =>
        {
            if(!document.hidden)
            {
                lade_messung();
            }
        }, 20000);
        // ENDE Durchfluss messen //cld0039

        // START Kommunikation testen: prueft, was gerade in den Feldern steht, auch ungespeichert //cld0037
        function zeige_test(antwort)
        {
            if(antwort.fehler)
            {
                verbindung_meldung("⚠ " + antwort.fehler);
                return;
            }

            const zeilen = [];
            for(let name in antwort.test)
            {
                let zeichen = "⚠ ";
                if(antwort.test[name].ok)
                {
                    zeichen = "✅ ";
                }
                else if(antwort.test[name].ok === null)
                {
                    zeichen = "ℹ ";
                }
                zeilen.push(zeichen + name + ": " + antwort.test[name].text);
            }
            verbindung_meldung(zeilen.join("\n"));
        }

        function teste_verbindung()
        {
            const knopf = document.getElementById('verbindung-testen');
            const daten = lies_verbindung_felder();
            daten.testen = true;
            knopf.disabled = true;
            verbindung_meldung("Wird getestet, das dauert ein paar Sekunden...");
            fetch('verbindung.php', json_anfrage(daten)).then(res => res.json()).then(zeige_test)
                .catch(e => verbindung_meldung("⚠ Test fehlgeschlagen."))
                .finally(() => knopf.disabled = false);
        }
        // ENDE Kommunikation testen //cld0037

        function speichere_verbindung()
        {
            const daten = lies_verbindung_felder(); //cld0037
            let erfolg = "✅ Gespeichert. Gilt ab der nächsten Abfrage in spätestens einer Minute."; //cld0053
            if(abfrage_ist_aus) //cld0053
            {
                erfolg = "✅ Gespeichert. Die Abfrage ist noch aus, zum Starten oben auf „An“ tippen.";
            }
            verbindung_meldung("Wird geprüft...");
            sende_an_speicher('verbindung.php', daten, erfolg, verbindung_meldung, uebernehme_verbindung); //cld0053
        }

        // START Exportieren und importieren //cld0053
        let sicherung = null; // gelesene Datei, bis sie uebernommen oder verworfen ist

        function sicherung_meldung(text)
        {
            document.getElementById('sicherung-meldung').innerText = text;
        }

        function oeffne_sicherung() //cld0058
        {
            verwerfe_sicherung("");
            document.getElementById('sicherung-fenster').showModal();
        }

        function verwerfe_sicherung(text)
        {
            document.getElementById('sicherung-weiter').hidden = true; //cld0058
            sicherung = null;
            schliesse_fenster('sicherung-frage'); //cld0057
            sicherung_meldung(text);
        }

        function brich_import_ab() //cld0057
        {
            verwerfe_sicherung("Abgebrochen, es wurde nichts übernommen.");
        }

        // Ueber fetch statt einem einfachen Link, sonst stuende eine Fehlermeldung als leere Seite da
        function exportiere_sicherung()
        {
            const knopf = document.getElementById('sicherung-export');
            knopf.disabled = true;
            verwerfe_sicherung("Wird zusammengestellt...");
            fetch('sicherung.php').then(res => res.text().then(text =>
            {
                if(!res.ok)
                {
                    sicherung_meldung(antwort_text(text));
                    return;
                }
                const link = document.createElement('a');
                link.href = URL.createObjectURL(new Blob([text], { type: 'application/json' }));
                link.download = "heliotherm-" + JSON.parse(text).erstellt.slice(0, 10) + ".json";
                link.click();
                setTimeout(() => URL.revokeObjectURL(link.href), 60000);

                let hinweis = "";
                if(!abfrage_ist_aus)
                {
                    hinweis = " Für einen Umzug zuerst die Abfrage ausschalten und dann noch einmal exportieren.";
                }
                sicherung_meldung("✅ Exportiert als " + link.download + "." + hinweis);
            })).catch(e => sicherung_meldung("⚠ Exportieren fehlgeschlagen.")).finally(() => knopf.disabled = false);
        }

        function monat_text(monat)
        {
            return monat.slice(5) + "/" + monat.slice(0, 4);
        }

        function frage_sicherung(antwort)
        {
            let text = "Exportiert am " + antwort.erstellt + ", Wärmepumpe " + (antwort.verbindung.pumpe_adresse || "nicht eingetragen") + ".";
            const monate = antwort.monate;
            document.getElementById('sicherung-alles').hidden = (monate.length === 0);
            if(monate.length === 0)
            {
                text += " Ohne COP- und Verlaufswerte.";
            }
            else
            {
                text += " COP- und Verlaufswerte " + monat_text(monate[0]);
                if(monate.length > 1)
                {
                    text += " bis " + monat_text(monate[monate.length - 1]);
                }
                text += ".";
            }
            document.getElementById('sicherung-inhalt').innerText = text;
            document.getElementById('sicherung-frage').showModal(); //cld0057
        }

        function lies_sicherung()
        {
            const feld = document.getElementById('sicherung-datei');
            const datei = feld.files[0];
            verwerfe_sicherung("");
            if(!datei)
            {
                return;
            }
            sicherung_meldung("Wird geprüft...");
            datei.text().then(text =>
            {
                feld.value = ""; // sonst meldet der Browser dieselbe Datei beim naechsten Mal nicht mehr
                let inhalt = null;
                try
                {
                    inhalt = JSON.parse(text);
                }
                catch(e)
                {
                    sicherung_meldung("⚠ Diese Datei ist nicht lesbar.");
                    return;
                }
                sicherung = inhalt;
                sende_an_speicher('sicherung.php', { sicherung: inhalt }, "", sicherung_meldung, frage_sicherung);
            }).catch(e => sicherung_meldung("⚠ Diese Datei ist nicht lesbar."));
        }

        function uebernehme_sicherung(antwort)
        {
            verwerfe_sicherung("");
            document.getElementById('sicherung-weiter').hidden = false; //cld0058
            uebernehme_verbindung(antwort);
            lade_standard();
            lade_zeiten();
            lade_kurven();
            lade_cop(); // fuellt auch die Startseite
        }

        function importiere_sicherung(umfang)
        {
            if(sicherung === null)
            {
                return;
            }
            schliesse_fenster('sicherung-frage'); //cld0057
            sicherung_meldung("Wird importiert...");
            sende_an_speicher('sicherung.php', { sicherung: sicherung, umfang: umfang },
                "✅ Importiert. Jetzt in den Einstellungen „Kommunikation testen“ und die Abfrage einschalten.", sicherung_meldung, uebernehme_sicherung);
        }
        // ENDE Exportieren und importieren //cld0053
        // ENDE Anleitung, Adressen und Ports //cld0036

        // START Diagramm Heizkurve //cld0004
        // Die drei Aussentemperaturen sind laut Heliotherm-Anleitung (web control 321) fest vorgegeben
        // werk = Einstellung ab Werk laut Anleitung von Heliotherm, nur zum Vergleichen //cld0031
        const kurve_punkte =
        [
            { aussen: 18,  name: 'HKR RLT Soll_oHG (Heizkurve)', kurz: 'warm', min: 15, max: 40, werk: 22 }, //cld0031
            { aussen: 0,   name: 'HKR RLT Soll_0 (Heizkurve)',   kurz: 'null', min: 20, max: 40, werk: 27 }, //cld0031
            { aussen: -15, name: 'HKR RLT Soll_uHG (Heizkurve)', kurz: 'kalt', min: 25, max: 40, werk: 30 } //cld0031
        ];
        const kurve_masse = { breite: 360, hoehe: 230, links: 30, rechts: 10, oben: 34, unten: 40 };
        const pumpen_werte = {};
        let entwurf = null;           // drei Sollwerte, wie sie gerade im Regler stehen
        let entwurf_geaendert = false;
        let standard = null;
        let ablese_temperatur = null; // vom Finger gewaehlte Aussentemperatur

        // Zwischen den drei Punkten verlaeuft die Kurve gerade, ausserhalb ist nichts dokumentiert
        function kurve_sollwert(werte, aussen)
        {
            for(let i = 0; i < 2; i++)
            {
                const warm = kurve_punkte[i].aussen;
                const kalt = kurve_punkte[i + 1].aussen;
                if(aussen <= warm && aussen >= kalt)
                {
                    const anteil = (warm - aussen) / (warm - kalt);
                    return werte[i] + anteil * (werte[i + 1] - werte[i]);
                }
            }
            return null;
        }

        function runde(zahl)
        {
            return Math.round(zahl * 10) / 10;
        }

        function zahl_text(zahl)
        {
            return zahl.toFixed(1).replace('.', komma).replace('-', '−'); //cld0063
        }

        // Zahlen der Pumpe einheitlich mit Komma, gemessene Temperaturen immer mit einer Stelle //cld0014
        function wert_text(name, wert)
        {
            const zahl = parseFloat(wert);
            if(isNaN(zahl))
            {
                return String(wert);
            }
            if(name.startsWith("Temp.") || name === "HKR Soll_Raum")
            {
                return zahl_text(zahl);
            }
            return String(wert).replace('.', komma).replace('-', '−'); //cld0063
        }

        function svg_teil(art, eigenschaften, text, ziel = 'kurve-zeichnung') //cld0011
        {
            const teil = document.createElementNS('http://www.w3.org/2000/svg', art);
            for(let name in eigenschaften)
            {
                teil.setAttribute(name, eigenschaften[name]);
            }
            if(text !== undefined)
            {
                teil.textContent = text;
            }
            document.getElementById(ziel).appendChild(teil); //cld0008 //cld0011
            return teil; //cld0026
        }

        // START Abgelesenen Wert gross neben den Finger schreiben, gemeinsam fuer alle Diagramme //cld0026
        function zeichne_ablesewert(ziel, masse, x, y, gross, klein)
        {
            const kasten = svg_teil('rect', { class: 'ablese-kasten', rx: 8 }, undefined, ziel); //cld0060
            const text_gross = svg_teil('text', { class: 'ablese-gross' }, gross, ziel);
            const text_klein = svg_teil('text', { class: 'ablese-klein' }, klein, ziel);
            const breite = Math.max(text_gross.getBBox().width, text_klein.getBBox().width) + 20; //cld0060
            const hoehe = 44; //cld0060

            // Rechts vom Finger, am rechten Rand links davon
            let links = x + 14;
            if(links + breite > masse.breite - 2)
            {
                links = x - 14 - breite;
            }
            links = Math.max(2, Math.min(masse.breite - 2 - breite, links));

            // In der anderen Haelfte als der Punkt, damit die Linie dort sichtbar bleibt
            const boden = masse.hoehe - masse.unten;
            let oben = masse.oben;
            if(y < (masse.oben + boden) / 2)
            {
                oben = boden - hoehe - 4;
            }

            const setze = (teil, werte) => Object.keys(werte).forEach(name => teil.setAttribute(name, werte[name]));
            setze(kasten, { x: links, y: oben, width: breite, height: hoehe });
            setze(text_gross, { x: links + 10, y: oben + 21 }); //cld0060
            setze(text_klein, { x: links + 10, y: oben + 36 }); //cld0060
        }
        // ENDE Abgelesenen Wert gross neben den Finger schreiben //cld0026

        // START Rueckmeldung gross zeigen, gemeinsam fuer alle Seiten //cld0026
        let rueckmeldung_von = "";     // Feld, von dem die offene Meldung kommt
        let rueckmeldung_uhr = null;

        function schliesse_rueckmeldung()
        {
            clearTimeout(rueckmeldung_uhr);
            rueckmeldung_von = "";
            document.getElementById('rueckmeldung').hidden = true;
        }

        function zeige_rueckmeldung(feld, text)
        {
            document.getElementById(feld).innerText = text;
            if(text === "")
            {
                // Eine Meldung von einer anderen Stelle bleibt stehen
                if(rueckmeldung_von === feld)
                {
                    schliesse_rueckmeldung();
                }
                return;
            }

            let art = 'hinweis';
            let zeichen = "ℹ";
            let sekunden = 6;
            if(text.startsWith("✅"))
            {
                art = 'ok';
                zeichen = "✓";
            }
            else if(text.startsWith("⚠") || text.startsWith("Abgelehnt"))
            {
                art = 'fehler';
                zeichen = "⚠";
                sekunden = 0; // bleibt stehen, bis man sie antippt
            }
            else if(text.startsWith("Wird gesendet") || text.startsWith("Gesendet, warte"))
            {
                art = 'wartet';
                zeichen = "";
                sekunden = 0; // wird von der Antwort der Pumpe abgeloest
            }

            clearTimeout(rueckmeldung_uhr);
            if(sekunden > 0)
            {
                rueckmeldung_uhr = setTimeout(schliesse_rueckmeldung, sekunden * 1000);
            }
            rueckmeldung_von = feld;
            document.getElementById('rueckmeldung-zeichen').innerText = zeichen;
            document.getElementById('rueckmeldung-text').innerText = text.replace(/^(✅|⚠)\s*/, "");
            const fenster = document.getElementById('rueckmeldung');
            fenster.className = 'rueckmeldung rueckmeldung-' + art;
            fenster.hidden = false;
        }
        // ENDE Rueckmeldung gross zeigen //cld0026

        function kurve_x(aussen)
        {
            const m = kurve_masse;
            return m.links + 26 + (aussen + 15) / 33 * (m.breite - m.links - m.rechts - 52); //cld0008
        }

        // START Kurve erst nach Rueckfrage bearbeiten //cld0022
        const kurve_frei_ms = 60000; // so lange ohne Aenderung, dann ist die Kurve wieder gesperrt
        let kurve_frei = false;
        let kurve_frei_seit = 0;

        // Vor jeder Aenderung mit dem Finger aufrufen. Rueckgabe: true = gesperrt, die Frage steht am Schirm
        function kurve_gesperrt()
        {
            if(kurve_frei)
            {
                kurve_frei_seit = Date.now();
                return false;
            }
            if(entwurf !== null)
            {
                document.getElementById('kurve-frage').hidden = false;
            }
            return true;
        }

        function schliesse_kurve_frage()
        {
            document.getElementById('kurve-frage').hidden = true;
        }

        function setze_kurve_frei(frei)
        {
            kurve_frei = frei;
            kurve_frei_seit = Date.now();
            document.getElementById('kurve-rahmen').classList.toggle('kurve-frei', frei);
            schliesse_kurve_frage();
            zeichne_heizkurve();
        }

        function gib_kurve_frei()
        {
            ablese_temperatur = null; // sonst steht statt der Anleitung noch der abgelesene Wert da
            setze_kurve_frei(true);
        }

        // Nicht gesendete Aenderungen gehen dabei nicht verloren, dann bleibt die Kurve offen
        function sperre_kurve()
        {
            if(kurve_frei && !entwurf_geaendert && gezogener_punkt === null)
            {
                setze_kurve_frei(false);
            }
        }
        // ENDE Kurve erst nach Rueckfrage bearbeiten //cld0022

        // START Punkte im Diagramm ziehen //cld0008
        let gezogener_punkt = null;
        let zieh_abstand = 0;  // damit der Punkt beim Antippen nicht zum Finger springt
        let feste_skala = null;

        // Waehrend des Ziehens bleibt die Skala stehen, sonst laeuft der Punkt dem Finger davon
        function kurve_skala()
        {
            if(gezogener_punkt === null || feste_skala === null)
            {
                const alle_werte = entwurf.concat(standard || [], kurve_punkte.map(punkt => punkt.werk)); //cld0031
                feste_skala =
                {
                    min: Math.floor((Math.min(...alle_werte) - 1) / 5) * 5,
                    max: Math.ceil((Math.max(...alle_werte) + 3) / 5) * 5
                };
            }
            return feste_skala;
        }

        function soll_unter_finger(ereignis)
        {
            const m = kurve_masse;
            const rahmen = document.getElementById('heizkurve-bild').getBoundingClientRect();
            const y = (ereignis.clientY - rahmen.top) / rahmen.height * m.hoehe;
            const boden = m.hoehe - m.unten;
            return feste_skala.min + (boden - y) / (boden - m.oben) * (feste_skala.max - feste_skala.min);
        }

        // Solange die Kurve gesperrt ist, darf man auch ueber den Punkten wischen //cld0022
        function halte_seite_fest(ereignis)
        {
            if(kurve_frei)
            {
                ereignis.preventDefault();
            }
        }

        function ziehen_start(ereignis, nummer)
        {
            if(entwurf === null || gezogener_punkt !== null || !kurve_frei) //cld0022
            {
                return;
            }

            ereignis.target.setPointerCapture(ereignis.pointerId);
            zieh_abstand = entwurf[nummer] - soll_unter_finger(ereignis);
            gezogener_punkt = nummer;
            zeichne_heizkurve();
        }

        function ziehen_bewegt(ereignis, nummer)
        {
            if(gezogener_punkt !== nummer)
            {
                return;
            }

            // An den Grenzen und am Nachbarpunkt bleibt der Punkt einfach stehen
            let unten = Math.max(kurve_punkte[nummer].min, feste_skala.min);
            let oben  = Math.min(kurve_punkte[nummer].max, feste_skala.max);
            if(nummer > 0)
            {
                unten = Math.max(unten, entwurf[nummer - 1]);
            }
            if(nummer < 2)
            {
                oben = Math.min(oben, entwurf[nummer + 1]);
            }

            const werte = entwurf.slice();
            werte[nummer] = runde(Math.max(unten, Math.min(oben, soll_unter_finger(ereignis) + zieh_abstand)));
            setze_entwurf(werte);
        }

        function ziehen_ende()
        {
            gezogener_punkt = null;
            zeichne_heizkurve();
        }
        // ENDE Punkte im Diagramm ziehen //cld0008

        // START Zeichnung an den Platz anpassen: im Querformat ist sie breiter, am Handy hochkant wie bisher //cld0012
        const querformat = window.matchMedia('(orientation: landscape) and (max-height: 560px)');

        function passe_breite_an(name, masse)
        {
            const bild = document.getElementById(name);
            masse.breite = 360;
            if(querformat.matches && bild.clientHeight > 0)
            {
                masse.breite = Math.round(Math.max(300, bild.clientWidth / bild.clientHeight * masse.hoehe));
            }
            bild.setAttribute('viewBox', '0 0 ' + masse.breite + ' ' + masse.hoehe);
        }

        function zeichne_diagramme_neu()
        {
            zeichne_heizkurve();
            if(cop_daten !== null)
            {
                zeichne_cop();
            }
            if(verlauf_daten !== null) //cld0024
            {
                zeichne_verlauf(); //cld0024
            }
        }
        // ENDE Zeichnung an den Platz anpassen //cld0012

        function zeichne_heizkurve()
        {
            if(entwurf === null)
            {
                return;
            }
            passe_breite_an('heizkurve-bild', kurve_masse); //cld0012

            const m = kurve_masse;
            const boden = m.hoehe - m.unten;
            const skala = kurve_skala(); //cld0008
            const y_min = skala.min;
            const y_max = skala.max;
            const y_pos = soll => boden - (soll - y_min) / (y_max - y_min) * (boden - m.oben);
            const linie = werte => werte.map((soll, i) => kurve_x(kurve_punkte[i].aussen) + ',' + y_pos(soll)).join(' ');

            document.getElementById('kurve-zeichnung').textContent = ""; //cld0008
            svg_teil('text', { class: 'kurve-text', x: 4, y: 14 }, "Rücklauf Soll °C");

            for(let soll = y_min; soll <= y_max; soll += 5)
            {
                svg_teil('line', { class: 'kurve-gitter', x1: m.links, x2: m.breite - m.rechts, y1: y_pos(soll), y2: y_pos(soll) });
                svg_teil('text', { class: 'kurve-text', x: m.links - 6, y: y_pos(soll) + 4, 'text-anchor': 'end' }, soll);
            }
            for(const aussen of [-15, 0, 10, 18])
            {
                svg_teil('text', { class: 'kurve-text', x: kurve_x(aussen), y: boden + 17, 'text-anchor': 'middle' }, String(aussen).replace('-', '−'));
            }
            svg_teil('text', { class: 'kurve-text', x: m.breite / 2, y: m.hoehe - 6, 'text-anchor': 'middle' }, "Außentemperatur °C");

            svg_teil('polygon', { class: 'kurve-flaeche', points: kurve_x(18) + ',' + boden + ' ' + linie(entwurf) + ' ' + kurve_x(-15) + ',' + boden });
            svg_teil('polyline', { class: 'kurve-werk', points: linie(kurve_punkte.map(punkt => punkt.werk)) }); //cld0031
            if(standard !== null)
            {
                svg_teil('polyline', { class: 'kurve-standard', points: linie(standard) });
            }
            if(ablese_temperatur !== null)
            {
                svg_teil('line', { class: 'kurve-zeiger', x1: kurve_x(ablese_temperatur), x2: kurve_x(ablese_temperatur), y1: m.oben, y2: boden });
            }
            svg_teil('polyline', { class: 'kurve-linie', points: linie(entwurf) });
            entwurf.forEach((soll, i) =>
            {
                const x = kurve_x(kurve_punkte[i].aussen);
                // START Punkte ziehen: Griffe wandern mit und werden nie neu erzeugt, sonst reisst das Ziehen ab //cld0008
                let punkt_art = 'kurve-punkt';
                let punkt_radius = 8;
                let wert_art = 'kurve-text kurve-wert'; //cld0026
                if(gezogener_punkt === i)
                {
                    punkt_art += ' kurve-punkt-aktiv';
                    punkt_radius = 11;
                    wert_art += ' kurve-wert-aktiv'; //cld0026
                }
                svg_teil('circle', { class: punkt_art, cx: x, cy: y_pos(soll), r: punkt_radius });
                const griff = document.querySelectorAll('.kurve-griff')[i];
                griff.style.left = x / m.breite * 100 + '%';
                griff.style.top = y_pos(soll) / m.hoehe * 100 + '%';
                // ENDE Punkte ziehen //cld0008
                svg_teil('text', { class: wert_art, x: x, y: Math.max(22, y_pos(soll) - 16), 'text-anchor': 'middle' }, zahl_text(soll)); //cld0026
            });
            // START Abgelesener Wert gross //cld0026
            if(ablese_temperatur !== null && gezogener_punkt === null)
            {
                const soll = kurve_sollwert(entwurf, ablese_temperatur);
                let klein = "bei " + String(ablese_temperatur).replace('-', '−') + " °C außen";
                // Nur bei einer Abweichung, sonst wird das Feld unnoetig breit und verdeckt die Kurve
                if(standard !== null && zahl_text(kurve_sollwert(standard, ablese_temperatur)) !== zahl_text(soll))
                {
                    klein += ", Standard " + zahl_text(kurve_sollwert(standard, ablese_temperatur));
                }
                zeichne_ablesewert('kurve-zeichnung', m, kurve_x(ablese_temperatur), y_pos(soll), zahl_text(soll) + " °C", klein);
            }
            // ENDE Abgelesener Wert gross //cld0026

            zeige_ablesung();
        }

        function zeige_ablesung()
        {
            let text = "Antippen, um einen Wert abzulesen oder die Kurve zu bearbeiten."; //cld0022
            if(kurve_frei)
            {
                text = "Punkte nach oben oder unten ziehen. Daneben antippen, um einen Wert abzulesen.";
            }
            if(ablese_temperatur !== null)
            {
                text = "Bei " + String(ablese_temperatur).replace('-', '−') + " °C außen: " + zahl_text(kurve_sollwert(entwurf, ablese_temperatur)) + " °C";
                if(standard !== null)
                {
                    text += " (Standard " + zahl_text(kurve_sollwert(standard, ablese_temperatur)) + " °C)";
                }
                text += ", Werk " + zahl_text(kurve_sollwert(kurve_punkte.map(punkt => punkt.werk), ablese_temperatur)) + " °C"; //cld0031
            }
            document.getElementById('kurve-info').innerText = text;

            // Die Pumpe rechnet zur Kurve noch den Raum-Soll dazu, deshalb liegt ihr Sollwert hoeher
            const soll_jetzt = parseFloat(pumpen_werte['HKR_Sollwert']);
            if(!isNaN(soll_jetzt))
            {
                document.getElementById('kurve-jetzt').innerText = "Rücklauf Soll der Pumpe jetzt: " + zahl_text(soll_jetzt) + " °C (Kurve plus Anhebung durch den Raum-Soll)";
            }
        }

        function kurve_beruehrt(ereignis)
        {
            if(entwurf === null)
            {
                return;
            }

            const rahmen = document.getElementById('heizkurve-bild').getBoundingClientRect();
            const x = (ereignis.clientX - rahmen.left) / rahmen.width * kurve_masse.breite;
            const anteil = (x - kurve_x(-15)) / (kurve_x(18) - kurve_x(-15)); //cld0008
            ablese_temperatur = Math.round(Math.max(-15, Math.min(18, anteil * 33 - 15))); //cld0008
            zeichne_heizkurve();
            kurve_gesperrt(); //cld0022
        }
        // ENDE Diagramm Heizkurve //cld0004

        // START Heizkurve einstellen //cld0006
        // Gleiche Reihenfolge wie im Diagramm, Kaelte zuerst //cld0008
        function kurven_text(werte)
        {
            return "−15°: " + zahl_text(werte[2]) + " · 0°: " + zahl_text(werte[1]) + " · +18°: " + zahl_text(werte[0]);
        }

        // Ein Grad Raum-Soll verschiebt die Kurve um diesen Faktor, die Pumpe nennt ihn selbst
        function raum_faktor()
        {
            const faktor = parseFloat(pumpen_werte['HKR Soll_RaumVerst']);
            if(isNaN(faktor) || faktor <= 0)
            {
                return 1.5;
            }
            return faktor;
        }

        function werte_der_pumpe()
        {
            const werte = kurve_punkte.map(punkt => parseFloat(pumpen_werte[punkt.name]));
            if(werte.some(isNaN))
            {
                return null;
            }
            return werte;
        }

        function gleiche_kurve(a, b)
        {
            return a.every((soll, i) => Math.abs(soll - b[i]) < 0.05);
        }

        // Versatz in Grad Raum gegenueber dem Standard, null wenn die Form der Kurve anders ist
        function lese_versatz(werte)
        {
            if(standard === null)
            {
                return null;
            }

            const versatz = Math.round((werte[1] - standard[1]) / raum_faktor() * 2) / 2;
            if(gleiche_kurve(werte, verschobene_kurve(standard, versatz)))
            {
                return versatz;
            }
            return null;
        }

        function verschobene_kurve(werte, versatz)
        {
            return werte.map(soll => runde(soll + versatz * raum_faktor()));
        }

        // Grund, warum eine Kurve nicht erlaubt ist, sonst leer
        function pruefe_kurve(werte)
        {
            for(let i = 0; i < 3; i++)
            {
                const punkt = kurve_punkte[i];
                if(werte[i] < punkt.min || werte[i] > punkt.max)
                {
                    return "Grenze erreicht: Bei " + String(punkt.aussen).replace('-', '−') + " °C sind " + punkt.min + " bis " + punkt.max + " °C erlaubt.";
                }
            }
            if(werte[0] > werte[1] || werte[1] > werte[2])
            {
                return "Die Kurve muss zur Kälte hin steigen.";
            }
            return "";
        }

        function kurve_meldung(text)
        {
            zeige_rueckmeldung('kurve-meldung', text); //cld0026
        }

        function setze_entwurf(werte)
        {
            const problem = pruefe_kurve(werte);
            kurve_meldung(problem);
            if(problem !== "")
            {
                return;
            }

            const pumpe = werte_der_pumpe();
            entwurf = werte;
            entwurf_geaendert = (pumpe !== null && !gleiche_kurve(werte, pumpe));
            zeige_regler();
        }

        function aendere_versatz(richtung)
        {
            if(entwurf === null || kurve_gesperrt()) //cld0022
            {
                return;
            }

            // Bei eigener Form wird die Kurve so verschoben, wie sie gerade ist
            const versatz = lese_versatz(entwurf);
            if(versatz === null)
            {
                setze_entwurf(verschobene_kurve(entwurf, richtung * 0.5));
            }
            else
            {
                setze_entwurf(verschobene_kurve(standard, versatz + richtung * 0.5));
            }
        }

        function aendere_punkt(nummer, richtung)
        {
            if(entwurf === null || kurve_gesperrt()) //cld0022
            {
                return;
            }

            const werte = entwurf.slice();
            werte[nummer] = runde(werte[nummer] + richtung * 0.1);
            setze_entwurf(werte);
        }

        function verwerfe_kurve()
        {
            setze_entwurf(werte_der_pumpe());
            sperre_kurve(); //cld0022
        }

        function lade_standard_in_entwurf()
        {
            setze_entwurf(standard.slice());
            if(entwurf_geaendert)
            {
                kurve_meldung("Standard geladen. Mit Senden geht er an die Pumpe.");
            }
        }

        // START Zahl gross, Grad klein daneben, auf allen Seiten gleich //cld0034
        function zeige_grad(ziel, zahl)
        {
            const grad = document.createElement('i');
            grad.className = 'einheit';
            grad.innerText = " °C";
            document.getElementById(ziel).replaceChildren(zahl, grad);
        }
        // ENDE Zahl gross, Grad klein daneben //cld0034

        function zeige_regler()
        {
            zeichne_heizkurve();
            if(entwurf === null)
            {
                return;
            }

            entwurf.forEach((soll, i) =>
            {
                zeige_grad('punkt-' + kurve_punkte[i].kurz, zahl_text(soll)); //cld0034
            });

            const versatz = lese_versatz(entwurf);
            if(versatz === null)
            {
                const hinweis = document.createElement('span'); //cld0034
                hinweis.className = 'regler-text'; //cld0034
                hinweis.innerText = "eigene Form"; //cld0034
                document.getElementById('versatz-wert').replaceChildren(hinweis); //cld0034
            }
            else
            {
                let versatz_text = zahl_text(versatz);
                if(versatz > 0)
                {
                    versatz_text = "+" + versatz_text;
                }
                zeige_grad('versatz-wert', versatz_text); //cld0034
            }

            const ist_standard = (standard !== null && gleiche_kurve(entwurf, standard));
            document.getElementById('kurve-senden').disabled = (!entwurf_geaendert || warten.kurve !== null);
            document.getElementById('kurve-verwerfen').disabled = !entwurf_geaendert;
            document.getElementById('kurve-standard').disabled = (standard === null || ist_standard);
            // Nur was die Pumpe wirklich hat, darf Standard werden
            document.getElementById('kurve-speichern').disabled = (standard === null || entwurf_geaendert || ist_standard);
        }

        function kurve_von_pumpe()
        {
            const pumpe = werte_der_pumpe();
            if(pumpe === null)
            {
                return;
            }

            if(warten.kurve !== null && gleiche_kurve(pumpe, warten.kurve))
            {
                warten.kurve = null;
                entwurf_geaendert = false;
                kurve_meldung("✅ Die Pumpe hat die neue Kurve übernommen.");
                sperre_kurve(); //cld0022
            }
            if(!entwurf_geaendert)
            {
                entwurf = pumpe;
            }
            // Die Kurve kann auch woanders geaendert worden sein
            entwurf_geaendert = !gleiche_kurve(entwurf, pumpe);
            zeige_regler();
            if(Date.now() - kurve_frei_seit > kurve_frei_ms)
            {
                sperre_kurve(); //cld0022
            }
        }

        // START Senden und auf die Pumpe warten, gemeinsam fuer Heizkurve, Absenkung und Zeiten //cld0010
        const warten = { kurve: null, absenkung: null, zeiten: null, start: null }; // gesendeter Stand, bis die Pumpe ihn bestaetigt

        // commands.php antwortet mit Text, zeiten.php mit JSON
        function antwort_text(text)
        {
            if(!text.startsWith("{"))
            {
                return text;
            }

            const antwort = JSON.parse(text);
            if(antwort.fehler)
            {
                return "⚠ " + antwort.fehler;
            }
            return antwort.text;
        }

        function sende_an_pumpe(bereich, gesendet, adresse, optionen, melde, danach)
        {
            melde("Wird gesendet...");
            fetch(adresse, optionen).then(res => res.text().then(text =>
            {
                // Abgelehnt oder Vorschau: es kommt keine Bestaetigung der Pumpe
                if(!res.ok || text.includes("nichts gesendet"))
                {
                    melde(antwort_text(text));
                    danach();
                    return;
                }

                warten[bereich] = gesendet;
                melde("Gesendet, warte auf die Bestätigung der Pumpe...");
                danach();
                setTimeout(() =>
                {
                    if(warten[bereich] === gesendet)
                    {
                        warten[bereich] = null;
                        melde("⚠ Die Pumpe hat die Änderung nicht bestätigt. Bitte Werte prüfen.");
                        danach();
                    }
                }, 90000);
            })).catch(e =>
            {
                melde("⚠ Senden fehlgeschlagen.");
                danach();
            });
        }
        // ENDE Senden und auf die Pumpe warten //cld0010

        // START Startseite: Werte mit Pfeilen aendern, senden und Bestaetigung zeigen //cld0021 //cld0032
        // name = Wert bei der Pumpe. Grenzen wie in commands.php. WW kennt nur ganze Grade
        const start_felder =
        {
            hkrsoll: { name: 'HKR Soll_Raum',    titel: "Raum Soll",      schritt: 0.5, min: 10, max: 25 },
            wwmin:   { name: 'WW Minimaltemp.',  titel: "Warmwasser Min", schritt: 1,   min: 5,  max: 45 },
            wwmax:   { name: 'WW Normaltemp.',   titel: "Warmwasser Max", schritt: 1,   min: 10, max: 75 },
            modus:   { name: 'Betriebsart',      titel: "Betriebsmodus",  schritt: 1,   min: 0,  max: 7 }
        };
        const start_warte_ms = 3000; // erst nach dem letzten Tippen senden, damit die Pumpe nur einmal schreiben muss
        let start_entwurf = {};      // getippte Werte, die noch nicht gesendet sind
        let start_unterwegs = {};    // Anfrage laeuft gerade
        let start_uhr = null;

        function start_meldung(text)
        {
            zeige_rueckmeldung('start-meldung', text); //cld0026
        }

        function start_pumpe(feld)
        {
            return parseFloat(pumpen_werte[start_felder[feld].name]);
        }

        // Schon gesendet, aber von der Pumpe noch nicht bestaetigt
        function start_gesendet(feld)
        {
            if(start_unterwegs[feld] !== undefined)
            {
                return start_unterwegs[feld];
            }
            if(warten.start !== null && warten.start[feld] !== undefined)
            {
                return warten.start[feld];
            }
            return null;
        }

        function start_ziel(feld)
        {
            if(start_entwurf[feld] !== undefined)
            {
                return start_entwurf[feld];
            }
            if(start_gesendet(feld) !== null)
            {
                return start_gesendet(feld);
            }
            return start_pumpe(feld);
        }

        function start_text(feld, wert)
        {
            if(feld === 'modus')
            {
                return modusNamen[wert] || String(wert);
            }
            if(feld === 'hkrsoll')
            {
                return zahl_text(wert);
            }
            return wert.toLocaleString(gebiet);
        }

        function start_liste(werte)
        {
            return Object.keys(werte).map(feld =>
            {
                let einheit = " °C";
                if(feld === 'modus')
                {
                    einheit = "";
                }
                return start_felder[feld].titel + " " + start_text(feld, werte[feld]) + einheit;
            }).join(", ");
        }

        function zeige_start()
        {
            for(let feld in start_felder)
            {
                const anzeige = document.getElementById('start-wert-' + feld);
                const ziel = start_ziel(feld);
                if(!isNaN(ziel))
                {
                    anzeige.innerText = start_text(feld, ziel);
                }
                anzeige.classList.toggle('wert-geaendert', start_entwurf[feld] !== undefined || start_gesendet(feld) !== null);
            }
        }

        function aendere_start(feld, richtung)
        {
            if(messung_laeuft()) //cld0042
            {
                frage_messung_abbrechen(() => aendere_start(feld, richtung)); //cld0042
                return;
            }
            // Steht der Raum Soll noch erhoeht von der Messung da, vom richtigen Wert aus weiterzaehlen //cld0042
            if(feld === 'hkrsoll' && start_entwurf.hkrsoll === undefined && start_gesendet(feld) === null && ist_raum_erhoeht())
            {
                start_entwurf.hkrsoll = messung_stand.raum_alt;
            }

            const alt = start_ziel(feld);
            if(isNaN(alt))
            {
                return;
            }

            // Auf den Schritt einrasten, auch wenn in der Pumpe z. B. 22,3 steht
            const art = start_felder[feld];
            let neu = Math.floor(alt / art.schritt + 1) * art.schritt;
            if(richtung < 0)
            {
                neu = Math.ceil(alt / art.schritt - 1) * art.schritt;
            }
            if(feld === 'modus')
            {
                neu = (alt + richtung + 8) % 8; // nach dem letzten Modus kommt wieder der erste
            }
            setze_start(feld, Math.max(art.min, Math.min(art.max, neu))); //cld0054
        }

        // Gemeinsam fuer die Tasten und die Auswahl im Fenster //cld0054
        function setze_start(feld, neu)
        {
            // Zurueck auf dem Wert der Pumpe: nichts zu senden. Ist schon etwas unterwegs, muss der neue Wert trotzdem hin
            start_entwurf[feld] = neu;
            if(start_gesendet(feld) === null && neu === start_pumpe(feld))
            {
                delete start_entwurf[feld];
            }

            clearTimeout(start_uhr);
            if(Object.keys(start_entwurf).length > 0)
            {
                start_meldung(start_liste(start_entwurf) + " wird gleich gesendet.");
                start_uhr = setTimeout(sende_start, start_warte_ms);
            }
            else
            {
                start_meldung(start_liste({ [feld]: neu }) + " bleibt, es wird nichts gesendet.");
            }
            zeige_start();
        }

        // START Betriebsmodus im Fenster auswaehlen //cld0054
        function oeffne_modus()
        {
            const auswahl = document.getElementById('modus-auswahl');
            auswahl.replaceChildren();
            for(let nummer in modusNamen)
            {
                const knopf = document.createElement('button');
                const gewaehlt = (parseInt(nummer) === start_ziel('modus'));
                knopf.type = 'button';
                knopf.innerText = modusNamen[nummer];
                knopf.classList.toggle('aktiv', gewaehlt);
                knopf.setAttribute('aria-pressed', gewaehlt);
                knopf.onclick = () => waehle_modus(parseInt(nummer));
                auswahl.appendChild(knopf);
            }
            document.getElementById('modus-fenster').showModal();
        }

        function waehle_modus(nummer)
        {
            schliesse_fenster('modus-fenster');
            // Ohne Werte der Pumpe gibt es nichts zu aendern, und der gewaehlte Modus muss nicht noch einmal hin
            if(isNaN(start_ziel('modus')) || nummer === start_ziel('modus'))
            {
                return;
            }
            if(messung_laeuft())
            {
                frage_messung_abbrechen(() => setze_start('modus', nummer));
                return;
            }
            setze_start('modus', nummer);
        }
        // ENDE Betriebsmodus im Fenster auswaehlen //cld0054

        // START Wert mit Zifferntasten eingeben //cld0059
        let eingabe_feld = null; // Name aus start_felder
        let eingabe_text = "";   // leer = noch nichts getippt

        function oeffne_eingabe(feld)
        {
            if(isNaN(start_ziel(feld)))
            {
                start_meldung("Es sind noch keine Werte der Wärmepumpe da.");
                return;
            }
            eingabe_feld = feld;
            eingabe_text = "";
            document.getElementById('eingabe-titel').innerText = start_felder[feld].titel;
            zeige_eingabe();
            document.getElementById('eingabe-fenster').showModal();
        }

        function zeige_eingabe()
        {
            const art = start_felder[eingabe_feld];
            const anzeige = document.getElementById('eingabe-zahl');
            let text = eingabe_text;
            if(text === "")
            {
                text = start_text(eingabe_feld, start_ziel(eingabe_feld));
            }
            anzeige.innerText = text + " °C";
            anzeige.classList.toggle('eingabe-alt', eingabe_text === "");

            const hinweis = document.getElementById('eingabe-hinweis');
            hinweis.innerText = "Erlaubt: " + art.min + " bis " + art.max + " °C";
            hinweis.classList.remove('eingabe-falsch');
        }

        function tippe_eingabe(taste)
        {
            let neu = eingabe_text + taste;
            if(taste === 'weg')
            {
                neu = eingabe_text.slice(0, -1);
            }
            // Zwei Stellen vor dem Komma und eine danach, mehr kennt die Pumpe nicht
            if(/^(\d{1,2}([,.]\d?)?)?$/.test(neu))
            {
                eingabe_text = neu;
            }
            zeige_eingabe();
        }

        function uebernehme_eingabe()
        {
            const feld = eingabe_feld;
            const art = start_felder[feld];
            let wert = start_ziel(feld);
            if(eingabe_text !== "")
            {
                wert = parseFloat(eingabe_text.replace(',', '.'));
                if(wert < art.min || wert > art.max)
                {
                    document.getElementById('eingabe-hinweis').classList.add('eingabe-falsch');
                    return;
                }
            }

            schliesse_fenster('eingabe-fenster');
            if(wert === start_ziel(feld))
            {
                return;
            }
            if(messung_laeuft())
            {
                frage_messung_abbrechen(() => setze_start(feld, wert));
                return;
            }
            setze_start(feld, wert);
        }

        // Am PC geht auch die Tastatur
        function taste_eingabe(ereignis)
        {
            let taste = ereignis.key;
            if(taste === '.' || taste === ',')
            {
                taste = komma;
            }
            if(taste === 'Backspace')
            {
                taste = 'weg';
            }
            if(/^([0-9,.]|weg)$/.test(taste))
            {
                ereignis.preventDefault();
                tippe_eingabe(taste);
            }
        }
        // ENDE Wert mit Zifferntasten eingeben //cld0059

        function sende_start()
        {
            // Nur die neuen Werte senden, aber auf alle noch offenen warten
            const adresse = 'commands.php?' + new URLSearchParams(start_entwurf);
            const gesendet = Object.assign({}, warten.start, start_entwurf);
            start_unterwegs = start_entwurf;
            start_entwurf = {};
            sende_an_pumpe('start', gesendet, adresse, {}, start_meldung, () =>
            {
                // Bei einem Fehler steht danach wieder der Wert der Pumpe da
                start_unterwegs = {};
                zeige_start();
            });
        }

        function pruefe_start()
        {
            const offen = warten.start;
            if(offen !== null && Object.keys(offen).every(feld => Math.abs(start_pumpe(feld) - offen[feld]) < 0.05))
            {
                warten.start = null;
                // Wird gerade schon weiter getippt, bleibt die neuere Meldung stehen
                if(Object.keys(start_entwurf).length === 0)
                {
                    start_meldung("✅ Übernommen: " + start_liste(offen));
                }
            }
            zeige_start();
        }
        // ENDE Startseite: Werte mit Pfeilen aendern, senden und Bestaetigung zeigen //cld0021 //cld0032

        function sende_kurve()
        {
            if(messung_laeuft()) //cld0042
            {
                frage_messung_abbrechen(sende_kurve); //cld0042
                return;
            }
            const pumpe = werte_der_pumpe();
            const gesendet = entwurf.slice();
            const felder = new URLSearchParams();
            gesendet.forEach((soll, i) =>
            {
                if(Math.abs(soll - pumpe[i]) >= 0.05)
                {
                    felder.set('kurve_' + kurve_punkte[i].kurz, soll.toFixed(1));
                }
            });

            document.getElementById('kurve-senden').disabled = true;
            sende_an_pumpe('kurve', gesendet, 'commands.php?' + felder.toString(), {}, kurve_meldung, zeige_regler); //cld0010
        }

        function uebernehme_standard(daten)
        {
            standard = kurve_punkte.map(punkt => parseFloat(daten[punkt.kurz]));
            let text = "Standard  " + kurven_text(standard);
            if(daten.gespeichert)
            {
                text += ", gespeichert am " + daten.gespeichert;
            }
            document.getElementById('standard-info').innerText = text;
            zeige_einstellungen(daten.einstellungen); //cld0007
            zeige_regler();
        }

        function lade_standard()
        {
            fetch('heizkurve.php').then(res => res.json()).then(uebernehme_standard).catch(e => kurve_meldung("⚠ Standard nicht lesbar."));
        }

        // Zweimal tippen statt Rueckfrage, damit nichts aus Versehen verloren geht. Rueckgabe: true beim zweiten Mal //cld0010
        function zweimal_getippt(knopf, frage)
        {
            if(knopf.classList.contains('sicher'))
            {
                return true;
            }

            const text = knopf.innerText;
            knopf.classList.add('sicher');
            knopf.innerText = frage;
            setTimeout(() =>
            {
                knopf.classList.remove('sicher');
                knopf.innerText = text;
            }, 5000);
            return false;
        }

        function speichere_standard()
        {
            if(!zweimal_getippt(document.getElementById('kurve-speichern'), "Nochmal tippen: überschreiben")) //cld0010
            {
                return;
            }
            sende_an_speicher('heizkurve.php', entwurf_als_daten(), "✅ Neuer Standard gespeichert.", kurve_meldung, uebernehme_standard); //cld0007
        }
        // ENDE Heizkurve einstellen //cld0006

        // START Gespeicherte Einstellungen //cld0007
        function einstellung_meldung(text)
        {
            zeige_rueckmeldung('einstellung-meldung', text); //cld0026
        }

        function entwurf_als_daten()
        {
            const daten = {};
            entwurf.forEach((soll, i) =>
            {
                daten[kurve_punkte[i].kurz] = soll;
            });
            return daten;
        }

        function json_anfrage(daten) //cld0010
        {
            return { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(daten) };
        }

        function sende_an_speicher(adresse, daten, erfolg_text, melde, uebernehme) //cld0010
        {
            fetch(adresse, json_anfrage(daten)) //cld0010
                .then(res => res.json()).then(antwort =>
            {
                if(antwort.fehler)
                {
                    melde("⚠ " + antwort.fehler);
                    return;
                }
                uebernehme(antwort); //cld0010
                melde(erfolg_text);
            }).catch(e => melde("⚠ Speichern fehlgeschlagen."));
        }

        // Gespeichert wird, was gerade in den Reglern steht, auch wenn es noch nicht gesendet ist
        function speichere_einstellung()
        {
            const feld = document.getElementById('einstellung-name');
            const name = feld.value.trim();
            if(entwurf === null || name === "")
            {
                einstellung_meldung("Bitte zuerst einen Namen eingeben.");
                return;
            }

            const daten = entwurf_als_daten();
            daten.name = name;
            feld.value = "";
            sende_an_speicher('heizkurve.php', daten, "✅ „" + name + "“ gespeichert.", einstellung_meldung, uebernehme_standard); //cld0010
        }

        function lade_einstellung(einstellung)
        {
            setze_entwurf(kurve_punkte.map(punkt => parseFloat(einstellung[punkt.kurz])));
            if(entwurf_geaendert)
            {
                einstellung_meldung("„" + einstellung.name + "“ geladen. Mit Senden geht es an die Pumpe.");
            }
            else
            {
                einstellung_meldung("„" + einstellung.name + "“ ist in der Pumpe schon eingestellt.");
            }
        }

        function loesche_einstellung(knopf, name)
        {
            if(!zweimal_getippt(knopf, "Sicher?")) //cld0010
            {
                return;
            }
            sende_an_speicher('heizkurve.php', { loeschen: name }, "„" + name + "“ gelöscht.", einstellung_meldung, uebernehme_standard); //cld0010
        }

        function zeige_einstellungen(einstellungen)
        {
            const liste = document.getElementById('einstellungen-liste');
            liste.textContent = "";
            if(einstellungen.length === 0)
            {
                liste.textContent = "Noch keine gespeichert.";
            }

            einstellungen.forEach(einstellung =>
            {
                const zeile = document.createElement('div');
                zeile.className = 'einstellung';

                const text = document.createElement('div');
                text.className = 'einstellung-text';
                text.textContent = einstellung.name;
                const werte = document.createElement('small');
                werte.textContent = kurven_text(kurve_punkte.map(punkt => parseFloat(einstellung[punkt.kurz])));
                text.appendChild(werte);

                const laden = document.createElement('button');
                laden.type = 'button';
                laden.textContent = "Laden";
                laden.addEventListener('click', () => lade_einstellung(einstellung));

                const loeschen = document.createElement('button');
                loeschen.type = 'button';
                loeschen.textContent = "Löschen";
                loeschen.addEventListener('click', () => loesche_einstellung(loeschen, einstellung.name));

                zeile.append(text, laden, loeschen);
                liste.appendChild(zeile);
            });
        }
        // ENDE Gespeicherte Einstellungen //cld0007

        // START Absenk- und Aufheiztemperatur //cld0010
        const absenk_felder =
        {
            absenk:  { name: 'HKR Absenktemp. (K)',  min: -10, max: -1 },
            aufheiz: { name: 'HKR Aufheiztemp. (K)', min: 1,   max: 10 }
        };
        let absenk_entwurf = {}; // nur geaenderte Werte

        function absenk_meldung(text)
        {
            zeige_rueckmeldung('absenk-meldung', text); //cld0026
        }

        function absenk_wert(feld)
        {
            if(absenk_entwurf[feld] !== undefined)
            {
                return absenk_entwurf[feld];
            }
            return parseInt(pumpen_werte[absenk_felder[feld].name], 10);
        }

        function aendere_absenkung(feld, richtung)
        {
            const neu = absenk_wert(feld) + richtung;
            if(isNaN(neu))
            {
                return;
            }
            if(neu < absenk_felder[feld].min || neu > absenk_felder[feld].max)
            {
                absenk_meldung("Erlaubt ist " + absenk_felder[feld].min + " bis " + absenk_felder[feld].max + " °C.");
                return;
            }

            absenk_meldung("");
            absenk_entwurf[feld] = neu;
            zeige_absenkung();
        }

        function zeige_absenkung()
        {
            for(let feld in absenk_felder)
            {
                // Steht der Wert schon in der Pumpe, ist nichts mehr zu senden
                if(absenk_entwurf[feld] === parseInt(pumpen_werte[absenk_felder[feld].name], 10))
                {
                    delete absenk_entwurf[feld];
                }
                const wert = absenk_wert(feld);
                if(!isNaN(wert))
                {
                    let text = String(wert).replace('-', '−'); //cld0034
                    if(wert > 0)
                    {
                        text = "+" + text;
                    }
                    zeige_grad(feld + '-wert', text); //cld0034
                }
            }

            const geaendert = Object.keys(absenk_entwurf).length > 0;
            if(warten.absenkung !== null && !geaendert)
            {
                warten.absenkung = null;
                absenk_meldung("✅ Die Pumpe hat die Werte übernommen.");
            }
            document.getElementById('absenk-senden').disabled = (!geaendert || warten.absenkung !== null);

            const raum = parseFloat(pumpen_werte['HKR Soll_Raum']);
            if(!isNaN(raum) && !isNaN(absenk_wert('absenk')))
            {
                document.getElementById('absenk-info').innerText = "Raum Soll " + zahl_text(raum) + " °C, in der Absenkzeit " + zahl_text(raum + absenk_wert('absenk')) + " °C.";
            }
        }

        function sende_absenkung()
        {
            if(messung_laeuft()) //cld0042
            {
                frage_messung_abbrechen(sende_absenkung); //cld0042
                return;
            }
            document.getElementById('absenk-senden').disabled = true;
            sende_an_pumpe('absenkung', absenk_entwurf, 'commands.php?' + new URLSearchParams(absenk_entwurf), {}, absenk_meldung, zeige_absenkung);
        }
        // ENDE Absenk- und Aufheiztemperatur //cld0010

        // START Zeitprogramme //cld0010
        const tag_namen = ["Mo", "Di", "Mi", "Do", "Fr", "Sa", "So"];
        // Was die Pumpe in einem Zeitfenster macht und was ausserhalb gilt
        const programm_texte =
        {
            2: { an: "Absenken", aus: "nie absenken" },
            0: { an: "Warmwasser frei", aus: "gesperrt" },
            1: { an: "Pumpe an", aus: "aus" }
        };
        const zeiten = { programme: {}, standard: {} };
        let zeit_programm = 2;
        let zeit_tage = [];        // markierte Tage, 0 = Montag
        let zeit_entwurf = null;   // sieben Listen mit Zeitfenstern, null solange nichts geaendert ist
        let zeiten_stand = "";     // zuletzt gezeigte Daten, damit eine offene Auswahl nicht zuklappt

        function zeit_meldung(text)
        {
            zeige_rueckmeldung('zeit-meldung', text); //cld0026
        }

        // Aus den Abschnitten [Zustand, Beginn, Ende] der Pumpe nur die Zeitfenster holen
        function fenster_von(quelle)
        {
            if(!quelle || !quelle[zeit_programm])
            {
                return null;
            }
            return quelle[zeit_programm].tage.map(tag => tag.filter(teil => teil[0] > 0 && teil[1] !== teil[2]).map(teil => [teil[1], teil[2]]));
        }

        // Zustand 2 kennt die Website nicht, Aendern wuerde ihn stillschweigend loeschen
        function unbekannter_zustand()
        {
            return zeiten.programme[zeit_programm].tage.some(tag => tag.some(teil => teil[0] > 1 && teil[1] !== teil[2]));
        }

        function gleiche_zeiten(a, b)
        {
            return JSON.stringify(a.map(tag => tag.slice().sort())) === JSON.stringify(b.map(tag => tag.slice().sort()));
        }

        function gezeigte_zeiten()
        {
            if(zeit_entwurf !== null)
            {
                return zeit_entwurf;
            }
            return fenster_von(zeiten.programme);
        }

        function minuten(uhrzeit)
        {
            const teile = uhrzeit.split(':');
            return parseInt(teile[0], 10) * 60 + parseInt(teile[1], 10);
        }

        function uhrzeit(wert)
        {
            return String(Math.floor(wert / 60)).padStart(2, '0') + ':' + String(wert % 60).padStart(2, '0');
        }

        // Aufeinanderfolgende Tage mit gleichen Zeiten zusammenfassen, z. B. Mo-Fr
        function tag_gruppen(tage)
        {
            const gruppen = [];
            tage.forEach((fenster, tag) =>
            {
                const letzte = gruppen[gruppen.length - 1];
                if(letzte && gleiche_zeiten([tage[letzte[0]]], [fenster]))
                {
                    letzte.push(tag);
                }
                else
                {
                    gruppen.push([tag]);
                }
            });
            return gruppen;
        }

        function neues_teil(art, klasse, text)
        {
            const teil = document.createElement(art);
            teil.className = klasse;
            teil.textContent = text;
            return teil;
        }

        function zeige_zeit_gruppen(tage)
        {
            const liste = document.getElementById('zeit-gruppen');
            liste.textContent = "";
            tag_gruppen(tage).forEach(gruppe =>
            {
                let name = tag_namen[gruppe[0]];
                if(gruppe.length > 1)
                {
                    name += "–" + tag_namen[gruppe[gruppe.length - 1]];
                }
                const fenster = tage[gruppe[0]].slice().sort();
                let text = programm_texte[zeit_programm].aus;
                if(fenster.length > 0)
                {
                    text = programm_texte[zeit_programm].an + " " + fenster.map(teil => teil.join("–")).join(", ");
                }

                const kopf = neues_teil('div', 'zeit-kopf', "");
                kopf.append(neues_teil('b', '', name), neues_teil('span', '', text));
                const balken = neues_teil('div', 'zeit-balken', "");
                fenster.forEach(teil =>
                {
                    const stueck = document.createElement('i');
                    stueck.style.left = minuten(teil[0]) / 14.4 + '%';
                    stueck.style.width = (minuten(teil[1]) - minuten(teil[0])) / 14.4 + '%';
                    balken.appendChild(stueck);
                });

                const zeile = neues_teil('div', 'zeit-gruppe', "");
                zeile.append(kopf, balken);
                zeile.addEventListener('click', () =>
                {
                    zeit_tage = gruppe;
                    zeige_zeiten();
                });
                liste.appendChild(zeile);
            });
        }

        function uhrzeit_auswahl(von, bis, gewaehlt, beschreibung, bei_aenderung)
        {
            const auswahl = document.createElement('select');
            auswahl.setAttribute('aria-label', beschreibung);
            for(let wert = von; wert <= bis; wert += 15)
            {
                auswahl.add(new Option(uhrzeit(wert), uhrzeit(wert), false, uhrzeit(wert) === gewaehlt));
            }
            auswahl.addEventListener('change', () => bei_aenderung(auswahl.value));
            const feld = neues_teil('span', 'zeit-wahl', ""); //cld0068
            feld.append(auswahl, neues_teil('i', 'zeichen', "")); //cld0068
            return feld; //cld0068
        }

        function zeige_zeit_editor(tage, gesperrt)
        {
            const knoepfe = document.getElementById('zeit-tage');
            knoepfe.textContent = "";
            tag_namen.forEach((name, tag) =>
            {
                const knopf = neues_teil('button', '', name);
                knopf.type = 'button';
                knopf.classList.toggle('aktiv', zeit_tage.includes(tag));
                knopf.addEventListener('click', () => waehle_tag(tag));
                knoepfe.appendChild(knopf);
            });

            const fenster = tage[zeit_tage[0]];
            const liste = document.getElementById('zeit-fenster');
            liste.textContent = "";
            fenster.forEach((teil, nummer) =>
            {
                const zeile = neues_teil('div', 'zeit-fenster', "");
                const weg = neues_teil('button', '', "✕");
                weg.type = 'button';
                weg.disabled = gesperrt;
                weg.setAttribute('aria-label', "Zeitfenster löschen");
                weg.addEventListener('click', () => aendere_fenster(alle => alle.splice(nummer, 1)));
                const von = uhrzeit_auswahl(0, minuten(teil[1]) - 15, teil[0], "Beginn", wert => aendere_fenster(alle => { alle[nummer][0] = wert; }));
                const bis = uhrzeit_auswahl(minuten(teil[0]) + 15, 1440, teil[1], "Ende", wert => aendere_fenster(alle => { alle[nummer][1] = wert; }));
                von.disabled = gesperrt;
                bis.disabled = gesperrt;
                zeile.append(von, neues_teil('span', '', "bis"), bis, weg);
                liste.appendChild(zeile);
            });

            let was = programm_texte[zeit_programm].an + ":";
            if(fenster.length === 0)
            {
                was = programm_texte[zeit_programm].an + ": kein Zeitfenster, also " + programm_texte[zeit_programm].aus;
            }
            document.getElementById('zeit-was').innerText = was;
            document.getElementById('zeit-neu').disabled = (gesperrt || fenster.length >= 3 || freie_stunde(fenster) === null);
        }

        function zeige_zeiten()
        {
            document.querySelectorAll('#zeit-programme button').forEach(knopf =>
            {
                knopf.classList.toggle('aktiv', parseInt(knopf.dataset.programm, 10) === zeit_programm);
            });

            // Absenken und Aufheizen gibt es nur bei der Heizung
            document.getElementById('absenk-kasten').classList.toggle('versteckt', zeit_programm !== 2);

            const tage = gezeigte_zeiten();
            if(tage === null)
            {
                document.getElementById('zeit-gruppen').textContent = "Dieses Programm wurde noch nicht gelesen.";
                document.getElementById('zeit-tage').textContent = "";
                document.getElementById('zeit-fenster').textContent = "";
                ['zeit-neu', 'zeit-senden', 'zeit-verwerfen', 'zeit-standard', 'zeit-speichern'].forEach(name =>
                {
                    document.getElementById(name).disabled = true;
                });
                return;
            }

            if(zeit_tage.length === 0)
            {
                zeit_tage = tag_gruppen(tage)[0];
            }
            const unbekannt = unbekannter_zustand();
            const gesperrt = (unbekannt || warten.zeiten !== null);
            zeige_zeit_gruppen(tage);
            zeige_zeit_editor(tage, gesperrt);

            const standard_zeiten = fenster_von(zeiten.standard);
            const ist_standard = (standard_zeiten !== null && gleiche_zeiten(tage, standard_zeiten));
            document.getElementById('zeit-senden').disabled = (gesperrt || zeit_entwurf === null);
            document.getElementById('zeit-verwerfen').disabled = (gesperrt || zeit_entwurf === null);
            document.getElementById('zeit-standard').disabled = (gesperrt || standard_zeiten === null || ist_standard);
            // Nur was die Pumpe wirklich hat, darf Standard werden
            document.getElementById('zeit-speichern').disabled = (gesperrt || zeit_entwurf !== null || ist_standard);

            const gelesen = new Date(zeiten.programme[zeit_programm].gelesen * 1000);
            let info = "Von der Pumpe gelesen: " + gelesen.toLocaleString(gebiet, { dateStyle: 'short', timeStyle: 'short' });
            if(unbekannt)
            {
                info = "Dieses Programm enthält eine Stufe, die hier nicht bekannt ist. Deshalb ist Ändern gesperrt.";
            }
            document.getElementById('zeit-info').innerText = info;
        }

        function waehle_programm(nummer)
        {
            if(warten.zeiten !== null)
            {
                return;
            }
            if(zeit_entwurf !== null)
            {
                zeit_meldung("Bitte die Änderung zuerst senden oder verwerfen.");
                return;
            }

            zeit_programm = nummer;
            zeit_tage = [];
            zeit_meldung("");
            zeige_zeiten();
        }

        function waehle_tag(tag)
        {
            if(!zeit_tage.includes(tag))
            {
                // Der zuerst markierte Tag bleibt vorne, seine Zeiten stehen im Editor
                zeit_tage = zeit_tage.concat(tag);
            }
            else if(zeit_tage.length > 1)
            {
                zeit_tage = zeit_tage.filter(alter_tag => alter_tag !== tag);
            }
            zeige_zeiten();
        }

        function setze_zeit_entwurf(tage)
        {
            zeit_entwurf = tage;
            if(gleiche_zeiten(tage, fenster_von(zeiten.programme)))
            {
                zeit_entwurf = null;
            }
            zeit_meldung("");
            zeige_zeiten();
        }

        // Alle markierten Tage bekommen dieselben Zeitfenster
        function aendere_fenster(aenderung)
        {
            const tage = JSON.parse(JSON.stringify(gezeigte_zeiten()));
            const fenster = tage[zeit_tage[0]];
            aenderung(fenster);
            zeit_tage.forEach(tag =>
            {
                tage[tag] = JSON.parse(JSON.stringify(fenster));
            });
            setze_zeit_entwurf(tage);
        }

        // Beginn fuer ein neues Zeitfenster in Minuten, mit einer Stunde Abstand zum vorigen, null wenn kein Platz ist
        function freie_stunde(fenster)
        {
            let beginn = 0;
            const mit_tagesende = fenster.slice().sort().concat([["24:00", "24:00"]]);
            for(const teil of mit_tagesende)
            {
                if(minuten(teil[0]) - beginn >= 120)
                {
                    return beginn + 60;
                }
                beginn = Math.max(beginn, minuten(teil[1]));
            }
            return null;
        }

        function neues_fenster()
        {
            aendere_fenster(alle =>
            {
                const beginn = freie_stunde(alle);
                alle.push([uhrzeit(beginn), uhrzeit(beginn + 60)]);
                alle.sort();
            });
        }

        function verwerfe_zeiten()
        {
            setze_zeit_entwurf(fenster_von(zeiten.programme));
        }

        function lade_zeit_standard()
        {
            setze_zeit_entwurf(fenster_von(zeiten.standard));
            if(zeit_entwurf !== null)
            {
                zeit_meldung("Standard geladen. Mit Senden geht er an die Pumpe.");
            }
        }

        function speichere_zeit_standard()
        {
            if(!zweimal_getippt(document.getElementById('zeit-speichern'), "Nochmal tippen: überschreiben"))
            {
                return;
            }
            sende_an_speicher('zeiten.php', { standard: zeit_programm }, "✅ Neuer Standard gespeichert.", zeit_meldung, uebernehme_zeiten);
        }

        function sende_zeiten()
        {
            if(messung_laeuft()) //cld0042
            {
                frage_messung_abbrechen(sende_zeiten); //cld0042
                return;
            }
            const pumpe = fenster_von(zeiten.programme);
            const tage = {};
            zeit_entwurf.forEach((fenster, tag) =>
            {
                if(!gleiche_zeiten([fenster], [pumpe[tag]]))
                {
                    tage[tag] = fenster;
                }
            });

            document.getElementById('zeit-senden').disabled = true;
            sende_an_pumpe('zeiten', tage, 'zeiten.php', json_anfrage({ programm: zeit_programm, tage: tage }), zeit_meldung, zeige_zeiten);
        }

        function uebernehme_zeiten(daten)
        {
            zeiten.programme = daten.programme;
            zeiten.standard = daten.standard;

            const pumpe = fenster_von(zeiten.programme);
            // Nur die gesendeten Tage vergleichen, andere koennen inzwischen an der Pumpe geaendert worden sein
            if(warten.zeiten !== null && pumpe !== null && Object.keys(warten.zeiten).every(tag => gleiche_zeiten([pumpe[tag]], [warten.zeiten[tag]])))
            {
                warten.zeiten = null;
                zeit_entwurf = null;
                zeit_meldung("✅ Die Pumpe hat die neuen Zeiten übernommen.");
            }

            if(JSON.stringify(daten) !== zeiten_stand)
            {
                zeiten_stand = JSON.stringify(daten);
                zeige_zeiten();
            }
        }

        function lade_zeiten()
        {
            fetch('zeiten.php').then(res => res.json()).then(uebernehme_zeiten).catch(e => console.log("Zeiten nicht lesbar"));
        }
        // ENDE Zeitprogramme //cld0010

        // START Diagramme auf Tag, Woche oder Monat umschalten, gemeinsam fuer COP und Verlauf //cld0029
        const zeitraum_gewaehlt = { cop: 'tag', verlauf: 'tag' };

        function markiere_zeitraum(bereich)
        {
            document.querySelectorAll('#' + bereich + '-zeitraum button').forEach(knopf =>
            {
                const aktiv = (knopf.dataset.zeitraum === zeitraum_gewaehlt[bereich]);
                knopf.classList.toggle('aktiv', aktiv);
                knopf.setAttribute('aria-pressed', aktiv);
            });
        }

        function waehle_zeitraum(bereich, art)
        {
            zeitraum_gewaehlt[bereich] = art;
            markiere_zeitraum(bereich);
            if(bereich === 'cop')
            {
                cop_ablese_zeit = null;
                lade_cop();
            }
            else
            {
                verlauf_ablese_zeit = null;
                lade_verlauf();
            }
        }

        // Ganze Tage von einem Datum zum anderen, mittags gerechnet wegen der Zeitumstellung
        function tage_zwischen(von, bis)
        {
            return Math.round((new Date(bis + 'T12:00:00Z') - new Date(von + 'T12:00:00Z')) / 86400000);
        }

        // Laenge der Zeitachse in Minuten
        function zeitraum_minuten(daten)
        {
            return (tage_zwischen(daten.zeitraum.von, daten.zeitraum.bis) + 1) * 1440;
        }

        // Minuten seit Beginn der Zeitachse. In Woche und Monat steht das Datum vor der Uhrzeit
        function punkt_minuten(daten, punkt)
        {
            if(daten.zeitraum.art === 'tag')
            {
                return minuten(punkt.zeit);
            }
            const teile = punkt.zeit.split(' ');
            return tage_zwischen(daten.zeitraum.von, teile[0]) * 1440 + minuten(teile[1]);
        }

        function datum_text(tag, aussehen)
        {
            return new Date(tag + 'T12:00:00Z').toLocaleDateString(gebiet, { timeZone: 'UTC', ...aussehen });
        }

        // Ein Punkt der Woche im Verlauf gilt fuer eine Stunde, beim COP und im Monat fuer den ganzen Tag
        function punkt_zeit_text(daten, punkt)
        {
            if(daten.zeitraum.art === 'tag')
            {
                return punkt.zeit + " Uhr";
            }
            const teile = punkt.zeit.split(' ');
            let text = datum_text(teile[0], { weekday: 'short', day: '2-digit', month: '2-digit' });
            if(teile[1].endsWith(':30'))
            {
                const stunde = parseInt(teile[1], 10);
                text += " " + stunde + "–" + (stunde + 1) + " Uhr";
            }
            return text;
        }

        function zeichne_zeitachse(teil, daten, x_pos, oben, boden)
        {
            const beschrifte = (zeit, text) => teil('text', { class: 'kurve-text', x: x_pos(zeit), y: boden + 17, 'text-anchor': 'middle' }, text);
            if(daten.zeitraum.art === 'tag')
            {
                for(const stunde of [0, 6, 12, 18, 24])
                {
                    beschrifte(stunde * 60, stunde);
                }
                return;
            }

            const tage = zeitraum_minuten(daten) / 1440;
            for(let nummer = 0; nummer < tage; nummer++)
            {
                const mitte = nummer * 1440 + 720;
                if(daten.zeitraum.art === 'woche')
                {
                    if(nummer > 0)
                    {
                        teil('line', { class: 'kurve-gitter', x1: x_pos(nummer * 1440), x2: x_pos(nummer * 1440), y1: oben, y2: boden });
                    }
                    beschrifte(mitte, tag_namen[nummer]);
                }
                else if(nummer === 0 || (nummer + 1) % 5 === 0)
                {
                    beschrifte(mitte, nummer + 1);
                }
            }
        }

        // Der letzte Tag vor oder der erste nach dem gezeigten Zeitraum, leer = heute
        function geblaettert(daten, richtung)
        {
            let tag = tag_verschoben(daten.zeitraum.von, -1);
            if(richtung > 0)
            {
                tag = tag_verschoben(daten.zeitraum.bis, 1);
            }
            if(tag >= daten.heute)
            {
                return "";
            }
            return tag;
        }
        // ENDE Diagramme auf Tag, Woche oder Monat umschalten //cld0029

        // START COP //cld0011
        const cop_masse = { breite: 360, hoehe: 210, links: 26, rechts: 8, oben: 14, unten: 24 };
        let cop_daten = null;
        let cop_tag = "";           // leer = heute
        let cop_ablese_zeit = null; // vom Finger gewaehlte Zeit in Minuten

        function cop_x(zeit)
        {
            const m = cop_masse;
            return m.links + zeit / zeitraum_minuten(cop_daten) * (m.breite - m.links - m.rechts); //cld0029
        }

        function zeichne_cop()
        {
            passe_breite_an('cop-bild', cop_masse); //cld0012
            const m = cop_masse;
            const boden = m.hoehe - m.unten;
            const punkte = cop_daten.punkte;
            const teil = (art, eigenschaften, text) => svg_teil(art, eigenschaften, text, 'cop-bild');
            const hoechster = Math.max(5, ...punkte.map(punkt => punkt.cop || 0));
            const y_max = Math.ceil(hoechster) + 1;
            const y_pos = cop => boden - cop / y_max * (boden - m.oben);

            document.getElementById('cop-bild').textContent = "";
            const ein_tag = (cop_daten.zeitraum.art === 'tag'); //cld0029
            document.getElementById('cop-legende-warmwasser').classList.toggle('versteckt', !ein_tag); //cld0029
            punkte.filter(punkt => ein_tag && punkt.warmwasser).forEach(punkt => //cld0029
            {
                const breite = cop_x(5) - cop_x(0);
                teil('rect', { class: 'cop-warmwasser', x: cop_x(minuten(punkt.zeit)) - breite, y: m.oben, width: breite, height: boden - m.oben });
            });
            for(let cop = 0; cop <= y_max; cop++)
            {
                teil('line', { class: 'kurve-gitter', x1: m.links, x2: m.breite - m.rechts, y1: y_pos(cop), y2: y_pos(cop) });
                teil('text', { class: 'kurve-text', x: m.links - 8, y: y_pos(cop) + 4, 'text-anchor': 'end' }, cop);
            }
            zeichne_zeitachse(teil, cop_daten, cop_x, m.oben, boden); //cld0029

            const gewaehlt = cop_punkt_gewaehlt(); //cld0029
            // START Woche und Monat: ein Balken je Tag //cld0029
            if(!ein_tag)
            {
                const breite = Math.min(30, (cop_x(1440) - cop_x(0)) * 0.7);
                punkte.filter(punkt => punkt.cop !== null).forEach(punkt =>
                {
                    const x = cop_x(punkt_minuten(cop_daten, punkt));
                    let art = 'cop-balken';
                    if(punkt === gewaehlt)
                    {
                        art += ' cop-balken-gewaehlt';
                    }
                    teil('rect', { class: art, x: x - breite / 2, y: y_pos(punkt.cop), width: breite, height: boden - y_pos(punkt.cop), rx: 3 });
                });
            }
            // ENDE Woche und Monat //cld0029

            if(cop_daten.summe.cop !== null)
            {
                teil('line', { class: 'kurve-standard', x1: m.links, x2: m.breite - m.rechts, y1: y_pos(cop_daten.summe.cop), y2: y_pos(cop_daten.summe.cop) });
            }

            // Zahlen erst nach der Durchschnittslinie, sonst streicht sie die Zahlen durch. Im Monat sind die Balken zu schmal dafuer //cld0029
            if(cop_daten.zeitraum.art === 'woche') //cld0029
            {
                punkte.filter(punkt => punkt.cop !== null).forEach(punkt =>
                {
                    teil('text', { class: 'kurve-text kurve-wert', x: cop_x(punkt_minuten(cop_daten, punkt)), y: y_pos(punkt.cop) - 6, 'text-anchor': 'middle' }, zahl_text(punkt.cop));
                });
            }

            // Steht der Verdichter oder fehlen Werte, wird die Linie unterbrochen
            let stueck = [];
            let letzte_zeit = null;
            const zeichne_stueck = () =>
            {
                if(stueck.length > 0)
                {
                    teil('polyline', { class: 'cop-linie', points: stueck.join(' ') });
                }
                stueck = [];
            };
            punkte.filter(() => ein_tag).forEach(punkt => //cld0029
            {
                const zeit = minuten(punkt.zeit);
                if(punkt.cop === null || (letzte_zeit !== null && zeit - letzte_zeit > 16))
                {
                    zeichne_stueck();
                }
                if(punkt.cop !== null)
                {
                    stueck.push(cop_x(zeit) + ',' + y_pos(punkt.cop));
                    letzte_zeit = zeit;
                }
            });
            zeichne_stueck();

            if(gewaehlt !== null)
            {
                const x = cop_x(punkt_minuten(cop_daten, gewaehlt)); //cld0029
                if(ein_tag) //cld0029
                {
                    teil('line', { class: 'kurve-zeiger', x1: x, x2: x, y1: m.oben, y2: boden });
                }
                if(ein_tag && gewaehlt.cop !== null) //cld0029
                {
                    teil('circle', { class: 'kurve-punkt', cx: x, cy: y_pos(gewaehlt.cop), r: 5 });
                }
                // START Abgelesener Wert gross //cld0026
                let gross = "Heizung aus";
                let y = boden;
                if(gewaehlt.cop !== null)
                {
                    gross = "COP " + zahl_text(gewaehlt.cop);
                    y = y_pos(gewaehlt.cop);
                }
                else if(gewaehlt.heizung)
                {
                    gross = "Noch kein COP";
                }
                const klein = punkt_zeit_text(cop_daten, gewaehlt) + ", außen " + zahl_text(gewaehlt.aussen) + " °C"; //cld0029
                zeichne_ablesewert('cop-bild', m, x, y, gross, klein);
                // ENDE Abgelesener Wert gross //cld0026
            }
            zeige_cop_text(gewaehlt);
        }

        // Naechster Messpunkt zur angetippten Zeit
        function cop_punkt_gewaehlt()
        {
            if(cop_ablese_zeit === null)
            {
                return null;
            }

            let bester = null;
            let abstand = 11;
            if(cop_daten.zeitraum.art !== 'tag') //cld0029
            {
                abstand = 721; // ein halber Tag, der Punkt liegt mittags
            }
            cop_daten.punkte.forEach(punkt =>
            {
                const neuer_abstand = Math.abs(punkt_minuten(cop_daten, punkt) - cop_ablese_zeit); //cld0029
                if(neuer_abstand < abstand)
                {
                    bester = punkt;
                    abstand = neuer_abstand;
                }
            });
            return bester;
        }

        function zeige_cop_text(gewaehlt)
        {
            let text = "Diagramm antippen, um einen Wert abzulesen. Jeder Punkt ist der COP der letzten 30 Minuten, " + cop_berechnung; //cld0025 //cld0038
            const ein_tag = (cop_daten.zeitraum.art === 'tag'); //cld0029
            if(!ein_tag) //cld0029
            {
                text = "Balken antippen, um einen Tag abzulesen. Jeder Balken ist der COP eines Tages, " + cop_berechnung; //cld0038
            }
            if(cop_daten.punkte.length === 0)
            {
                text = "Für diesen Zeitraum gibt es keine Messwerte.";
            }
            else if(gewaehlt !== null)
            {
                text = punkt_zeit_text(cop_daten, gewaehlt) + ": "; //cld0029
                if(gewaehlt.cop !== null)
                {
                    text += "COP " + zahl_text(gewaehlt.cop);
                }
                else if(gewaehlt.heizung)
                {
                    text += "Heizung zu kurz gelaufen für einen COP"; //cld0029
                }
                else
                {
                    text += "Heizung aus";
                }
                if(!ein_tag && gewaehlt.cop !== null) //cld0029
                {
                    text += ", Wärme " + zahl_text(gewaehlt.waerme) + " kWh, Strom " + zahl_text(gewaehlt.strom_heizung) + " kWh";
                }
                if(ein_tag && gewaehlt.warmwasser) //cld0029
                {
                    text += ", Warmwasser läuft";
                }
                text += ", außen " + zahl_text(gewaehlt.aussen) + " °C";
            }
            else if(!cop_daten.punkte.some(punkt => punkt.cop !== null))
            {
                text = "Noch kein COP: Die Heizung ist in der gemessenen Zeit nicht lange genug gelaufen.";
            }
            document.getElementById('cop-info').innerText = text;
        }

        function zeige_cop_zahlen(zeitraum, summe)
        {
            for(let name of ['cop', 'waerme', 'strom_heizung', 'strom_warmwasser', 'strom_standby'])
            {
                let text = "--";
                if(summe[name] !== null)
                {
                    text = zahl_text(summe[name]);
                }
                document.getElementById('cop-' + zeitraum + '-' + name).innerText = text;
            }
        }

        // Ohne Shelly oder ohne einen einzigen Messwert gibt es die Seite COP nicht //cld0040
        function zeige_cop_seite(vorhanden)
        {
            const seite = document.getElementById('cop-seite');
            if(seite.hidden === !vorhanden)
            {
                return;
            }

            // Wer schon weiter hinten ist, soll dort bleiben
            const seiten = document.getElementById('seiten');
            const aktuelle = sichtbare_seiten()[Math.round(seiten.scrollLeft / seiten.clientWidth)];
            seite.hidden = !vorhanden;
            document.getElementById('cop-knopf').hidden = !vorhanden;
            const ziel = sichtbare_seiten().indexOf(aktuelle);
            if(aktuelle > 3 && ziel >= 0)
            {
                seiten.scrollTo({ left: ziel * seiten.clientWidth, behavior: 'instant' });
            }
            markiere_seite();
        }

        // START Kleine Kurven auf der Startseite //cld0050
        // punkte = [[Minute, Wert], ...]. spanne = kleinster Bereich, damit aus Rauschen keine Berge werden
        function zeichne_kurve(name, punkte, beginn, ende, spanne, ab_null)
        {
            const bild = document.getElementById('kurve-' + name);
            bild.innerHTML = "";
            if(punkte.length < 2 || ende <= beginn)
            {
                return;
            }

            const werte = punkte.map(punkt => punkt[1]);
            let tief = Math.min(...werte);
            if(ab_null)
            {
                tief = 0;
            }
            const hoehe = Math.max(Math.max(...werte) - tief, spanne);

            // Nach einem Ausfall die Linie unterbrechen, statt eine erfundene zu zeichnen
            const stuecke = [];
            punkte.forEach((punkt, i) =>
            {
                if(i === 0 || punkt[0] - punkte[i - 1][0] > 30)
                {
                    stuecke.push([]);
                }
                const x = (punkt[0] - beginn) / (ende - beginn) * 100;
                const y = 38 - (punkt[1] - tief) / hoehe * 36;
                stuecke[stuecke.length - 1].push({ x: x.toFixed(1), y: y.toFixed(1) });
            });

            let text = "";
            stuecke.forEach(stueck =>
            {
                const linie = stueck.map(punkt => punkt.x + "," + punkt.y).join(" ");
                text += '<polygon class="kurve-flaeche" points="' + stueck[0].x + ',40 ' + linie + ' ' + stueck[stueck.length - 1].x + ',40"/>';
                text += '<polyline class="kurve-linie" points="' + linie + '"/>';
            });
            bild.innerHTML = text;
        }

        function zeige_kurven(kurven)
        {
            zeichne_kurve('aussen', kurven.aussen, 0, 1440, 2, false);
            zeichne_kurve('warmwasser', kurven.warmwasser, 0, 1440, 4, false);
            zeichne_kurve('leistung', kurven.leistung, 0, 1440, 500, true);
        }

        function lade_kurven()
        {
            fetch('verlauf.php?kurven=1').then(res => res.json()).then(daten => zeige_kurven(daten.kurven)).catch(e => console.log("Kurven nicht lesbar", e));
        }

        // Der COP gilt fuer heute und entsteht nur beim Heizen, deshalb vom ersten bis zum letzten Wert
        function zeige_cop_kurve(daten)
        {
            const punkte = [];
            daten.punkte.forEach(punkt =>
            {
                if(punkt.cop !== null)
                {
                    const teile = punkt.zeit.split(":");
                    punkte.push([teile[0] * 60 + Number(teile[1]), punkt.cop]);
                }
            });
            if(punkte.length < 2)
            {
                document.getElementById('kurve-cop').innerHTML = "";
                return;
            }
            zeichne_kurve('cop', punkte, punkte[0][0], punkte[punkte.length - 1][0], 1, false);
        }
        // ENDE Kleine Kurven auf der Startseite //cld0050

        // START COP auf der Startseite //cld0015
        // Hat die Heizung heute noch nicht genug gearbeitet, gilt der Wert des Monats
        function zeige_start_cop(daten)
        {
            zeige_cop_seite(cop_eingerichtet && daten.erster_tag !== null); //cld0040
            let name = "COP heute ca."; //cld0025
            let cop = daten.summe.cop;
            if(!cop && daten.monat.cop !== null) //cld0040
            {
                name = "COP Monat ca."; //cld0025
                cop = daten.monat.cop;
            }

            // Nicht berechnet oder 0, weil keine Waerme gemeldet wird: gar nicht zeigen //cld0040
            const berechnet = (cop_eingerichtet && cop > 0); //cld0040
            document.getElementById('start-cop-feld').hidden = !berechnet; //cld0040
            document.getElementById('haupt-werte').classList.toggle('ohne-cop', !berechnet); //cld0040
            if(berechnet) //cld0040
            {
                document.getElementById('start-cop-name').innerText = name;
                document.getElementById('start-cop').innerText = zahl_text(cop);
                zeige_cop_kurve(daten); //cld0050
            }
        }

        // Ist auf der COP-Seite ein alter Tag offen, braucht die Startseite trotzdem den heutigen
        function lade_start_cop()
        {
            if(cop_tag === "" && zeitraum_gewaehlt.cop === 'tag') //cld0029
            {
                return;
            }
            fetch('cop.php').then(res => res.json()).then(zeige_start_cop).catch(e => console.log("COP nicht lesbar", e));
        }
        // ENDE COP auf der Startseite //cld0015

        // Mittags rechnen, damit die Zeitumstellung keinen Tag verschluckt
        function tag_verschoben(tag, richtung)
        {
            const datum = new Date(tag + 'T12:00:00Z');
            datum.setUTCDate(datum.getUTCDate() + richtung);
            return datum.toISOString().slice(0, 10);
        }

        // Name des Tages und Tasten zum Blaettern, fuer COP und Verlauf //cld0024
        function zeige_tag(bereich, daten)
        {
            const zeitraum = daten.zeitraum; //cld0029
            let name = datum_text(daten.tag, { weekday: 'short', day: '2-digit', month: '2-digit', year: 'numeric' }); //cld0029
            if(daten.tag === daten.heute)
            {
                name = "Heute, " + name;
            }
            // START Woche und Monat //cld0029
            if(zeitraum.art === 'woche')
            {
                name = datum_text(zeitraum.von, { day: '2-digit', month: '2-digit' }) + " – " + datum_text(zeitraum.bis, { day: '2-digit', month: '2-digit', year: 'numeric' });
            }
            if(zeitraum.art === 'monat')
            {
                name = datum_text(zeitraum.von, { month: 'long', year: 'numeric' });
            }
            // ENDE Woche und Monat //cld0029
            document.getElementById(bereich + '-tag').innerText = name;
            document.getElementById(bereich + '-zurueck').disabled = (daten.erster_tag === null || zeitraum.von <= daten.erster_tag); //cld0029
            document.getElementById(bereich + '-vor').disabled = (zeitraum.bis >= daten.heute); //cld0029
        }

        function uebernehme_cop(daten)
        {
            cop_daten = daten;
            if(daten.zeitraum.art === 'tag' && daten.tag === daten.heute) //cld0029
            {
                zeige_start_cop(daten); //cld0015
            }
            zeige_tag('cop', daten); //cld0024
            // Der linke Kasten gilt fuer das Diagramm, im Monat waeren beide gleich //cld0029
            const titel = { tag: "Dieser Tag", woche: "Diese Woche", monat: "Dieser Monat" }; //cld0029
            document.querySelector('#cop-zahlen-tag h3').innerText = titel[daten.zeitraum.art]; //cld0029
            document.getElementById('cop-zahlen-monat').classList.toggle('versteckt', daten.zeitraum.art === 'monat'); //cld0029
            zeige_cop_zahlen('tag', daten.summe);
            zeige_cop_zahlen('monat', daten.monat);
            zeichne_cop();
        }

        function lade_cop()
        {
            let adresse = 'cop.php?zeitraum=' + zeitraum_gewaehlt.cop; //cld0029
            if(cop_tag !== "")
            {
                adresse += '&tag=' + cop_tag; //cld0029
            }
            const angefragt = zeitraum_gewaehlt.cop + cop_tag; //cld0029
            fetch(adresse).then(res => res.json()).then(daten =>
            {
                // Beim schnellen Blaettern kann eine alte Antwort spaeter kommen
                if(angefragt === zeitraum_gewaehlt.cop + cop_tag && !daten.fehler) //cld0029
                {
                    uebernehme_cop(daten);
                }
            }).catch(e => document.getElementById('cop-info').innerText = "⚠ COP nicht lesbar.");
        }

        function blaettere_cop(richtung)
        {
            cop_tag = geblaettert(cop_daten, richtung); //cld0029
            cop_ablese_zeit = null;
            lade_cop();
        }

        function cop_beruehrt(ereignis)
        {
            if(cop_daten === null)
            {
                return;
            }

            const rahmen = document.getElementById('cop-bild').getBoundingClientRect();
            const x = (ereignis.clientX - rahmen.left) / rahmen.width * cop_masse.breite;
            cop_ablese_zeit = (x - cop_x(0)) / (cop_x(1440) - cop_x(0)) * 1440;
            zeichne_cop();
        }
        // ENDE COP //cld0011

        // START Verlauf als Graph //cld0024
        // spanne = kleinster Bereich der Skala, sonst sehen winzige Schwankungen riesig aus
        const verlauf_arten =
        {
            aussen:     { titel: "Außentemperatur", einheit: "°C", stellen: 1, spanne: 4,   ab_null: false },
            warmwasser: { titel: "Warmwasser",      einheit: "°C", stellen: 1, spanne: 4,   ab_null: false },
            leistung:   { titel: "Leistung, Heizung und Warmwasser zusammen", einheit: "W", stellen: 0, spanne: 500, ab_null: true }
        };
        const verlauf_masse = { breite: 360, hoehe: 210, links: 38, rechts: 8, oben: 14, unten: 24 };
        let verlauf_art = "";
        let verlauf_tag = "";           // leer = heute
        let verlauf_daten = null;       // null = Fenster zu oder noch nicht geladen
        let verlauf_ablese_zeit = null; // vom Finger gewaehlte Zeit in Minuten

        function verlauf_text(wert)
        {
            const art = verlauf_arten[verlauf_art];
            const zahl = wert.toLocaleString(gebiet, { minimumFractionDigits: art.stellen, maximumFractionDigits: art.stellen });
            return zahl.replace('-', '−') + " " + art.einheit;
        }

        function verlauf_x(zeit)
        {
            const m = verlauf_masse;
            return m.links + zeit / zeitraum_minuten(verlauf_daten) * (m.breite - m.links - m.rechts); //cld0029
        }

        // Skala mit runden Zahlen und hoechstens 7 Linien
        function verlauf_skala(werte)
        {
            const art = verlauf_arten[verlauf_art];
            let unten = Math.min(...werte);
            let oben = Math.max(...werte);
            if(art.ab_null)
            {
                unten = 0;
            }
            if(oben - unten < art.spanne)
            {
                const fehlt = art.spanne - (oben - unten);
                oben += fehlt / 2;
                if(!art.ab_null)
                {
                    unten -= fehlt / 2;
                }
            }

            const schritt = [1, 2, 5, 10, 20, 50, 100, 200, 500, 1000, 2000, 5000].find(weite => (oben - unten) / weite <= 5) || 10000;
            return { unten: Math.floor(unten / schritt) * schritt, oben: Math.ceil(oben / schritt) * schritt, schritt: schritt };
        }

        // Im Monat zeigt ein Strich je Tag, wie weit der Wert geschwankt ist. Bei der Leistung sagt das nichts aus //cld0029
        function zeigt_spanne()
        {
            return verlauf_daten.zeitraum.art === 'monat' && !verlauf_arten[verlauf_art].ab_null;
        }

        function zeichne_verlauf()
        {
            passe_breite_an('verlauf-bild', verlauf_masse);
            const m = verlauf_masse;
            const boden = m.hoehe - m.unten;
            const punkte = verlauf_daten.punkte;
            const teil = (art, eigenschaften, text) => svg_teil(art, eigenschaften, text, 'verlauf-bild');
            document.getElementById('verlauf-bild').textContent = "";
            if(punkte.length === 0)
            {
                document.getElementById('verlauf-info').innerText = "Für diesen Zeitraum gibt es keine Messwerte."; //cld0029
                return;
            }

            const tiefster = Math.min(...punkte.map(punkt => punkt.min)); //cld0029
            const hoechster = Math.max(...punkte.map(punkt => punkt.max)); //cld0029
            let werte = punkte.map(punkt => punkt.wert); //cld0029
            if(zeigt_spanne()) //cld0029
            {
                werte = [tiefster, hoechster];
            }
            const skala = verlauf_skala(werte); //cld0029
            const y_pos = wert => boden - (wert - skala.unten) / (skala.oben - skala.unten) * (boden - m.oben);
            for(let wert = skala.unten; wert <= skala.oben; wert += skala.schritt)
            {
                teil('line', { class: 'kurve-gitter', x1: m.links, x2: m.breite - m.rechts, y1: y_pos(wert), y2: y_pos(wert) });
                teil('text', { class: 'kurve-text', x: m.links - 6, y: y_pos(wert) + 4, 'text-anchor': 'end' }, wert.toLocaleString(gebiet).replace('-', '−'));
            }
            zeichne_zeitachse(teil, verlauf_daten, verlauf_x, m.oben, boden); //cld0029
            if(zeigt_spanne()) //cld0029
            {
                punkte.forEach(punkt =>
                {
                    const x = verlauf_x(punkt_minuten(verlauf_daten, punkt));
                    teil('line', { class: 'verlauf-spanne', x1: x, x2: x, y1: y_pos(punkt.min), y2: y_pos(punkt.max) });
                });
            }

            // Fehlen Werte, wird die Linie unterbrochen statt eine Gerade zu erfinden
            const luecke = { tag: 16, woche: 90, monat: 2160 }[verlauf_daten.zeitraum.art]; // Minuten, etwas mehr als der Abstand der Punkte //cld0029
            const stuecke = [];
            let letzte_zeit = null;
            punkte.forEach(punkt =>
            {
                const zeit = punkt_minuten(verlauf_daten, punkt); //cld0029
                if(letzte_zeit === null || zeit - letzte_zeit > luecke) //cld0029
                {
                    stuecke.push([]);
                }
                stuecke[stuecke.length - 1].push(verlauf_x(zeit) + ',' + y_pos(punkt.wert));
                letzte_zeit = zeit;
            });
            stuecke.forEach(stueck => teil('polyline', { class: 'cop-linie', points: stueck.join(' ') }));
            // Ein Punkt allein ergibt keine Linie und waere sonst unsichtbar //cld0029
            stuecke.filter(stueck => stueck.length === 1).forEach(stueck =>
            {
                const ort = stueck[0].split(',');
                teil('circle', { class: 'verlauf-punkt', cx: ort[0], cy: ort[1], r: 2.5 });
            });

            // Ohne Finger steht der Punkt auf dem letzten Wert
            let gewaehlt = punkte[punkte.length - 1];
            if(verlauf_ablese_zeit !== null)
            {
                const abstand = punkt => Math.abs(punkt_minuten(verlauf_daten, punkt) - verlauf_ablese_zeit); //cld0029
                gewaehlt = punkte.reduce((bester, punkt) => abstand(punkt) < abstand(bester) ? punkt : bester);
                const x = verlauf_x(punkt_minuten(verlauf_daten, gewaehlt)); //cld0029
                teil('line', { class: 'kurve-zeiger', x1: x, x2: x, y1: m.oben, y2: boden });
            }
            const gewaehlt_x = verlauf_x(punkt_minuten(verlauf_daten, gewaehlt)); //cld0029
            teil('circle', { class: 'kurve-punkt', cx: gewaehlt_x, cy: y_pos(gewaehlt.wert), r: 5 }); //cld0029

            let wert_text = verlauf_text(gewaehlt.wert); //cld0029
            if(verlauf_daten.zeitraum.art !== 'tag') //cld0029
            {
                wert_text = "Ø " + wert_text;
            }
            const zeit_text = punkt_zeit_text(verlauf_daten, gewaehlt); //cld0029
            let klein = zeit_text; //cld0029
            if(zeigt_spanne()) //cld0029
            {
                klein += ": " + verlauf_text(gewaehlt.min) + " bis " + verlauf_text(gewaehlt.max);
            }
            zeichne_ablesewert('verlauf-bild', m, gewaehlt_x, y_pos(gewaehlt.wert), wert_text, klein); //cld0026 //cld0029

            document.getElementById('verlauf-info').innerText = zeit_text + ": " + wert_text
                + "  ·  tiefster " + verlauf_text(tiefster) + "  ·  höchster " + verlauf_text(hoechster); //cld0029
        }

        function lade_verlauf()
        {
            if(!document.getElementById('verlauf-fenster').open)
            {
                return;
            }

            const angefragt = verlauf_art + zeitraum_gewaehlt.verlauf + verlauf_tag; //cld0029
            let adresse = 'verlauf.php?wert=' + verlauf_art + '&zeitraum=' + zeitraum_gewaehlt.verlauf; //cld0029
            if(verlauf_tag !== "")
            {
                adresse += '&tag=' + verlauf_tag;
            }
            fetch(adresse).then(res => res.json()).then(daten =>
            {
                // Beim schnellen Wechseln kann eine alte Antwort spaeter kommen
                if(angefragt === verlauf_art + zeitraum_gewaehlt.verlauf + verlauf_tag && !daten.fehler) //cld0029
                {
                    verlauf_daten = daten;
                    zeige_tag('verlauf', daten);
                    zeichne_verlauf();
                }
            }).catch(e => document.getElementById('verlauf-info').innerText = "⚠ Verlauf nicht lesbar.");
        }

        function oeffne_verlauf(art)
        {
            verlauf_art = art;
            verlauf_tag = "";
            zeitraum_gewaehlt.verlauf = 'tag'; //cld0029
            markiere_zeitraum('verlauf'); //cld0029
            verlauf_daten = null;
            verlauf_ablese_zeit = null;
            document.getElementById('verlauf-titel').innerText = verlauf_arten[art].titel;
            document.getElementById('verlauf-bild').textContent = "";
            document.getElementById('verlauf-info').innerText = "Werte werden geladen...";
            document.getElementById('verlauf-fenster').showModal();
            lade_verlauf();
        }

        function schliesse_verlauf()
        {
            document.getElementById('verlauf-fenster').close();
        }

        function blaettere_verlauf(richtung)
        {
            if(verlauf_daten === null)
            {
                return;
            }
            verlauf_tag = geblaettert(verlauf_daten, richtung); //cld0029
            verlauf_ablese_zeit = null;
            lade_verlauf();
        }

        function verlauf_beruehrt(ereignis)
        {
            // Maus nur mit gedrueckter Taste, Finger immer
            if(verlauf_daten === null || ereignis.buttons === 0)
            {
                return;
            }
            const rahmen = document.getElementById('verlauf-bild').getBoundingClientRect();
            const x = (ereignis.clientX - rahmen.left) / rahmen.width * verlauf_masse.breite;
            verlauf_ablese_zeit = (x - verlauf_x(0)) / (verlauf_x(1440) - verlauf_x(0)) * 1440;
            zeichne_verlauf();
        }

        function lade_leistung()
        {
            fetch('verlauf.php').then(res => res.json()).then(daten =>
            {
                let text = "--";
                if(daten.watt !== null)
                {
                    text = daten.watt.toLocaleString(gebiet) + " W";
                }
                document.getElementById('start-leistung').innerText = text;
            }).catch(e => document.getElementById('start-leistung').innerText = "--");
        }
        // ENDE Verlauf als Graph //cld0024

        // START Weitere Werte //cld0003
        function zeige_details(werte)
        {
            Object.assign(pumpen_werte, werte); //cld0004
            kurve_von_pumpe(); //cld0006
            zeige_absenkung(); //cld0010
            pruefe_start(); //cld0021

            document.querySelectorAll('[data-wert]').forEach(feld =>
            {
                const wert = werte[feld.dataset.wert];
                if(wert === undefined || wert === null)
                {
                    return;
                }

                const einheit = feld.dataset.einheit;
                const karte = feld.parentElement;
                karte.classList.remove('nicht-belegt');

                // Fehlende Fuehler meldet die Pumpe mit -50 oder -100, solche Karten ausblenden
                if((einheit === "°C" || einheit === "bar") && parseFloat(wert) <= -50)
                {
                    karte.classList.add('nicht-belegt');
                }
                else if(einheit === "an")
                {
                    if(parseFloat(wert) > 0)
                    {
                        feld.innerText = "AN";
                    }
                    else
                    {
                        feld.innerText = "AUS";
                    }
                }
                else
                {
                    feld.innerText = (wert_text(feld.dataset.wert, wert) + " " + einheit).trim(); //cld0014
                }
            });
        }

        function zeige_uhr(details)
        {
            if(!details.uhr_geprueft)
            {
                return;
            }

            let text = "Pumpenuhr geprüft am " + details.uhr_geprueft;
            if(details.uhr_abweichung === null)
            {
                text += ", nicht lesbar";
            }
            else
            {
                text += ", Abweichung " + details.uhr_abweichung + " s";
            }
            if(details.uhr_gestellt)
            {
                text += ", neu gestellt";
            }
            document.getElementById('uhr-info').innerText = text;
        }

        function lade_details()
        {
            fetch('details.json?' + new Date().getTime()).then(res => res.json()).then(details =>
            {
                zeige_details(details.werte);
                zeige_uhr(details);
            }).catch(e => console.log("Details noch nicht vorhanden"));
        }
        // ENDE Weitere Werte //cld0003

        function updateData() 
        {
            fetch('live_data.json?' + new Date().getTime()).then(res => res.json()).then(data => 
            {
                for (let key in data) 
                {
                    let val = data[key]; if (val === undefined || val === null) continue;
                    let txtEl = document.getElementById('val-' + key); if (txtEl) txtEl.innerText = wert_text(key, val); //cld0014
                    // START Stoerung: eigene Anzeige, weil AKTIV in Gruen hier falsch waere //cld0001
                    if(key === "Stoerung")
                    {
                        const stoerung_feld = document.getElementById('text-Stoerung');
                        if(parseFloat(val) > 0)
                        {
                            stoerung_feld.innerText = "STÖRUNG";
                            stoerung_feld.classList.add('stoerung');
                        }
                        else
                        {
                            stoerung_feld.innerText = "KEINE";
                            stoerung_feld.classList.remove('stoerung');
                        }
                    }
                    // ENDE Stoerung //cld0001
                    let statEl = document.getElementById('stat-' + key);
                    if (statEl) 
                    { 
                        // Status 3: Heizkreispumpe laeuft kurz, um Vorlauf und Ruecklauf zu messen, der Verdichter steht //cld0023
                        if(key === "Verdichter_Status" && parseFloat(val) === 3)
                        {
                            statEl.innerText = "MISST"; 
                            statEl.classList.remove('active');
                        }
                        else if (parseFloat(val) > 0) //cld0023
                        { 
                            statEl.innerText = "AKTIV"; statEl.classList.add('active'); 
                        } 
                        else 
                        { 
                            statEl.innerText = "AUS"; statEl.classList.remove('active'); 
                        } 
                    }
                }

                zeige_details(data); //cld0003
                if(warten.zeiten !== null) //cld0010
                {
                    lade_zeiten();
                }

                if (data.letzte_aktualisierung) 
                {
                    const heliothermBase = new Date(Date.UTC(2009, 0, 1, 0, 0, 0)).getTime() / 1000;
                    const dateObj = new Date((data.letzte_aktualisierung + heliothermBase) * 1000);
                    document.getElementById('last-update-time').innerText = dateObj.toLocaleString(gebiet, 
                        { 
                            timeZone: 'UTC', 
                            day: '2-digit', 
                            month: '2-digit', 
                            year: 'numeric', 
                            hour: '2-digit', 
                            minute: '2-digit' 
                        });
                }
            }).catch(e => console.log("Fehler beim Laden"));
        }

        function pixelShift() 
        {
            const layout = document.getElementById('shifter');
            const shiftX = Math.floor(Math.random() * 11) - 5; 
            const shiftY = Math.floor(Math.random() * 11) - 5; 
            layout.style.transform = `translate(${shiftX}px, ${shiftY}px)`;
        }
        
        let initTime = 3600; //Zeit in Sekunden bis Burn In Protection startet (Farbwechsel)
        let burninruntime = 30; //Zeit des BurninLaufs in s
        let timeLeft = initTime;
        function updateBurnInTimer() 
        {
            const timerEl = document.getElementById('burn-in-timer');

            if (timeLeft <= 0) 
            {
                runBurnInProtection();
                timeLeft = initTime+burninruntime;
            }

            let mins = Math.floor(timeLeft / 60);
            let secs = timeLeft % 60;
            timerEl.innerText = `Burn in Protection Start in: ${mins}:${secs < 10 ? '0' : ''}${secs}`;
            timeLeft--;
        }

        function runBurnInProtection(sekunden = burninruntime) //cld0030
        {
            schliesse_verlauf(); // liegt sonst ueber dem Farbwechsel //cld0024
            const cleaner = document.getElementById('burn-in-cleaner');
            // Ein Test darf den echten Lauf nicht vorzeitig beenden //cld0030
            if (cleaner && !cleaner.classList.contains('cleaning-active')) //cld0030
            {
                cleaner.classList.add('cleaning-active');
                setTimeout(() => 
                {
                    cleaner.classList.remove('cleaning-active');
                }, (sekunden*1000)); //cld0030
            }
        }

        // Intervalle
        lade_messung(); //cld0042
        document.addEventListener('visibilitychange', () => { if(!document.hidden) { lade_messung(); } }); //cld0042
        setInterval(updateData, 5000);
        setInterval(lade_details, 60000); //cld0003
        setInterval(lade_zeiten, 60000); //cld0010
        setInterval(lade_cop, 300000); //cld0011
        setInterval(lade_start_cop, 300000); //cld0015
        setInterval(lade_leistung, 60000); //cld0024
        setInterval(lade_kurven, 300000); //cld0050
        setInterval(lade_verlauf, 60000); //cld0024
        setInterval(pixelShift, 60000); //Pixel shift alle 60Sekunden
        setInterval(updateBurnInTimer, 1000); //Burn in Protection Timer Start  (Zeit wird über initTime Var gesetzt)

        updateData();
        lade_details(); //cld0003
        document.getElementById('heizkurve-bild').addEventListener('click', kurve_beruehrt); //cld0004
        // START Punkte ziehen //cld0008
        document.querySelectorAll('.kurve-griff').forEach((griff, nummer) =>
        {
            // Sonst haelt das Handy das Ziehen fuer Scrollen und bricht es ab. Neben den Punkten bleibt Wischen moeglich
            griff.addEventListener('touchstart', halte_seite_fest, { passive: false }); //cld0022
            griff.addEventListener('touchmove', halte_seite_fest, { passive: false }); //cld0022
            griff.addEventListener('pointerdown', ereignis => ziehen_start(ereignis, nummer));
            griff.addEventListener('pointermove', ereignis => ziehen_bewegt(ereignis, nummer));
            griff.addEventListener('pointerup', ziehen_ende);
            griff.addEventListener('pointercancel', ziehen_ende);
            griff.addEventListener('click', kurve_gesperrt); //cld0022
        });
        // ENDE Punkte ziehen //cld0008
        document.getElementById('seiten').addEventListener('scroll', markiere_seite); //cld0005
        if(sessionStorage.getItem('seite') !== null) //cld0069
        {
            zeige_seite(Number(sessionStorage.getItem('seite')), 'instant');
            sessionStorage.removeItem('seite');
        }
        window.addEventListener('resize', zeichne_diagramme_neu); //cld0012
        lade_standard(); //cld0006
        lade_zeiten(); //cld0010
        document.getElementById('cop-bild').addEventListener('click', cop_beruehrt); //cld0011
        markiere_zeitraum('cop'); //cld0029
        lade_cop(); //cld0011
        // START Verlauf als Graph //cld0024
        lade_leistung();
        lade_kurven(); //cld0050
        // Felder sind keine echten Tasten, deshalb Enter und Leertaste selbst behandeln //cld0028
        function bei_antippen(feld, aktion) //cld0028
        {
            feld.addEventListener('click', aktion); //cld0028
            feld.addEventListener('keydown', ereignis =>
            {
                if(ereignis.key === "Enter" || ereignis.key === " ")
                {
                    ereignis.preventDefault();
                    aktion(); //cld0028
                }
            });
        }
        document.querySelectorAll('[data-verlauf]').forEach(feld => bei_antippen(feld, () => oeffne_verlauf(feld.dataset.verlauf))); //cld0028
        bei_antippen(document.getElementById('start-cop-feld'), () => zeige_seite(3)); //cld0028
        document.getElementById('verlauf-bild').addEventListener('pointerdown', verlauf_beruehrt);
        document.getElementById('verlauf-bild').addEventListener('pointermove', verlauf_beruehrt);
        // START Wert mit Zifferntasten eingeben //cld0059
        document.getElementById('eingabe-fenster').addEventListener('keydown', taste_eingabe);
        // Nach einem Klick auf eine Ziffer soll die Eingabetaste weiter uebernehmen und nicht die Ziffer wiederholen
        document.getElementById('eingabe-tasten').addEventListener('mousedown', ereignis => ereignis.preventDefault());
        // ENDE Wert mit Zifferntasten eingeben //cld0059
        document.getElementById('verlauf-fenster').addEventListener('close', () => verlauf_daten = null);
        // ENDE Verlauf als Graph //cld0024

    </script>
</body>
</html>