FROM php:8.2-apache

# msmtp : permet à la fonction mail() de PHP d'envoyer les emails vers Mailpit
RUN apt-get update \
    && apt-get install -y --no-install-recommends msmtp msmtp-mta \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo pdo_mysql

# Autorise les fichiers .htaccess (protection des dossiers includes/, config/, storage/)
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

COPY php.ini /usr/local/etc/php/conf.d/escolarite.ini
COPY msmtprc /etc/msmtprc
RUN chmod 644 /etc/msmtprc
