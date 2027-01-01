#!/usr/bin/env bash
#
# Build a portable, root-less staging stack for SecurityZone on Linux x86_64:
#
#   $SZ_ENV/php      static PHP 8.3 CLI (pdo_mysql, simplexml, dom, session ...)
#   $SZ_ENV/mariadb/ MariaDB 10.11 binaries, data in $SZ_ENV/data
#   database         loaded from scripts/staging/staging_schema.sql
#   app              served by PHP's built-in server through scripts/staging/router.php
#
# Usage:
#   scripts/staging/bootstrap_local.sh            # build (if needed) and start
#   SZ_PORT=8090 scripts/staging/bootstrap_local.sh
#   SZ_ADMIN_PASS=s3cret scripts/staging/bootstrap_local.sh   # only used on first build
#
# Environment:
#   SZ_ENV       where the stack lives            (default /tmp/szenv, ~1.5 GB)
#   SZ_PORT      web port for the app             (default 8088)
#   SZ_DB_PORT   MySQL port                       (default 3306 - the app's DSN has no port option)
#   SZ_DB_NAME   database name                    (default securityzone_staging)
#   SZ_ADMIN_PASS password for the seeded 'admin' user (default admin123)
#
# The script never touches a production database. It writes <app>/dbconfig.json
# for the local stack and backs up any existing one to dbconfig.json.bak first.
#
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
APP_ROOT="$(cd "$SCRIPT_DIR/../.." && pwd)"

SZ_ENV="${SZ_ENV:-/tmp/szenv}"
SZ_PORT="${SZ_PORT:-8088}"
SZ_DB_PORT="${SZ_DB_PORT:-3306}"
SZ_DB_NAME="${SZ_DB_NAME:-securityzone_staging}"
SZ_ADMIN_PASS="${SZ_ADMIN_PASS:-admin123}"

PHP_VERSION="8.3.32"
PHP_URL="https://dl.static-php.dev/static-php-cli/common/php-${PHP_VERSION}-cli-linux-x86_64.tar.gz"
MARIA_VERSION="10.11.6"
MARIA_URL="https://archive.mariadb.org/mariadb-${MARIA_VERSION}/bintar-linux-systemd-x86_64/mariadb-${MARIA_VERSION}-linux-systemd-x86_64.tar.gz"

log()  { printf '\033[1;34m[staging]\033[0m %s\n' "$*"; }
fail() { printf '\033[1;31m[staging] ERROR:\033[0m %s\n' "$*" >&2; exit 1; }

# start_detached <logfile> <command...>
# Runs a daemon in its own session so it is never a child of this script
# (otherwise a piped run of this script would wait for the database forever).
start_detached() {
  local log="$1"; shift
  if setsid --fork true 2>/dev/null; then
    setsid --fork "$@" > "$log" 2>&1 < /dev/null
  else
    nohup "$@" > "$log" 2>&1 < /dev/null &
    disown
  fi
}

[ "$(uname -m)" = "x86_64" ] || fail "this bootstrap only ships x86_64 binaries"
command -v curl >/dev/null    || fail "curl is required"
command -v tar >/dev/null     || fail "tar is required"

mkdir -p "$SZ_ENV"

# ---------------------------------------------------------------- 1. static PHP
if [ ! -x "$SZ_ENV/php" ]; then
  log "downloading static PHP ${PHP_VERSION} (~12 MB)"
  curl -sSL -o "$SZ_ENV/php.tar.gz" "$PHP_URL"
  tar -xzf "$SZ_ENV/php.tar.gz" -C "$SZ_ENV" && rm -f "$SZ_ENV/php.tar.gz"
fi
[ -x "$SZ_ENV/php" ] || fail "PHP binary missing after extraction"
PHP="$SZ_ENV/php"
log "PHP: $($PHP -v | head -1)"
$PHP -m | grep -qi pdo_mysql || fail "pdo_mysql extension missing"

# ---------------------------------------------------------------- 2. MariaDB
if [ ! -x "$SZ_ENV/mariadb/bin/mysqld" ]; then
  log "downloading MariaDB ${MARIA_VERSION} (~350 MB, one time)"
  curl -sSL -o "$SZ_ENV/mariadb.tar.gz" "$MARIA_URL"
  tar -xzf "$SZ_ENV/mariadb.tar.gz" -C "$SZ_ENV" && rm -f "$SZ_ENV/mariadb.tar.gz"
  mv "$SZ_ENV/mariadb-${MARIA_VERSION}-linux-systemd-x86_64" "$SZ_ENV/mariadb"
fi
[ -x "$SZ_ENV/mariadb/bin/mysqld" ] || fail "mysqld missing after extraction"

