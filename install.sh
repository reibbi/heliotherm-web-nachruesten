#!/bin/bash
# Heliotherm Web ohne Docker installieren oder aktualisieren.
# Fuer Raspberry Pi OS, DietPi und Debian ab Version 12.
#
#   sudo bash install.sh              installieren oder auf die neueste Version aktualisieren
#   sudo PORT=8381 bash install.sh    anderer Port, sonst 8380
#   sudo bash install.sh entfernen    Programm abschalten, Einstellungen und Messwerte bleiben liegen
#
# Eine vorhandene Website wird nicht veraendert: eigener Ordner, eigener Port, eigener Benutzer.
set -euo pipefail
# Mit su statt sudo fehlen sonst die Befehle vom Webserver
export PATH="$PATH:/usr/sbin:/sbin"

PROJEKT="reibbi/heliotherm-web-nachruesten"
ORDNER="/opt/heliotherm-web"
BENUTZER="heliotherm"
APACHE_DATEI="/etc/apache2/sites-available/heliotherm-web.conf"
CRON_DATEI="/etc/cron.d/heliotherm-web"

abbruch()
{
    echo "Abbruch: $1" >&2
    exit 1
}

# In einem Container gibt es kein systemd, dort gehen die Dienste ueber service
dienst()
{
    if [ -d /run/systemd/system ]; then
        systemctl "$1" "$2"
    else
        service "$2" "$1"
    fi
}

[ "$(id -u)" = 0 ] || abbruch "Bitte mit sudo starten."
command -v apt-get > /dev/null || abbruch "Nur fuer Debian, Raspberry Pi OS und DietPi."

# START Entfernen
if [ "${1:-}" = "entfernen" ]; then
    rm -f "$CRON_DATEI"
    if [ -e "$APACHE_DATEI" ]; then
        a2dissite -q heliotherm-web > /dev/null
        rm -f "$APACHE_DATEI"
        dienst reload apache2
    fi
    for datei in /etc/php/*/fpm/pool.d/heliotherm-web.conf; do
        [ -e "$datei" ] || continue
        version=$(echo "$datei" | cut -d/ -f4)
        rm -f "$datei"
        # Ohne einen einzigen Pool startet php-fpm nicht, dann ist es auch nicht mehr noetig
        dienst restart "php$version-fpm" || true
    done
    echo "Abgeschaltet. Einstellungen und Messwerte liegen noch in $ORDNER."
    exit 0
fi
# ENDE Entfernen

# START Pruefen, bevor etwas veraendert wird
if [ -d "$ORDNER" ] && [ ! -e "$ORDNER/websocket_neu.php" ] && [ -n "$(ls -A "$ORDNER")" ]; then
    abbruch "$ORDNER gibt es schon und gehoert nicht zu diesem Programm."
fi

# Beim Aktualisieren bleibt der Port, der schon eingestellt ist
if [ -z "${PORT:-}" ] && [ -e "$APACHE_DATEI" ]; then
    PORT=$(sed -n 's/^Listen //p' "$APACHE_DATEI")
fi
PORT="${PORT:-8380}"
[[ "$PORT" =~ ^[1-9][0-9]{1,4}$ ]] && [ "$PORT" -le 65535 ] || abbruch "Port $PORT ist nicht gueltig."
if ! grep -qs "^Listen $PORT$" "$APACHE_DATEI" && (exec 3<> "/dev/tcp/127.0.0.1/$PORT") 2> /dev/null; then
    abbruch "Port $PORT ist schon belegt. Anderen waehlen, zum Beispiel: sudo PORT=8381 bash install.sh"
fi
# ENDE Pruefen

echo "== Pakete installieren"
export DEBIAN_FRONTEND=noninteractive
apt-get update -qq
apt-get install -y -qq --no-install-recommends apache2 php-cli php-fpm php-mbstring cron iputils-ping curl ca-certificates > /dev/null
PHP_VERSION=$(php -r 'echo PHP_MAJOR_VERSION . "." . PHP_MINOR_VERSION;')
php -r 'exit(PHP_VERSION_ID >= 80000 && extension_loaded("sockets") && extension_loaded("mbstring") ? 0 : 1);' \
    || abbruch "PHP $PHP_VERSION ist zu alt oder unvollstaendig. Noetig ist Debian 12 oder neuer."
[ -d "/etc/php/$PHP_VERSION/fpm/pool.d" ] || abbruch "php$PHP_VERSION-fpm fehlt."

# START Programm holen
TEMP=$(mktemp -d)
trap 'rm -rf "$TEMP"' EXIT
if [ -n "${QUELLE:-}" ]; then
    # Zum Testen: Ordner mit dem ausgepackten Projekt statt Download
    PROGRAMM="$QUELLE/programm"
    AUSGABE="aus $QUELLE"
else
    AUSGABE=$(curl -fsSL "https://api.github.com/repos/$PROJEKT/releases/latest" | sed -n 's/.*"tag_name": *"\([^"]*\)".*/\1/p')
    [ -n "$AUSGABE" ] || abbruch "Die neueste Version wurde auf GitHub nicht gefunden."
    echo "== Version $AUSGABE laden"
    curl -fsSL "https://github.com/$PROJEKT/archive/refs/tags/$AUSGABE.tar.gz" | tar -xz -C "$TEMP" --strip-components=1
    PROGRAMM="$TEMP/programm"
