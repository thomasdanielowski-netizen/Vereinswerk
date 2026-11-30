#!/usr/bin/env bash
# Installiert die gebauten ZIP-Pakete in eine frische WordPress-Instanz (SQLite) und
# führt Theme Check und Plugin Check aus (T-E2E-ZIP-INSTALL, T-MAN-THEME-CHECK).
# Voraussetzung: `npm run zip` und einmal `npm run env:start` (lädt WordPress, Prüf-Plugins, WP-CLI).
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
CACHE="$ROOT/.local/cache"
DIR="$ROOT/.local/package-check"
REPORT="$ROOT/test-results/package-check"
WP_VERSION="${WIR_MITTENDRIN_WP_VERSION:-7.1.5}"
# Neueste Version (lokal können ältere Pakete in dist/ liegen).
THEME_ZIP="$(ls -v "$ROOT"/dist/wir-mittendrin-[0-9]*.zip | tail -1)"
PLUGIN_ZIP="$(ls -v "$ROOT"/dist/wir-mittendrin-core-[0-9]*.zip | tail -1)"
ROOTFLAG=""
[ "$(id -u)" = "0" ] && ROOTFLAG="--allow-root"
wp() { php "$CACHE/wp-cli.phar" $ROOTFLAG --path="$DIR/wordpress" "$@"; }

rm -rf "$DIR" && mkdir -p "$DIR/db" "$REPORT"
unzip -q "$CACHE/wordpress-$WP_VERSION.zip" -d "$DIR"
for p in sqlite-database-integration theme-check plugin-check; do
	unzip -q "$CACHE/$p.zip" -d "$DIR/wordpress/wp-content/plugins"
done
sed -e "s#{SQLITE_IMPLEMENTATION_FOLDER_PATH}#$DIR/wordpress/wp-content/plugins/sqlite-database-integration#" \
	-e "s#{SQLITE_PLUGIN}#sqlite-database-integration/load.php#" \
	"$DIR/wordpress/wp-content/plugins/sqlite-database-integration/db.copy" > "$DIR/wordpress/wp-content/db.php"
wp config create --dbname=x --dbuser=x --skip-check --extra-php > /dev/null <<'PHP'
define( 'DB_DIR', __DIR__ . '/../db/' );
define( 'DB_FILE', 'check.sqlite' );
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', __DIR__ . '/../debug.log' );
define( 'WP_DEBUG_DISPLAY', false );
PHP
wp core install --url=http://localhost:8890 --title=Paketpruefung --admin_user=admin --admin_password=password --admin_email=admin@example.org --skip-email > /dev/null
wp theme install "$THEME_ZIP" --activate
wp plugin install "$PLUGIN_ZIP" --activate
wp plugin activate theme-check plugin-check > /dev/null

echo "=== Theme Check ($(basename "$THEME_ZIP"))"
wp theme-check run wir-mittendrin | tee "$REPORT/theme-check.txt" || true
echo "=== Plugin Check ($(basename "$PLUGIN_ZIP"))"
wp plugin check wir-mittendrin-core --format=csv | tee "$REPORT/plugin-check.csv" || true

echo "=== PHP-Fehlerprotokoll"
if [ -s "$DIR/debug.log" ]; then cat "$DIR/debug.log"; exit 1; else echo "keine Einträge"; fi

# Einzige zugelassene Meldung: der Header „Update URI“. Er ist für Pakete außerhalb von
# wordpress.org gedacht – genau unser Vertriebsweg (ADR-004, Freigabe 10, A03.01/A03.28).
# Alle anderen Pflichtverstöße und Fehler brechen ab.
UPDATE_URI_THEME='^REQUIRED[[:space:]]+Update URI: is found from your style.css header'
UPDATE_URI_PLUGIN=',ERROR,plugin_updater_detected,.*Use of the Update URI header'
if grep "^REQUIRED" "$REPORT/theme-check.txt" | grep -Evq "$UPDATE_URI_THEME"; then
	echo "✗ Theme Check meldet Pflichtverstöße."; exit 1
fi
if grep ",ERROR," "$REPORT/plugin-check.csv" | grep -Evq "$UPDATE_URI_PLUGIN"; then
	echo "✗ Plugin Check meldet Fehler."; exit 1
fi
grep -Eq "$UPDATE_URI_THEME" "$REPORT/theme-check.txt" && echo "ℹ Zugelassen: Theme Check meldet „Update URI“ (ADR-004, Freigabe 10)."
grep -Eq "$UPDATE_URI_PLUGIN" "$REPORT/plugin-check.csv" && echo "ℹ Zugelassen: Plugin Check meldet „Update URI“ (ADR-004, Freigabe 10)."
echo "✓ Pakete installiert; Theme Check ohne Pflichtverstöße, Plugin Check ohne Fehler (außer der zugelassenen Meldung zu „Update URI“)."
