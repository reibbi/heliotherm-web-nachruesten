FROM php:8.4-apache

# ping: "Kommunikation testen", sockets: UDP Datenversand
RUN apt-get update \
    && apt-get install -y --no-install-recommends iputils-ping \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install sockets \
    && ln -sf /usr/local/bin/php /usr/bin/php \
    && sed -ri 's#/var/www/html#/daten#g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's#<Directory /var/www/>#<Directory /daten/>#' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && printf 'date.timezone=Europe/Berlin\nexpose_php=Off\ndisplay_errors=Off\nlog_errors=On\npost_max_size=64M\n' > /usr/local/etc/php/conf.d/heliotherm.ini

COPY programm/ /programm/
COPY docker/start.sh /usr/local/bin/start.sh
RUN chmod 755 /usr/local/bin/start.sh

WORKDIR /daten
VOLUME /daten
EXPOSE 80

HEALTHCHECK --interval=60s --timeout=10s --start-period=20s \
    CMD php -r 'exit(@file_get_contents("http://127.0.0.1/verbindung.php") === false ? 1 : 0);'

ENTRYPOINT ["start.sh"]
CMD ["apache2-foreground"]
