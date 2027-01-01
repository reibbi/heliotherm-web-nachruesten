# Änderungen

Die Versionen vor 1.0 gab es nur intern. Sie liegen hier zum Nachlesen, zum Verwenden bitte immer die neueste nehmen.

## 1.5 – 2027-01-01

### Geändert
- Die Einstellungen sind eine eigene ganze Seite statt einem Fenster, zu öffnen mit dem Zahnrad oder durch Wischen.
- „Anleitung und Info“ ist jetzt bei den Einstellungen statt auf der Seite „Werte“.
- Nach dem Umschalten der Sprache bleiben die Einstellungen offen.

### Behoben
- Zeiten: Der Pfeil zum Aufklappen wurde in Firefox unsauber gezeichnet.

## 1.4.2 – 2027-01-01

### Geändert
- Zeiten: Der Pfeil zum Aufklappen ist größer und hat die Farbe vom Stil.

## 1.4.1 – 2027-01-01

### Behoben
- Die Zeichen auf den runden Tasten waren je nach Gerät nicht ganz in der Mitte.

## 1.4 – 2027-01-01

### Neu
- Sprache umschaltbar, Deutsch oder Englisch, zu finden in den Einstellungen.
- Zehn Stile zur Auswahl und einer mit eigenen Farben, zu finden in den Einstellungen.
- Startseite: Antippen vom Raum Soll öffnet ein Fenster mit Zifferntasten zum Eingeben.

### Geändert
- Ein Zahnrad neben den Seiten öffnet die Einstellungen, „Werte und Info“ heißt nur noch „Werte“.
- Die Tasten − und + und alle Pfeile sind rund.
- Diagramme: Der abgelesene Wert ist kleiner und verdeckt weniger.

## 1.3.1 – 2027-01-01

### Neu
- Startseite: Unten rechts steht die Version.

### Geändert
- Exportieren und Importieren haben ein eigenes Fenster, der Knopf „Export / Import“ steht oben in den Einstellungen.
- Importieren: Nach der Auswahl der Datei fragt ein eigenes Fenster, was übernommen werden soll.

## 1.3 – 2027-01-01

### Neu
- Einstellungen exportieren und importieren, zusammen mit gespeicherten Heizkurven, COP- und Verlaufswerten. Für den Umzug auf ein anderes Gerät oder als Sicherung, zu finden in den Einstellungen.
- Startseite: Antippen vom Betriebsmodus öffnet ein Fenster mit allen Modi zum Auswählen.
- Anleitung: Schutz vor dem Einbrennen auf einem Dauerdisplay erklärt.

### Geändert
- Nach einer neuen Installation ist die Abfrage aus und wird erst in den Einstellungen eingeschaltet. Bei bestehenden Installationen bleibt sie, wie sie ist.

## 1.2 – 2027-01-01

### Neu
- Installation ohne Docker mit einem Skript, für Raspberry Pi OS, DietPi und Debian ab Version 12.

### Geändert
- Startseite: Die Außentemperatur steht ganz rechts und ist kleiner.

## 1.1.1 – 2027-01-01

### Geändert
- Die kleinen Kurven auf der Startseite sind durchsichtiger, die Linien in allen Diagrammen feiner.

## 1.1 – 2027-01-01

### Geändert
- Startseite: Eine kleine Kurve der letzten 24 Stunden zeigt bei Außentemperatur, Warmwasser und Leistung den Verlauf, beim COP den heutigen Tag. Antippen öffnet wie bisher das große Diagramm. Die blauen Pfeile sind weg.

## 1.0 – 2027-01-01

Erste öffentliche Version.

### Neu
- Docker-Image für PC, NAS und Raspberry Pi (64 Bit)
- Frisch installiert führt ein Hinweis zu den Einstellungen
- Leistungsmessung wählbar: interner Zähler der Wärmepumpe oder Shelly
- Anleitung mit fertigen Aufrufen zum Steuern aus anderen Systemen

### Geändert
- Der UDP Datenversand ist nicht mehr auf Loxone beschränkt und lässt sich weglassen

## 0.8 – 2027-01-01

### Neu
- Abfrage in den Einstellungen abschaltbar
- Shelly Pro 3EM, 3EM Gen3 und einphasige Shelly EM wählbar
- Wärmemenge vom Zähler der Wärmepumpe oder aus dem Durchfluss berechnet

## 0.7 – 2027-01-01

### Neu
- Durchfluss messen mit Anleitung Schritt für Schritt
- Eine laufende Messung ist auf allen Seiten sichtbar

### Geändert
- Anleitung neu gegliedert

## 0.6 – 2027-01-01

### Neu
- Adressen und Ports auf der Seite einstellbar, mit Test der Kommunikation
- Anleitung auf der Seite

### Geändert
- Startseite als ein Block, Werte direkt mit − und + ändern

## 0.5 – 2027-01-01

### Neu
- Diagramme für Woche und Monat

## 0.4 – 2026-12-31

### Neu
- Verlauf von Außentemperatur, Warmwasser und Leistung als Diagramm
- COP auch ohne Wärmezähler, berechnet aus Vorlauf, Rücklauf und Durchfluss

## 0.3 – 2026-12-31

### Neu
- Heizkurve und Zeitprogramme anzeigen und ändern
- COP mit einem Shelly 3EM
- Neues Aussehen für Handy, Tablet und PC, als App installierbar

## 0.2 – 2026-12-31

### Neu
- Befehle werden sofort gesendet und von der Wärmepumpe bestätigt
- Grenzwerte schützen vor falschen Eingaben
- Störung wird angezeigt

### Behoben
- Ein Befehl geht nicht mehr verloren, wenn die Wärmepumpe gerade nicht antwortet

## 0.1 – 2026-12-31

- Ausgangsstand: Werte anzeigen, an Loxone senden, Raum Soll, Warmwasser und Betriebsmodus einstellen
