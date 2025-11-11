#!/usr/bin/env bash
set -euo pipefail

PATTERNS=("dm.*" "salon.*" "presence.*")

while true; do
  echo "[BRIDGE] Lancement: php artisan bridge:sub ${PATTERNS[*]}"
  php artisan bridge:sub "${PATTERNS[@]}"
  sleep 5
done
