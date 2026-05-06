#!/usr/bin/env bash

set -euo pipefail

DOMAIN="${DOMAIN:-lemoncef.fr}"
WWW_DOMAIN="${WWW_DOMAIN:-www.${DOMAIN}}"
APP_PORT="${APP_PORT:-8095}"
CERTBOT_EMAIL="${CERTBOT_EMAIL:-admin@lemoncef.fr}"
SITE_NAME="${SITE_NAME:-lemoncef-symfony-portfolio}"
APACHE_CONF="/etc/apache2/sites-available/${SITE_NAME}.conf"
CERT_DIR="/etc/letsencrypt/live/${DOMAIN}"
CERT_FULLCHAIN="${CERT_DIR}/fullchain.pem"
CERT_PRIVKEY="${CERT_DIR}/privkey.pem"
SCRIPT_DIR="$(cd -- "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
MAINTENANCE_ROOT="${MAINTENANCE_ROOT:-/var/www/${SITE_NAME}-maintenance}"
MAINTENANCE_PAGE="${MAINTENANCE_PAGE:-${MAINTENANCE_ROOT}/maintenance.html}"
PROXY_ERROR_PAGE="${PROXY_ERROR_PAGE:-${MAINTENANCE_ROOT}/proxy-error.html}"
MAINTENANCE_FLAG="${MAINTENANCE_FLAG:-${MAINTENANCE_ROOT}/enabled}"

install_dependencies() {
    sudo apt-get update -y
    sudo apt-get install -y ca-certificates curl git apache2 certbot python3-certbot-apache docker-compose-plugin

    if ! command -v docker >/dev/null 2>&1; then
        sudo apt-get install -y docker.io
    fi

    sudo systemctl stop nginx || true
    sudo systemctl disable nginx || true
    sudo apt-get purge -y 'nginx*' || true
    sudo apt-get autoremove -y || true

    sudo a2enmod proxy proxy_http headers rewrite ssl
    sudo systemctl enable --now docker || true
    sudo systemctl enable apache2 || true
}

install_netdata() {
    if command -v netdata >/dev/null 2>&1; then
        sudo systemctl enable --now netdata || true

        return
    fi

    curl -fsSL https://get.netdata.cloud/kickstart.sh -o /tmp/netdata-kickstart.sh
    sudo env DISABLE_TELEMETRY=1 sh /tmp/netdata-kickstart.sh --release-channel stable --non-interactive
    rm -f /tmp/netdata-kickstart.sh
    sudo systemctl enable --now netdata || true
}

install_error_pages() {
    sudo mkdir -p "${MAINTENANCE_ROOT}"
    sudo cp "${SCRIPT_DIR}/maintenance.html" "${MAINTENANCE_PAGE}"
    sudo cp "${SCRIPT_DIR}/proxy-error.html" "${PROXY_ERROR_PAGE}"
    sudo chmod 644 "${MAINTENANCE_PAGE}"
    sudo chmod 644 "${PROXY_ERROR_PAGE}"
}

write_http_config() {
    sudo tee "${APACHE_CONF}" >/dev/null <<EOF
<VirtualHost *:80>
    ServerName ${DOMAIN}
    ServerAlias ${WWW_DOMAIN}

    Alias /maintenance.html ${MAINTENANCE_PAGE}
    Alias /proxy-error.html ${PROXY_ERROR_PAGE}
    <Directory ${MAINTENANCE_ROOT}>
        Options -Indexes
        AllowOverride None
        Require all granted
    </Directory>

    ProxyPass /maintenance.html !
    ProxyPass /proxy-error.html !
    ProxyPreserveHost On
    ProxyRequests Off
    RequestHeader set X-Forwarded-Proto "http"
    RequestHeader set X-Forwarded-Port "80"
    RequestHeader set X-Forwarded-Host "${DOMAIN}"
    ProxyPass / http://127.0.0.1:${APP_PORT}/ retry=0 timeout=30
    ProxyPassReverse / http://127.0.0.1:${APP_PORT}/
</VirtualHost>
EOF
}

write_https_config() {
    sudo tee "${APACHE_CONF}" >/dev/null <<EOF
<VirtualHost *:80>
    ServerName ${DOMAIN}
    ServerAlias ${WWW_DOMAIN}
    RewriteEngine On
    RewriteRule ^ https://${DOMAIN}%{REQUEST_URI} [L,R=301]
</VirtualHost>

<IfModule mod_ssl.c>
<VirtualHost *:443>
    ServerName ${DOMAIN}
    ServerAlias ${WWW_DOMAIN}

    Alias /maintenance.html ${MAINTENANCE_PAGE}
    Alias /proxy-error.html ${PROXY_ERROR_PAGE}
    <Directory ${MAINTENANCE_ROOT}>
        Options -Indexes
        AllowOverride None
        Require all granted
    </Directory>

    RewriteEngine On
    RewriteCond %{HTTP_HOST} ^www\. [NC]
    RewriteRule ^ https://${DOMAIN}%{REQUEST_URI} [L,R=301]
    RewriteCond %{REQUEST_URI} !^/maintenance\.html$ [NC]
    RewriteCond %{REQUEST_URI} !^/proxy-error\.html$ [NC]
    RewriteCond ${MAINTENANCE_FLAG} -f
    RewriteRule ^ - [R=503,L]

    ProxyPass /maintenance.html !
    ProxyPass /proxy-error.html !
    ProxyPreserveHost On
    ProxyRequests Off
    SSLProxyEngine Off
    ProxyErrorOverride On

    SSLEngine on
    SSLCertificateFile ${CERT_FULLCHAIN}
    SSLCertificateKeyFile ${CERT_PRIVKEY}

    Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-Frame-Options "DENY"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
    Header always set Permissions-Policy "camera=(), microphone=(), geolocation=()"
    Header always set Retry-After "120" "expr=%{REQUEST_STATUS} == 503"

    ErrorDocument 500 /proxy-error.html
    ErrorDocument 502 /proxy-error.html
    ErrorDocument 503 /maintenance.html
    ErrorDocument 504 /proxy-error.html

    RequestHeader set X-Forwarded-Proto "https"
    RequestHeader set X-Forwarded-Port "443"
    RequestHeader set X-Forwarded-Host "${DOMAIN}"
    ProxyPass / http://127.0.0.1:${APP_PORT}/ retry=0 timeout=30
    ProxyPassReverse / http://127.0.0.1:${APP_PORT}/
</VirtualHost>
</IfModule>
EOF
}

enable_config() {
    sudo a2dissite 000-default.conf >/dev/null 2>&1 || true
    sudo a2ensite "${SITE_NAME}.conf" >/dev/null
    sudo apache2ctl configtest

    if sudo systemctl is-active --quiet apache2; then
        sudo systemctl reload apache2
    else
        sudo systemctl start apache2
    fi
}

ensure_certificate() {
    if [[ -f "${CERT_FULLCHAIN}" && -f "${CERT_PRIVKEY}" ]] && sudo openssl x509 -in "${CERT_FULLCHAIN}" -text -noout | grep -q "DNS:${WWW_DOMAIN}"; then
        return
    fi

    sudo certbot --apache --non-interactive --agree-tos -m "${CERTBOT_EMAIL}" --cert-name "${DOMAIN}" -d "${DOMAIN}" -d "${WWW_DOMAIN}" --expand
}

configure_firewall() {
    sudo ufw allow 22/tcp || true
    sudo ufw allow 80/tcp || true
    sudo ufw allow 443/tcp || true
}

install_dependencies
install_netdata
install_error_pages
write_http_config
enable_config
ensure_certificate
write_https_config
enable_config
configure_firewall
