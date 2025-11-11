#!/usr/bin/env bash
set -euo pipefail

PATTERNS=("dm.*" "salon.*" "presence.*")

while true; do
  echo "[BRIDGE] Lancement: php artisan bridge:sub ${PATTERNS[*]}"
  docker compose exec app php artisan bridge:sub dm.* salon.*
  sleep 5
done