fi
[ -e "$PROGRAMM/websocket_neu.php" ] || abbruch "Das Programm ist unvollstaendig."
# ENDE Programm holen

echo "== Einrichten"
id "$BENUTZER" > /dev/null 2>&1 || useradd --system --home-dir "$ORDNER" --shell /usr/sbin/nologin "$BENUTZER"
mkdir -p "$ORDNER/befehle"
# Nur das Programm wird ersetzt, Einstellungen und Messwerte liegen in anderen Dateien
cp -r "$PROGRAMM/." "$ORDNER/"
chown -R "$BENUTZER:$BENUTZER" "$ORDNER"
chmod 755 "$ORDNER"

cat > "/etc/php/$PHP_VERSION/fpm/pool.d/heliotherm-web.conf" <<ENDE
[heliotherm-web]
user = $BENUTZER
group = $BENUTZER
listen = /run/php/heliotherm-web.sock
listen.owner = www-data
listen.group = www-data
pm = ondemand
pm.max_children = 6
php_admin_value[date.timezone] = Europe/Berlin
php_admin_value[post_max_size] = 64M
ENDE

cat > "$APACHE_DATEI" <<ENDE
Listen $PORT
<VirtualHost *:$PORT>
    DocumentRoot $ORDNER
    DirectoryIndex index.php
    <Directory $ORDNER>
        Options -Indexes
        AllowOverride None
        Require all granted
    </Directory>
    <FilesMatch "\.php$">
        SetHandler "proxy:unix:/run/php/heliotherm-web.sock|fcgi://localhost"
    </FilesMatch>
</VirtualHost>
ENDE

cat > "$CRON_DATEI" <<ENDE
# Waermepumpe jede Minute abfragen
* * * * * $BENUTZER timeout 55 /usr/bin/php $ORDNER/websocket_neu.php > /dev/null 2>&1
ENDE
chmod 644 "$CRON_DATEI"

a2enmod -q proxy_fcgi > /dev/null
a2ensite -q heliotherm-web > /dev/null
apache2ctl configtest 2> "$TEMP/apache.txt" || { cat "$TEMP/apache.txt" >&2; abbruch "Die Einstellungen vom Webserver stimmen nicht."; }
dienst restart "php$PHP_VERSION-fpm"
dienst restart apache2
dienst restart cron

curl -fs -o /dev/null --retry 5 --retry-connrefused --retry-delay 1 "http://127.0.0.1:$PORT/verbindung.php" \
    || abbruch "Die Seite antwortet nicht. Mehr dazu in /var/log/apache2/error.log"

IP=$(hostname -I 2> /dev/null | cut -d' ' -f1 || true)
echo
echo "Fertig ($AUSGABE). Im Browser oeffnen: http://${IP:-IP-des-Raspberry}:$PORT"