if [ ! -f "$SZ_ENV/data/mysql/user.frm" ] && [ ! -d "$SZ_ENV/data/mysql" ]; then
  log "initialising empty data directory"
  "$SZ_ENV/mariadb/scripts/mariadb-install-db" \
      --basedir="$SZ_ENV/mariadb" --datadir="$SZ_ENV/data" \
      --auth-root-authentication-method=normal --skip-test-db >/dev/null 2>&1
fi

# stop anything from a previous run, then start detached
pkill -f "$SZ_ENV/mariadb/bin/mysqld" 2>/dev/null || true
sleep 2
log "starting MariaDB on port ${SZ_DB_PORT}"
start_detached "$SZ_ENV/mysqld.log" "$SZ_ENV/mariadb/bin/mysqld" \
    --basedir="$SZ_ENV/mariadb" --datadir="$SZ_ENV/data" \
    --socket="$SZ_ENV/mysql.sock" --port="$SZ_DB_PORT" --bind-address=127.0.0.1

for i in $(seq 1 30); do
  if $PHP -r 'try { new PDO("mysql:host=127.0.0.1;port='"$SZ_DB_PORT"'","root",""); exit(0); } catch (Throwable $e) { exit(1); }' 2>/dev/null; then break; fi
  [ "$i" = 30 ] && { tail -5 "$SZ_ENV/mysqld.log" >&2 || true; fail "MariaDB did not start"; }
  sleep 1
done
log "MariaDB is up"

# ---------------------------------------------------------------- 3. database + schema
DB_DSN="mysql:host=127.0.0.1;port=${SZ_DB_PORT}"
if ! $PHP -r '$p=new PDO("'"$DB_DSN"'","root",""); exit($p->query("SHOW DATABASES LIKE \"'"$SZ_DB_NAME"'\"")->rowCount() ? 0 : 1);'; then
  log "creating database ${SZ_DB_NAME} and loading staging schema"
  ADMIN_HASH="$($PHP -r "echo password_hash('${SZ_ADMIN_PASS}', PASSWORD_DEFAULT);")"
  sed -e "s|__DB_NAME__|${SZ_DB_NAME}|g" -e "s|__ADMIN_HASH__|${ADMIN_HASH}|g" \
      "$SCRIPT_DIR/staging_schema.sql" > "$SZ_ENV/staging_schema.resolved.sql"
  $PHP -r '
    $pdo = new PDO($argv[1], "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    foreach (array_filter(array_map("trim", explode(";\n", file_get_contents($argv[2])))) as $stmt) { $pdo->exec($stmt); }
  ' "$DB_DSN" "$SZ_ENV/staging_schema.resolved.sql"
else
  log "database ${SZ_DB_NAME} already exists - keeping its data"
fi

# ---------------------------------------------------------------- 4. app config
CURRENT_DB="$(grep -oE '"dbname"[[:space:]]*:[[:space:]]*"[^"]*"' "$APP_ROOT/dbconfig.json" 2>/dev/null | sed -E 's/.*"([^"]*)"$/\1/' || true)"
if [ -f "$APP_ROOT/dbconfig.json" ] && [ "$CURRENT_DB" != "$SZ_DB_NAME" ]; then
  cp "$APP_ROOT/dbconfig.json" "$APP_ROOT/dbconfig.json.bak"
  log "existing dbconfig.json (dbname: ${CURRENT_DB:-unknown}) backed up to dbconfig.json.bak"
fi
cat > "$APP_ROOT/dbconfig.json" <<EOF
{
  "server": "127.0.0.1",
  "dbname": "${SZ_DB_NAME}",
  "user": "root",
  "pass": ""
}
EOF

# ---------------------------------------------------------------- 5. web server
pkill -f "php -d display_errors=1 -S 127.0.0.1:${SZ_PORT}" 2>/dev/null || true
sleep 1
log "starting web server on http://127.0.0.1:${SZ_PORT}"
start_detached "$SZ_ENV/php_server.log" "$PHP" -d display_errors=1 -d error_reporting=E_ALL \
    -S "127.0.0.1:${SZ_PORT}" -t "$APP_ROOT" "$SCRIPT_DIR/router.php"
sleep 2

code="$(curl -s --max-time 15 -o /dev/null -w '%{http_code}' "http://127.0.0.1:${SZ_PORT}/login/New" || true)"
[ "$code" = 200 ] || { tail -5 "$SZ_ENV/php_server.log" >&2 || true; fail "web server did not answer (HTTP $code)"; }

log "ready"
echo
echo "  App:        http://127.0.0.1:${SZ_PORT}/      login: admin / ${SZ_ADMIN_PASS}"
echo "  Health:     http://127.0.0.1:${SZ_PORT}/system_check.php"
echo "  Smoke test: scripts/staging/smoke_test.sh"
echo "  Stop:       pkill -f '$SZ_ENV/mariadb/bin/mysqld'; pkill -f 'php -d display_errors=1 -S'"
echo
