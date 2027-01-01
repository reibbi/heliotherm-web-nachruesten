# Heliotherm Web nachrüsten

**Deine Heliotherm läuft noch gut, hat aber keine Internet-Anbindung?** Oder du willst die Bedienung modernisieren, ohne
die Wärmepumpe zu tauschen? Dieses Projekt bringt sie auf Handy, Tablet und PC. Nötig ist nur ein Wandler von der
seriellen Schnittstelle (RS232) auf das Netzwerk.

[![Startseite](bilder/start.png)](bilder/funktionsvideo.mp4)

**▶ [Funktionsvideo ansehen](bilder/funktionsvideo.mp4)** (knapp 2 Minuten, ohne Ton, mit Beispielwerten)

## Was es kann

- **Anzeigen:** Temperaturen, Betriebszustand, Störung und Leistung, jede Minute neu
- **Einstellen:** Raum Soll, Warmwasser, Betriebsmodus, Heizkurve und Zeitprogramme
- **COP und Verlauf:** als Diagramm für Tag, Woche und Monat, mit einem Shelly oder dem Zähler der Wärmepumpe
- **Andere Systeme:** Werte per UDP als JSON, zum Beispiel an Loxone, Befehle per HTTP
- **Stil und Sprache:** zehn Stile oder eigene Farben, Deutsch oder Englisch (the web page can be switched to English in the settings)
- **Anleitung** für Anschluss und Einstellungen direkt auf der Seite

| Heizkurve | COP |
|---|---|
| ![Heizkurve](bilder/heizkurve.png) | ![COP](bilder/cop.png) |

![Zehn Stile und einer mit eigenen Farben](bilder/stile.png)

## Geeignete Wärmepumpen

- **Getestet:** Heliotherm HP12E-K-BC (Basic Comfort, Direktverdampfung)
- **Wahrscheinlich geeignet, nicht getestet:** andere Modelle mit gleicher serieller Schnittstelle, zum Beispiel
  HP08E-K-BC und HP12L-M-BC

Bitte zuerst nur die Werte mit der Anzeige an der Wärmepumpe vergleichen und erst danach etwas verstellen.

## Was du brauchst

- Einen Wandler RS232 auf LAN, der **WebSocket** kann. Getestet mit dem USR-TCP232-410S
- Ein gekreuztes 9-poliges RS232-Kabel (Nullmodemkabel) zum Stecker „Modem COM“ an der Wärmepumpe
- Einen Rechner, der immer läuft: Raspberry Pi, NAS oder PC. Mit Docker (64 Bit) oder ohne Docker mit Debian ab Version 12
- Für den COP einen Shelly (3EM, Pro 3EM, 3EM Gen3 oder EM), falls die Wärmepumpe keinen eigenen Stromzähler hat

## Installation mit Docker

Diese Datei als `compose.yaml` speichern und im selben Ordner `docker compose up -d` ausführen:

```yaml
services:
  heliotherm:
    image: ghcr.io/reibbi/heliotherm-web-nachruesten:latest
    container_name: heliotherm
    restart: unless-stopped
    ports:
      - "8380:80"
    volumes:
      - ./daten:/daten
```

**Mit [KiNAS](https://github.com/reibbi/KiNAS):** Docker → Stacks → „Stack anlegen“, den Text oben einfügen und speichern.

**Aktualisieren:** `docker compose pull && docker compose up -d`. Einstellungen und Messwerte liegen im Ordner `daten` und
bleiben erhalten.

## Installation ohne Docker, zum Beispiel auf dem Raspberry Pi

Für Raspberry Pi OS, DietPi und Debian ab Version 12:

```bash
curl -fsSLO https://raw.githubusercontent.com/reibbi/heliotherm-web-nachruesten/main/install.sh
sudo bash install.sh
```

Das Skript richtet Webserver (Apache), PHP und die Abfrage jede Minute ein. Eine vorhandene Website bleibt unverändert, das
Programm bekommt einen eigenen Ordner (`/opt/heliotherm-web`) und einen eigenen Port.

- **Anderer Port:** `sudo PORT=8381 bash install.sh`
- **Aktualisieren:** dieselben zwei Befehle noch einmal. Einstellungen und Messwerte bleiben erhalten.
- **Entfernen:** `sudo bash install.sh entfernen`. Einstellungen und Messwerte bleiben im Ordner liegen.

## Erste Schritte

Im Browser `http://<IP des Rechners>:8380` öffnen:

1. Auf „Einstellungen“ tippen und die Adresse des Wandlers eintragen.
2. „Kommunikation testen“ und speichern.
3. Oben die Abfrage auf „An“ stellen, sie ist nach der Installation aus. Nach einer Minute müssen Werte kommen.
4. Alles Weitere steht auf der Seite unter „Werte“ → „Anleitung und Info“.

## Umzug und Sicherung

In den Einstellungen steht oben der Knopf „Export / Import“ für Einstellungen, gespeicherte Heizkurven, COP- und
Verlaufswerte. Für einen Umzug: am alten Gerät die Abfrage ausschalten und exportieren, am neuen importieren, testen und
einschalten. Auf beiden muss die gleiche Version laufen.

## Steuern von anderen Systemen

| Aufruf | Wirkung |
|---|---|
| `http://<IP>:8380/commands.php?hkrsoll=22.5` | Raum Soll auf 22,5 °C (10 bis 25) |
| `http://<IP>:8380/commands.php?wwmin=40` | Warmwasser Min auf 40 °C (5 bis 45) |
| `http://<IP>:8380/commands.php?wwmax=55` | Warmwasser Max auf 55 °C (10 bis 75) |
| `http://<IP>:8380/commands.php?modus=1` | Betriebsmodus Automatik |
| `http://<IP>:8380/live_data.json` | aktuelle Werte als JSON |

Befehle nur bei einer Änderung senden und nicht jede Minute, denn die Wärmepumpe speichert jeden Wert dauerhaft.

## Bitte beachten

- **Nur im Heimnetz verwenden.** Es gibt kein Passwort: Wer die Seite erreicht, kann die Heizung verstellen. Den Port nie
  im Router freigeben, von unterwegs ein VPN verwenden.
- **Nur ein Gerät darf abfragen.** Läuft schon ein anderes Programm an der Schnittstelle, dort zuerst abschalten.
- **Keine Gewähr.** Getestet an einer einzigen Anlage. COP, Wärmemenge und Durchfluss sind berechnete Näherungswerte.
- Privates Projekt, kein Produkt von Heliotherm.

## Lizenz

Freeware: kostenlos nutzen ist erlaubt, verkaufen und an anderer Stelle veröffentlichen nicht. Einzelheiten in der
[LICENSE](LICENSE).
