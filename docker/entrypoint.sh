#!/usr/bin/env bash
# =============================================================
# TimeTraq Dashboard — container entrypoint
# =============================================================
# Goals:
#   1. Sync the pristine source tree (/opt/app-source) into the
#      runtime directory (/public) on every container start so
#      that the named volume `web-public` mounted at /public is
#      refreshed when a new image version is deployed.
#   2. Preserve user-mutable directories (logs, cache, sessions,
#      uploads) and the bind-mounted application/.env file.
#   3. Make sure runtime dirs exist with correct ownership.
#   4. Exec the original CMD (php-fpm by default).
# =============================================================
set -euo pipefail

APP_HOME="${APP_HOME:-/public}"
APP_SOURCE="${APP_SOURCE:-/opt/app-source}"
RUN_USER="${RUN_USER:-www-data}"

# 1) Sync source tree, preserving runtime/user-managed paths.
if [ -d "${APP_SOURCE}" ]; then
    mkdir -p "${APP_HOME}"
    rsync -a --delete \
        --exclude='application/.env' \
        --exclude='application/logs/' \
        --exclude='application/cache/' \
        --exclude='ci_sessions/' \
        --exclude='files/tmp/' \
        "${APP_SOURCE}/" "${APP_HOME}/"
fi

# 2) Ensure runtime dirs exist with correct perms.
for d in \
    "${APP_HOME}/application/logs" \
    "${APP_HOME}/application/cache" \
    "${APP_HOME}/files/tmp" \
    "${APP_HOME}/ci_sessions"
do
    mkdir -p "${d}"
    chown -R "${RUN_USER}:${RUN_USER}" "${d}" 2>/dev/null || true
    chmod -R u+rwX,g+rwX "${d}" 2>/dev/null || true
done

# 3) Safety net: if no .env was bind-mounted, create an empty stub
#    so vlucas/phpdotenv doesn't blow up. Real values must come from
#    docker-compose env_file / bind-mount in deployment.
if [ ! -f "${APP_HOME}/application/.env" ]; then
    echo "# placeholder — bind-mount application/.env in compose" \
        > "${APP_HOME}/application/.env"
    chown "${RUN_USER}:${RUN_USER}" "${APP_HOME}/application/.env" 2>/dev/null || true
fi

# 4) Hand off to CMD.
exec "$@"
