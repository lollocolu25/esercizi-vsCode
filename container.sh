#!/usr/bin/env bash
set -euo pipefail

# Vai sempre nella cartella in cui sta questo script (quella del compose)
cd "$(dirname "$0")"

SERVICE="php-app"
PORT="${PORT:-8088}"   # default usato anche dal compose via ${PORT:-8088}

# Scegli il comando compose (docker compose v2 o docker-compose v1)
if docker compose version >/dev/null 2>&1; then
  COMPOSE_CMD="docker compose"
elif command -v docker-compose >/dev/null 2>&1; then
  COMPOSE_CMD="docker-compose"
else
  echo "Errore: né 'docker compose' né 'docker-compose' trovati." >&2
  exit 1
fi

case "${1:-}" in
  up|start)
    echo "Avvio stack (porta host: $PORT → container:80)..."
    PORT="$PORT" $COMPOSE_CMD up -d
    $COMPOSE_CMD ps
    ;;

  down|stop)
    echo "Arresto e rimozione container/rete..."
    $COMPOSE_CMD down
    ;;

  restart)
    echo "Restart del servizio $SERVICE..."
    $COMPOSE_CMD restart "$SERVICE"
    ;;

  logs)
    echo "Log del servizio $SERVICE (CTRL+C per uscire)..."
    $COMPOSE_CMD logs -f "$SERVICE"
    ;;

  ps|status)
    $COMPOSE_CMD ps
    ;;

  bash|sh)
    # apre una shell nel container (bash se disponibile, altrimenti sh)
    if ! $COMPOSE_CMD ps | grep -q "Up"; then
      echo "Il container non è in esecuzione. Avvio..."
      PORT="$PORT" $COMPOSE_CMD up -d
      sleep 1
    fi
    $COMPOSE_CMD exec "$SERVICE" bash || $COMPOSE_CMD exec "$SERVICE" sh
    ;;

  exec)
    # Esegui un comando arbitrario nel container: ./container.sh exec php -v
    shift || true
    if [ $# -eq 0 ]; then
      echo "Uso: $0 exec <comando...>" >&2
      exit 1
    fi
    $COMPOSE_CMD exec "$SERVICE" "$@"
    ;;

  pull)
    # Aggiorna l'immagine php:8.2-apache
    $COMPOSE_CMD pull "$SERVICE"
    ;;

  *)
    cat <<EOF
Uso: $0 {up|start|down|stop|restart|logs|ps|status|bash|sh|exec|pull}
Opzioni:
  PORT=8088   # cambia la porta esposta dall'host (default 8088)
Esempi:
  ./container.sh up
  PORT=8888 ./container.sh up
  ./container.sh bash
  ./container.sh exec php -l /var/www/html/index.php
  ./container.sh logs
  ./container.sh down
EOF
    exit 1
    ;;
esac
