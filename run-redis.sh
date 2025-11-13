#!/usr/bin/env bash
while true; do
  # regarde les 10 dernières secondes de logs
  if docker compose logs --since 10s bridge 2>/dev/null \
     | grep -q "PubSub dropped: read error on connection to redis:6379"; then
    echo "[WATCH] Drop détecté → restart bridge"
    docker compose restart bridge
    # petit cooldown pour éviter le restart en boucle si plusieurs lignes arrivent
    sleep 8
  fi
  sleep 2
done
