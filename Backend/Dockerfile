FROM ubuntu:22.04

ENV DEBIAN_FRONTEND=noninteractive

RUN apt update && apt install -y \
    apache2 \
    php \
    php-mysql \
    mariadb-server \
    && rm -rf /var/lib/apt/lists/*

# Remove Apache default page
RUN rm -f /var/www/html/index.html

# Copy app files
COPY html/ /var/www/html/

# Copy DB init script
COPY init.sql /init.sql

# Permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

EXPOSE 80

# Start DB, initialize it, then start Apache
CMD service mariadb start \
    && mysql < /init.sql \
    && apachectl -D FOREGROUND
