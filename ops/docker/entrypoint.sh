#!/usr/bin/env sh

set -eu

mkdir -p var public/uploads public/uploads/branding
touch var/data_prod.db
chown -R www-data:www-data var public/uploads

MAIL_DOMAIN="${APP_DOMAIN:-lemoncef.fr}"

configure_postfix() {
    postconf -e "myhostname = ${MAIL_DOMAIN}"
    postconf -e "myorigin = ${MAIL_DOMAIN}"
    postconf -e "inet_interfaces = loopback-only"
    postconf -e "inet_protocols = all"
    postconf -e "mynetworks = 127.0.0.0/8 [::1]/128"
    postconf -e "smtp_tls_security_level = may"
    postconf -e "smtp_tls_CAfile = /etc/ssl/certs/ca-certificates.crt"
    postconf -e "smtp_tls_loglevel = 1"

    if [ -n "${POSTFIX_RELAYHOST:-}" ]; then
        postconf -e "relayhost = ${POSTFIX_RELAYHOST}"
        postconf -e "smtp_sasl_auth_enable = yes"
        postconf -e "smtp_sasl_password_maps = hash:/etc/postfix/sasl_passwd"
        postconf -e "smtp_sasl_security_options = noanonymous"
        postconf -e "smtp_tls_security_level = encrypt"

        if [ -n "${POSTFIX_RELAY_USER:-}" ] && [ -n "${POSTFIX_RELAY_PASSWORD:-}" ]; then
            printf '%s %s:%s\n' "${POSTFIX_RELAYHOST}" "${POSTFIX_RELAY_USER}" "${POSTFIX_RELAY_PASSWORD}" > /etc/postfix/sasl_passwd
            postmap /etc/postfix/sasl_passwd
            chmod 0600 /etc/postfix/sasl_passwd /etc/postfix/sasl_passwd.db
        fi
    fi

    postfix start
}

DEFAULT_UPLOADS_DIR="/var/www/html/resources/default-uploads"

if [ -d "${DEFAULT_UPLOADS_DIR}" ]; then
    find "${DEFAULT_UPLOADS_DIR}" -type f | while read -r source_file; do
        relative_path="${source_file#${DEFAULT_UPLOADS_DIR}/}"
        target_file="/var/www/html/public/uploads/${relative_path}"

        mkdir -p "$(dirname "${target_file}")"

        if [ ! -f "${target_file}" ]; then
            cp "${source_file}" "${target_file}"
        fi
    done
fi

chown -R www-data:www-data public/uploads

configure_postfix

php bin/console doctrine:migrations:migrate --no-interaction --env=prod
php bin/console app:homepage:bootstrap --env=prod
php bin/console cache:clear --env=prod
php bin/console cache:warmup --env=prod

exec apache2-foreground
