#!/bin/bash
# Startet Website und Abfrage. Programm und Messwerte liegen im selben Ordner /daten:
# bei jedem Start kommt das Programm neu aus dem Image, Einstellungen und Messwerte bleiben.
set -e

mkdir -p /daten/befehle
cp -r /programm/. /daten/
chown -R www-data:www-data /daten

# Abfrage zu jeder vollen Minute, als Benutzer der Website, damit beide dieselben Dateien schreiben duerfen
(
    while true; do
        sleep $((60 - $(date +%s) % 60))
        setpriv --reuid=www-data --regid=www-data --init-groups \
            timeout 55 php /daten/websocket_neu.php > /dev/null 2>&1 || true
    done
) &

exec docker-php-entrypoint "$@"
