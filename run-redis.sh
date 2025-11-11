#!/usr/bin/env bash
set -euo pipefail

PATTERNS=("dm.*" "salon.*" "presence.*")

while true; do
  echo "[BRIDGE] Lancement: php artisan bridge:sub ${PATTERNS[*]}"
  docker compose exec app php artisan bridge:sub dm.* salon.*

  echo "[BRIDGE] Vérification de Redis..."

  # Si redis-cli est dispo, on ping avant de lancer artisan
  if command -v redis-cli >/dev/null 2>&1; then
    if redis-cli -h 127.0.0.1 -p 6379 PING >/dev/null 2>&1; then
      echo "[BRIDGE] Redis OK ✅"
    else
      echo "[BRIDGE] Redis injoignable ❌ - nouvel essai dans 5s..."
      sleep 5
      continue
    fi
  else
    echo "[BRIDGE] redis-cli introuvable, on tente quand même php artisan..."
  fi

  echo "[BRIDGE] Lancement: php artisan bridge:sub ${PATTERNS[*]}"
  docker compose exec app php artisan bridge:sub dm.* salon.*
  EXIT_CODE=$?

  echo "[BRIDGE] bridge:sub terminé avec le code ${EXIT_CODE}"
  echo "[BRIDGE] Redémarrage dans 3s..."
  sleep 3
done
