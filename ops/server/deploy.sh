#!/usr/bin/env bash

set -euo pipefail

APP_ROOT="${APP_ROOT:-/srv/lemoncef-symfony-portfolio/app}"
SHARED_ROOT="${SHARED_ROOT:-/srv/lemoncef-symfony-portfolio/shared}"
REPOSITORY_URL="${REPOSITORY_URL:-https://github.com/amoncif/lemoncef-symfony-portfolio.git}"
BRANCH="${BRANCH:-main}"
COMPOSE_FILE="${COMPOSE_FILE:-docker-compose.prod.yml}"
DOCKER_ENV_FILE="${DOCKER_ENV_FILE:-${SHARED_ROOT}/docker.env}"
UPLOADS_DIR="${UPLOADS_DIR:-${SHARED_ROOT}/uploads}"
DATABASE_FILE="${DATABASE_FILE:-${SHARED_ROOT}/data_prod.db}"
UPTIME_KUMA_DATA_DIR="${UPTIME_KUMA_DATA_DIR:-${SHARED_ROOT}/uptime-kuma}"
APP_DOMAIN="${APP_DOMAIN:-lemoncef.fr}"
SITE_NAME="${SITE_NAME:-lemoncef-symfony-portfolio}"
MAINTENANCE_ROOT="${MAINTENANCE_ROOT:-/var/www/${SITE_NAME}-maintenance}"
MAINTENANCE_PAGE="${MAINTENANCE_PAGE:-${MAINTENANCE_ROOT}/maintenance.html}"
PROXY_ERROR_PAGE="${PROXY_ERROR_PAGE:-${MAINTENANCE_ROOT}/proxy-error.html}"
MAINTENANCE_FLAG="${MAINTENANCE_FLAG:-${MAINTENANCE_ROOT}/enabled}"

ensure_env_value() {
    local key="$1"
    local value="$2"

    if grep -q "^${key}=" "${DOCKER_ENV_FILE}"; then
        return
    fi

    printf '%s=%s\n' "${key}" "${value}" >> "${DOCKER_ENV_FILE}"
}

set_env_value() {
    local key="$1"
    local value="$2"

    if grep -q "^${key}=" "${DOCKER_ENV_FILE}"; then
        python3 - "${DOCKER_ENV_FILE}" "${key}" "${value}" <<'PY'
from pathlib import Path
import sys

env_file = Path(sys.argv[1])
key = sys.argv[2]
value = sys.argv[3]
lines = env_file.read_text().splitlines()
updated = [f"{key}={value}" if line.startswith(f"{key}=") else line for line in lines]
env_file.write_text("\n".join(updated) + "\n")
PY
        return
    fi

    printf '%s=%s\n' "${key}" "${value}" >> "${DOCKER_ENV_FILE}"
}

sudo mkdir -p "${APP_ROOT}" "${SHARED_ROOT}" "${UPLOADS_DIR}"/homepage "${UPLOADS_DIR}"/projects "${UPLOADS_DIR}"/testimonials "${UPLOADS_DIR}"/branding "${UPTIME_KUMA_DATA_DIR}"
sudo touch "${DATABASE_FILE}"
sudo chown -R "$(id -un)":www-data "${SHARED_ROOT}"
sudo mkdir -p "${MAINTENANCE_ROOT}"

if [[ "${SKIP_REPOSITORY_SYNC:-0}" != "1" ]]; then
    if [[ ! -d "${APP_ROOT}/.git" ]]; then
        git clone --branch "${BRANCH}" "${REPOSITORY_URL}" "${APP_ROOT}"
    fi

    git -C "${APP_ROOT}" config --global --add safe.directory "${APP_ROOT}"
    git -C "${APP_ROOT}" remote set-url origin "${REPOSITORY_URL}"
    git -C "${APP_ROOT}" fetch origin --prune
    git -C "${APP_ROOT}" checkout "${BRANCH}"
    git -C "${APP_ROOT}" reset --hard "origin/${BRANCH}"
fi

cd "${APP_ROOT}"

sudo cp "${APP_ROOT}/ops/server/maintenance.html" "${MAINTENANCE_PAGE}"
sudo cp "${APP_ROOT}/ops/server/proxy-error.html" "${PROXY_ERROR_PAGE}"
sudo chmod 644 "${MAINTENANCE_PAGE}"
sudo chmod 644 "${PROXY_ERROR_PAGE}"
sudo touch "${MAINTENANCE_FLAG}"

