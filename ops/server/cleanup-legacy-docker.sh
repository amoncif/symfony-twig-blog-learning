#!/usr/bin/env bash

set -euo pipefail

containers=(
    lemoncef-proxy
    portfolio-api
    portfolio-front
    lemoncef-gitlab
    lemoncef-db
    lemoncef-pgadmin
    portfolio-dozzle
    portfolio-deployer
    wp-client1
    wp-client2
    wp-client3
    gitea
    portfolio-db-backup
    portfolio-db
    portfolio-uptime-kuma
    wp-client1-db
    wp-client2-db
    wp-client3-db
    gitea-db
)

for container in "${containers[@]}"; do
    if docker ps -a --format '{{.Names}}' | grep -qx "${container}"; then
        docker rm -f "${container}"
    fi
done

for volume in $(docker volume ls --format '{{.Name}}' | grep -E '(^|_)postgres_data$|(^|_)pgadmin_data$' || true); do
    docker volume rm -f "${volume}" || true
done
