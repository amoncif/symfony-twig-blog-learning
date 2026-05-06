FROM composer:2 AS build

WORKDIR /app

COPY composer.json composer.lock symfony.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-scripts --no-progress

COPY . .

ENV APP_ENV=prod
ENV APP_DEBUG=0

RUN composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader --no-progress \
    && php bin/console asset-map:compile --env=prod \
    && rm -rf var/cache/*

FROM php:8.4-apache

ENV APP_ENV=prod
ENV APP_DEBUG=0
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
ARG DEBIAN_FRONTEND=noninteractive

RUN printf 'postfix postfix/mailname string lemoncef.fr\npostfix postfix/main_mailer_type string Internet Site\n' | debconf-set-selections
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        ca-certificates \
        curl \
        git \
        libicu-dev \
        libsasl2-modules \
        libsqlite3-dev \
        libzip-dev \
        postfix \
        sqlite3 \
        unzip \
    && docker-php-ext-install intl pdo_sqlite zip \
    && a2enmod rewrite headers expires remoteip \
    && rm -rf /var/lib/apt/lists/*

COPY ops/docker/apache/vhost.conf /etc/apache2/sites-available/000-default.conf
COPY ops/docker/entrypoint.sh /usr/local/bin/entrypoint
COPY --from=build /app /var/www/html

RUN chmod +x /usr/local/bin/entrypoint \
    && mkdir -p /var/www/html/var /var/www/html/public/uploads /var/www/html/public/uploads/branding \
    && chown -R www-data:www-data /var/www/html/var /var/www/html/public/uploads

WORKDIR /var/www/html

ENTRYPOINT ["/usr/local/bin/entrypoint"]
CMD ["apache2-foreground"]
