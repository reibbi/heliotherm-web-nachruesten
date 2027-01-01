#!/bin/bash
# Prueft, ob eine frisch installierte Seite antwortet. Aufruf: pruefen.sh http://127.0.0.1:8380
set -euo pipefail
adresse="$1"

enthaelt()
{
    # Erst ganz laden: mit grep -q direkt dahinter bricht curl ab und der Test waere faelschlich rot
    text=$(curl -fsS -m 25 -b "sprache=${3:-de}" "$adresse/$1")
    grep -qF "$2" <<< "$text" || { echo "FEHLER: $1 enthaelt nicht: $2"; exit 1; }
    echo "ok: $1"
}

enthaelt "index.php" "Heliotherm Control"
enthaelt "index.php" "Heating curve" en
enthaelt "verbindung.php" '"pumpe_port":"4001"'
enthaelt "messen.php" '"bereit":false'
enthaelt "verlauf.php?kurven=1" '"kurven"'
enthaelt "verbindung.php" '"abfrage":"aus"'
enthaelt "sicherung.php" '"programm": "Heliotherm Web"'
enthaelt "manifest.json" "symbole/app-192.png"

erwarte_status()
{
    status=$(curl -s -m 10 -o /dev/null -w '%{http_code}' "$adresse/commands.php?hkrsoll=99")
    [ "$status" = "$1" ] || { echo "FEHLER: $2, Status $status statt $1"; exit 1; }
    echo "ok: $2"
}

schalte_abfrage()
{
    curl -fsS -m 10 -o /dev/null -H 'Content-Type: application/json' -d "{\"abfrage\":\"$1\"}" "$adresse/verbindung.php"
}

schalte_abfrage aus
erwarte_status 503 "Keine Befehle bei ausgeschalteter Abfrage"
schalte_abfrage an
erwarte_status 400 "Wert ausserhalb der Grenzen wird abgelehnt"
schalte_abfrage aus
