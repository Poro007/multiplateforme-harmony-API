#!/usr/bin/env bash
set -euo pipefail

# Host et port Redis (configurables via variables d'env)
REDIS_HOST="${REDIS_HOST:-127.0.0.1}"
REDIS_PORT="${REDIS_PORT:-6379}"

PATTERNS=("dm.*" "salon.*" "presence.*")

while true; do
  echo "[BRIDGE] Vérification de Redis..."

  # Si redis-cli est dispo, on ping avant de lancer artisan
  if command -v redis-cli >/dev/null 2>&1; then
    if redis-cli -h "${REDIS_HOST}" -p "${REDIS_PORT}" PING >/dev/null 2>&1; then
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
  php artisan bridge:sub "${PATTERNS[@]}"
  EXIT_CODE=$?

  echo "[BRIDGE] bridge:sub terminé avec le code ${EXIT_CODE}"
  echo "[BRIDGE] Redémarrage dans 3s..."
  sleep 3
done
