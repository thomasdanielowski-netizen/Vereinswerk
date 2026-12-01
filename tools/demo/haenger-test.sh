#!/usr/bin/env bash
# Untersuchung des Demo-Hängers T-1 (Paket 8-1): eine eigene, frische Installation (SQLite) mit
# Theme und Plugin aus dem Repository, darauf N-mal der Demo-Test eines Sets mit Zeitmessung je
# Schritt. Die Ausgabe jedes Laufs liegt unter test-results/demo-haenger/lauf-<n>.log.
#
# Aufruf: tools/demo/haenger-test.sh [set] [anzahl]   (Standard: lebensfreude 10)
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
SET="${1:-lebensfreude}"
RUNS="${2:-10}"
CACHE="$ROOT/.local/cache"
DIR="$ROOT/.local/demo-haenger"
PORT=8893
URL="http://localhost:$PORT"
OUT="$ROOT/test-results/demo-haenger"
WP_VERSION="${WIR_MITTENDRIN_WP_VERSION:-7.1.5}"
ROOTFLAG=""
[ "$(id -u)" = "0" ] && ROOTFLAG="--allow-root"
wp() { php "$CACHE/wp-cli.phar" $ROOTFLAG --path="$DIR/wordpress" --url="$URL" "$@"; }

rm -rf "$DIR" "$OUT" && mkdir -p "$DIR/db" "$OUT"
unzip -q "$CACHE/wordpress-$WP_VERSION.zip" -d "$DIR"
unzip -q "$CACHE/sqlite-database-integration.zip" -d "$DIR/wordpress/wp-content/plugins"
sed -e "s#{SQLITE_IMPLEMENTATION_FOLDER_PATH}#$DIR/wordpress/wp-content/plugins/sqlite-database-integration#" \
	-e "s#{SQLITE_PLUGIN}#sqlite-database-integration/load.php#" \
	"$DIR/wordpress/wp-content/plugins/sqlite-database-integration/db.copy" > "$DIR/wordpress/wp-content/db.php"
ln -s "$ROOT/themes/wir-mittendrin" "$DIR/wordpress/wp-content/themes/wir-mittendrin"
ln -s "$ROOT/plugins/wir-mittendrin-core" "$DIR/wordpress/wp-content/plugins/wir-mittendrin-core"
cp "$ROOT/tools/local-env/router.php" "$DIR/router.php"
wp config create --dbname=x --dbuser=x --skip-check --extra-php > /dev/null <<'PHP'
define( 'DB_DIR', __DIR__ . '/../db/' );
define( 'DB_FILE', 'demo.sqlite' );
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', __DIR__ . '/../debug.log' );
define( 'WP_DEBUG_DISPLAY', false );
define( 'AUTOMATIC_UPDATER_DISABLED', true );
PHP
wp core install --title=Demotest --admin_user=admin --admin_password=password --admin_email=admin@example.org --skip-email > /dev/null
wp rewrite structure '/%postname%/' > /dev/null
wp theme activate wir-mittendrin > /dev/null
wp plugin activate wir-mittendrin-core > /dev/null
php -S "localhost:$PORT" -t "$DIR/wordpress" "$DIR/router.php" > "$DIR/server.log" 2>&1 &
SERVER=$!
trap 'kill $SERVER 2>/dev/null || true' EXIT
for _ in $(seq 1 50); do curl -fs -o /dev/null "$URL/wp-login.php" && break; sleep 0.2; done

status=0
for n in $(seq 1 "$RUNS"); do
	start=$(date +%s)
	if WP_BASE_URL="$URL" STORAGE_STATE_PATH="$OUT/admin.json" WM_DEMO_SETS="$SET" WM_DEMO_TIMING=1 \
		npx playwright test --config tests/visual/demo.config.js --trace off --reporter line > "$OUT/lauf-$n.log" 2>&1; then
		result=bestanden
	else
		result=fehlgeschlagen; status=1
	fi
	echo "Lauf $n: $result in $(( $(date +%s) - start )) s; längster Schritt: $(grep -h '^Dauer' "$OUT/lauf-$n.log" | sort -t' ' -k2 -n | tail -1)"
done
exit $status
