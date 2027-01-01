#!/bin/bash
# Prueft, ob eine frisch installierte Seite antwortet. Aufruf: pruefen.sh http://127.0.0.1:8380
set -euo pipefail
adresse="$1"

enthaelt()
{
    # Erst ganz laden: mit grep -q direkt dahinter bricht curl ab und der Test waere faelschlich rot
    text=$(curl -fsS -m 10 "$adresse/$1")
    grep -qF "$2" <<< "$text" || { echo "FEHLER: $1 enthaelt nicht: $2"; exit 1; }
    echo "ok: $1"
}

enthaelt "index.php" "Heliotherm Control"
enthaelt "verbindung.php" '"pumpe_port":"4001"'
enthaelt "messen.php" '"bereit":false'
enthaelt "verlauf.php?kurven=1" '"kurven"'
enthaelt "manifest.json" "symbole/app-192.png"

# Ein Wert ausserhalb der Grenzen muss abgelehnt werden
status=$(curl -s -m 10 -o /dev/null -w '%{http_code}' "$adresse/commands.php?hkrsoll=99")
[ "$status" = 400 ] || { echo "FEHLER: falscher Wert gibt $status statt 400"; exit 1; }
echo "ok: Grenzwerte"