if [[ ! -f "${DOCKER_ENV_FILE}" ]]; then
    APP_SECRET_VALUE="$(openssl rand -hex 32)"
    APP_ADMIN_PASSWORD_VALUE="$(openssl rand -base64 30 | tr -dc 'A-Za-z0-9' | head -c 20)"

    cat > "${DOCKER_ENV_FILE}" <<EOF
APP_SECRET=${APP_SECRET_VALUE}
APP_DOMAIN=${APP_DOMAIN}
APP_ADMIN_EMAIL=admin@lemoncef.fr
APP_ADMIN_PASSWORD=${APP_ADMIN_PASSWORD_VALUE}
CONTACT_RECIPIENT_EMAIL=lemo.aissaoui@gmail.com
MAILER_FROM_EMAIL=contact@lemoncef.fr
MAILER_DSN=sendmail://default
UPLOADS_DIR=${UPLOADS_DIR}
DATABASE_FILE=${DATABASE_FILE}
UPTIME_KUMA_DATA_DIR=${UPTIME_KUMA_DATA_DIR}
EOF

    cat > "${SHARED_ROOT}/credentials.txt" <<EOF
Admin email: admin@lemoncef.fr
Admin password: ${APP_ADMIN_PASSWORD_VALUE}
EOF

    chmod 600 "${DOCKER_ENV_FILE}" "${SHARED_ROOT}/credentials.txt"
fi

ensure_env_value "APP_DOMAIN" "${APP_DOMAIN}"
ensure_env_value "CONTACT_RECIPIENT_EMAIL" "lemo.aissaoui@gmail.com"
ensure_env_value "MAILER_FROM_EMAIL" "contact@lemoncef.fr"
ensure_env_value "MAILER_DSN" "sendmail://default"
ensure_env_value "POSTFIX_RELAYHOST" ""
ensure_env_value "POSTFIX_RELAY_USER" ""
ensure_env_value "POSTFIX_RELAY_PASSWORD" ""
ensure_env_value "UPLOADS_DIR" "${UPLOADS_DIR}"
ensure_env_value "DATABASE_FILE" "${DATABASE_FILE}"
ensure_env_value "UPTIME_KUMA_DATA_DIR" "${UPTIME_KUMA_DATA_DIR}"

set_env_value "APP_DOMAIN" "${APP_DOMAIN}"
set_env_value "CONTACT_RECIPIENT_EMAIL" "${CONTACT_RECIPIENT_EMAIL:-lemo.aissaoui@gmail.com}"
set_env_value "MAILER_FROM_EMAIL" "${MAILER_FROM_EMAIL:-contact@lemoncef.fr}"
set_env_value "MAILER_DSN" "${MAILER_DSN:-sendmail://default}"
set_env_value "POSTFIX_RELAYHOST" "${POSTFIX_RELAYHOST:-}"
set_env_value "POSTFIX_RELAY_USER" "${POSTFIX_RELAY_USER:-}"
set_env_value "POSTFIX_RELAY_PASSWORD" "${POSTFIX_RELAY_PASSWORD:-}"
set_env_value "UPLOADS_DIR" "${UPLOADS_DIR}"
set_env_value "DATABASE_FILE" "${DATABASE_FILE}"
set_env_value "UPTIME_KUMA_DATA_DIR" "${UPTIME_KUMA_DATA_DIR}"

if [[ -n "${APP_ADMIN_EMAIL:-}" ]]; then
    set_env_value "APP_ADMIN_EMAIL" "${APP_ADMIN_EMAIL}"
fi

if [[ -n "${APP_ADMIN_PASSWORD:-}" ]]; then
    set_env_value "APP_ADMIN_PASSWORD" "${APP_ADMIN_PASSWORD}"
fi

bash ops/server/cleanup-legacy-docker.sh || true
docker compose --env-file "${DOCKER_ENV_FILE}" -f "${COMPOSE_FILE}" down --remove-orphans -v || true
docker compose --env-file "${DOCKER_ENV_FILE}" -f "${COMPOSE_FILE}" up -d --build

for attempt in $(seq 1 30); do
    if curl -fsS --max-time 5 http://127.0.0.1:8095/healthz >/dev/null; then
        sudo rm -f "${MAINTENANCE_FLAG}"
        break
    fi

    if [[ "${attempt}" -eq 30 ]]; then
        docker logs lemoncef-app --tail 200 || true
        echo "Application still unavailable. Maintenance page left enabled."
        exit 1
    fi

    sleep 2
done

docker compose --env-file "${DOCKER_ENV_FILE}" -f "${COMPOSE_FILE}" ps

echo "Deployment complete for ${APP_ROOT}"
