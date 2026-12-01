#!/usr/bin/env bash
# Testinstallation für die Bildschirmfotos der Handbücher (docs/anwender/).
#
# Frische WordPress-Installation (SQLite) mit Theme und Plugin aus dem Repository, deutscher
# Oberfläche und der Demo-Webseite „Tradition“ (eigene CC0-Inhalte, keine Vereinsdaten).
# Keine Test-Hilfsplugins, damit die Bilder aussehen wie bei einer echten Installation.
#
# Voraussetzung: node tools/local-env/local-env.mjs setup (Cache mit WordPress, SQLite, WP-CLI
# und den deutschen Sprachdateien in .local/wordpress/wp-content/languages).
# Aufruf: tools/handbuch/umgebung.sh   (startet den Server im Hintergrund, PID in .local/handbuch/server.pid)
#         tools/handbuch/umgebung.sh stop
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
CACHE="$ROOT/.local/cache"
DIR="$ROOT/.local/handbuch"
PORT="${WIR_MITTENDRIN_HANDBUCH_PORT:-8894}"
URL="http://localhost:$PORT"
WP_VERSION="${WIR_MITTENDRIN_WP_VERSION:-7.1.5}"
ROOTFLAG=""
[ "$(id -u)" = "0" ] && ROOTFLAG="--allow-root"
wp() { php "$CACHE/wp-cli.phar" $ROOTFLAG --path="$DIR/wordpress" --url="$URL" "$@"; }

if [ -f "$DIR/server.pid" ]; then
	kill "$(cat "$DIR/server.pid")" 2>/dev/null || true
	rm -f "$DIR/server.pid"
fi
[ "${1:-}" = "stop" ] && exit 0

rm -rf "$DIR" && mkdir -p "$DIR/db"
unzip -q "$CACHE/wordpress-$WP_VERSION.zip" -d "$DIR"
unzip -q "$CACHE/sqlite-database-integration.zip" -d "$DIR/wordpress/wp-content/plugins"
sed -e "s#{SQLITE_IMPLEMENTATION_FOLDER_PATH}#$DIR/wordpress/wp-content/plugins/sqlite-database-integration#" \
	-e "s#{SQLITE_PLUGIN}#sqlite-database-integration/load.php#" \
	"$DIR/wordpress/wp-content/plugins/sqlite-database-integration/db.copy" > "$DIR/wordpress/wp-content/db.php"
ln -s "$ROOT/themes/wir-mittendrin" "$DIR/wordpress/wp-content/themes/wir-mittendrin"
ln -s "$ROOT/plugins/wir-mittendrin-core" "$DIR/wordpress/wp-content/plugins/wir-mittendrin-core"
# Deutsche Sprachdateien aus der Entwicklungsumgebung (kein Download nötig).
if [ -d "$ROOT/.local/wordpress/wp-content/languages" ]; then
	cp -r "$ROOT/.local/wordpress/wp-content/languages" "$DIR/wordpress/wp-content/languages"
fi
cp "$ROOT/tools/local-env/router.php" "$DIR/router.php"
wp config create --dbname=x --dbuser=x --skip-check --extra-php > /dev/null <<'PHP'
define( 'DB_DIR', __DIR__ . '/../db/' );
define( 'DB_FILE', 'handbuch.sqlite' );
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', __DIR__ . '/../debug.log' );
define( 'WP_DEBUG_DISPLAY', false );
define( 'AUTOMATIC_UPDATER_DISABLED', true );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
PHP
wp core install --title="Mein Verein" --admin_user=admin --admin_password=password --admin_email=admin@example.org --skip-email > /dev/null
wp site switch-language de_DE > /dev/null 2>&1 || true
wp user update admin --locale=de_DE --display_name="Vorstand" --first_name="Vorstand" > /dev/null
wp rewrite structure '/%postname%/' > /dev/null
# Deutsche Datums- und Zeitformate, Zeitzone; WordPress-Beispielinhalte (englisch) entfernen.
wp option update date_format 'j. F Y' > /dev/null
wp option update time_format 'H:i' > /dev/null
wp option update timezone_string 'Europe/Berlin' > /dev/null
wp post delete $(wp post list --post_type=post,page --format=ids) --force > /dev/null 2>&1 || true
wp comment delete $(wp comment list --format=ids) --force > /dev/null 2>&1 || true
wp term update category 1 --name=Allgemein --slug=allgemein > /dev/null
wp theme activate wir-mittendrin > /dev/null
wp plugin activate wir-mittendrin-core > /dev/null
wp plugin delete akismet hello > /dev/null 2>&1 || true

PHP_CLI_SERVER_WORKERS=4 php -S "localhost:$PORT" -t "$DIR/wordpress" "$DIR/router.php" > "$DIR/server.log" 2>&1 &
echo $! > "$DIR/server.pid"
for _ in $(seq 1 50); do curl -fs -o /dev/null "$URL/wp-login.php" && break; sleep 0.2; done
echo "Handbuch-Testinstallation läuft: $URL (admin / password)"
