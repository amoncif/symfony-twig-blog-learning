#!/usr/bin/env bash

set -euo pipefail

echo "== Etat disque avant =="
df -h
echo

echo "== Etat memoire avant =="
free -h
echo

echo "== Nettoyage paquets =="
sudo apt-get autoremove -y
sudo apt-get autoclean -y
echo

echo "== Nettoyage Docker =="
docker container prune -f || true
docker image prune -af --filter "until=168h" || true
docker builder prune -af --filter "until=168h" || true
docker network prune -f || true
echo

echo "== Rotation journaux systemd =="
sudo journalctl --vacuum-time=14d || true
echo

echo "== Occupation Docker =="
docker system df || true
echo

echo "== Etat disque apres =="
df -h
echo

echo "== Etat memoire apres =="
free -h
echo

echo "Maintenance VPS terminee."
