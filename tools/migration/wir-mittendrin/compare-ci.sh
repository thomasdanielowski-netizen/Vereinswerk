#!/usr/bin/env bash
# Tradition-Vergleich (T-VIS-TRAD-COMPARE, Freigabe 21 Teil): eigene, frische Testinstallation
# (SQLite) mit Theme und Plugin aus dem Repository, Design Tradition, verglichen mit den
# gespeicherten Referenzaufnahmen aus Phase 1b – die Live-Seite wird nicht abgerufen.
#
# - mit --demo (CI): Tradition-Demo mit eigenen CC0-Inhalten; keine Vereinsinhalte nötig
#   (Entscheidung des Auftraggebers vom 01.12.2026).
# - ohne --demo (lokal, nur auf Anfrage des Auftraggebers): Importpaket „Wir mittendrin e. V.“ aus
#   den lokal erfassten Inhalten (.local/migration, nicht im Repository), Ergebnis in
#   docs/designs/abnahme/tradition-vergleich/.
#
# Voraussetzung: node tools/local-env/local-env.mjs setup (Cache mit WordPress, SQLite, WP-CLI).
# Aufruf: tools/migration/wir-mittendrin/compare-ci.sh [--demo] [--streng|--bekannte-schreiben]
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/../../.." && pwd)"
CACHE="$ROOT/.local/cache"
DIR="$ROOT/.local/compare-ci"
PORT=8892
URL="http://localhost:$PORT"
WP_VERSION="${WIR_MITTENDRIN_WP_VERSION:-7.1.5}"
ROOTFLAG=""
[ "$(id -u)" = "0" ] && ROOTFLAG="--allow-root"
wp() { php "$CACHE/wp-cli.phar" $ROOTFLAG --path="$DIR/wordpress" --url="$URL" "$@"; }

DEMO=0
for arg in "$@"; do [ "$arg" = "--demo" ] && DEMO=1; done
if [ "$DEMO" = 0 ]; then
	python3 "$ROOT/tools/migration/wir-mittendrin/build.py" > /dev/null
	IMPORT=$(ls -t "$ROOT"/dist/wir-mittendrin-import-wir-mittendrin-*.zip | head -1)
fi

rm -rf "$DIR" && mkdir -p "$DIR/db"
unzip -q "$CACHE/wordpress-$WP_VERSION.zip" -d "$DIR"
unzip -q "$CACHE/sqlite-database-integration.zip" -d "$DIR/wordpress/wp-content/plugins"
sed -e "s#{SQLITE_IMPLEMENTATION_FOLDER_PATH}#$DIR/wordpress/wp-content/plugins/sqlite-database-integration#" \
	-e "s#{SQLITE_PLUGIN}#sqlite-database-integration/load.php#" \
	"$DIR/wordpress/wp-content/plugins/sqlite-database-integration/db.copy" > "$DIR/wordpress/wp-content/db.php"
ln -s "$ROOT/themes/wir-mittendrin" "$DIR/wordpress/wp-content/themes/wir-mittendrin"
ln -s "$ROOT/plugins/wir-mittendrin-core" "$DIR/wordpress/wp-content/plugins/wir-mittendrin-core"
[ "$DEMO" = 0 ] && unzip -q "$IMPORT" -d "$DIR/wordpress/wp-content/plugins"
cp "$ROOT/tools/local-env/router.php" "$DIR/router.php"
wp config create --dbname=x --dbuser=x --skip-check --extra-php > /dev/null <<'PHP'
define( 'DB_DIR', __DIR__ . '/../db/' );
define( 'DB_FILE', 'compare.sqlite' );
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', __DIR__ . '/../debug.log' );
define( 'WP_DEBUG_DISPLAY', false );
define( 'AUTOMATIC_UPDATER_DISABLED', true );
PHP
wp core install --title=Vergleich --admin_user=admin --admin_password=password --admin_email=admin@example.org --skip-email > /dev/null
wp site switch-language de_DE > /dev/null 2>&1 || true
wp rewrite structure '/%postname%/' > /dev/null
wp theme activate wir-mittendrin > /dev/null
if [ "$DEMO" = 1 ]; then
	wp plugin activate wir-mittendrin-core > /dev/null
	wp --user=admin eval '$r = WirMittendrin\Core\Demo\Importer::run( "tradition" ); if ( is_wp_error( $r ) ) { WP_CLI::error( $r->get_error_message() ); }' > /dev/null
else
	wp plugin activate wir-mittendrin-core wir-mittendrin-import-wir-mittendrin > /dev/null
	wp --user=admin eval 'wir_mittendrin_import_import();' > /dev/null
fi

php -S "localhost:$PORT" -t "$DIR/wordpress" "$DIR/router.php" > "$DIR/server.log" 2>&1 &
SERVER=$!
trap 'kill $SERVER 2>/dev/null || true' EXIT
for _ in $(seq 1 50); do curl -fs -o /dev/null "$URL/wp-login.php" && break; sleep 0.2; done

node "$ROOT/tools/migration/wir-mittendrin/compare.mjs" "$URL" "$@"
