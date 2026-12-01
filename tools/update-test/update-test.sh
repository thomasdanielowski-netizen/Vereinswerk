#!/usr/bin/env bash
# Update-Test (Paket 8-1, A43.28, A46.34 – automatisierter Teil, emuliert auf SQLite):
# Eine Vereinswebseite mit einer älteren Version wird auf die aktuelle Version gebracht, so wie
# ein Verein es tut: Theme und Plugin als ZIP hochladen und „Ersetzen“ wählen. Es gibt keinen
# eigenen Migrationsmechanismus; geprüft wird, dass alle Daten erhalten und lesbar bleiben.
#
#   1. Frische Installation mit Theme und Core der alten Version (ZIP).
#   2. Daten anlegen (daten.php), Zustand festhalten (zustand.php).
#   3. Startseite, Verwaltung und Editor aufrufen.
#   4. Theme und Plugin durch die neuen ZIPs ersetzen (WP-CLI --force = Upload „Ersetzen“).
#   5. Seiten erneut aufrufen; kein Eintrag im PHP-Fehlerprotokoll.
#   6. Zustand vergleichen (vergleich.py).
#
# Aufruf: tools/update-test/update-test.sh <alter Ordner> <neuer Ordner>
#   Jeder Ordner enthält wir-mittendrin-<v>.zip und wir-mittendrin-core-<v>.zip.
# Voraussetzung: einmal `npm run env:start` (lädt WordPress, SQLite-Integration und WP-CLI).
# Ergebnis: test-results/update-test/<alt>-<neu>/
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
HERE="$ROOT/tools/update-test"
CACHE="$ROOT/.local/cache"
DIR="$ROOT/.local/update-test"
PORT="${WIR_MITTENDRIN_UPDATE_PORT:-8892}"
URL="http://localhost:$PORT"
WP_VERSION="${WIR_MITTENDRIN_WP_VERSION:-7.1.5}"
zip_of() { ls -v "$1"/"$2"-[0-9]*.zip | tail -1; }
OLD_THEME="$(zip_of "$1" wir-mittendrin)"
OLD_CORE="$(zip_of "$1" wir-mittendrin-core)"
NEW_THEME="$(zip_of "$2" wir-mittendrin)"
NEW_CORE="$(zip_of "$2" wir-mittendrin-core)"
version() { basename "$1" .zip | sed 's/.*-//'; }
FROM="$(version "$OLD_THEME")"
TO="$(version "$NEW_THEME")"
REPORT="$ROOT/test-results/update-test/$(basename "$1")-$(basename "$2")"
ROOTFLAG=""
[ "$(id -u)" = "0" ] && ROOTFLAG="--allow-root"
wp() { php "$CACHE/wp-cli.phar" $ROOTFLAG --path="$DIR/wordpress" --url="$URL" "$@"; }

echo "== Update-Test $FROM ($(basename "$1")) → $TO ($(basename "$2"))"
rm -rf "$DIR" "$REPORT" && mkdir -p "$DIR/db" "$REPORT"
unzip -q "$CACHE/wordpress-$WP_VERSION.zip" -d "$DIR"
unzip -q "$CACHE/sqlite-database-integration.zip" -d "$DIR/wordpress/wp-content/plugins"
sed -e "s#{SQLITE_IMPLEMENTATION_FOLDER_PATH}#$DIR/wordpress/wp-content/plugins/sqlite-database-integration#" \
	-e "s#{SQLITE_PLUGIN}#sqlite-database-integration/load.php#" \
	"$DIR/wordpress/wp-content/plugins/sqlite-database-integration/db.copy" > "$DIR/wordpress/wp-content/db.php"
cp "$ROOT/tools/local-env/router.php" "$DIR/router.php"
wp config create --dbname=x --dbuser=x --skip-check --extra-php > /dev/null <<'PHP'
define( 'DB_DIR', __DIR__ . '/../db/' );
define( 'DB_FILE', 'update.sqlite' );
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', __DIR__ . '/../debug.log' );
define( 'WP_DEBUG_DISPLAY', false );
define( 'AUTOMATIC_UPDATER_DISABLED', true );
PHP
wp core install --title=Updatetest --admin_user=admin --admin_password=password --admin_email=admin@example.org --skip-email > /dev/null
wp rewrite structure '/%postname%/' > /dev/null
wp theme install "$OLD_THEME" --activate > /dev/null
wp plugin install "$OLD_CORE" --activate > /dev/null
echo "Installiert: Theme $(wp theme get wir-mittendrin --field=version), Core $(wp plugin get wir-mittendrin-core --field=version)"

php -S "localhost:$PORT" -t "$DIR/wordpress" "$DIR/router.php" > "$DIR/server.log" 2>&1 &
SERVER=$!
trap 'kill $SERVER 2>/dev/null || true' EXIT
for _ in $(seq 1 50); do curl -fs -o /dev/null "$URL/wp-login.php" && break; sleep 0.2; done

wp --user=admin eval-file "$HERE/daten.php"
wp --user=admin eval-file "$HERE/zustand.php" > "$REPORT/vorher.json"

# Seiten aufrufen: Startseite, Projekt, Termine, Verwaltung, Cockpit, Editor (angemeldet).
besuchen() {
	local jar="$DIR/cookies.txt" fail=0
	rm -f "$jar"
	curl -fs -c "$jar" -o /dev/null "$URL/wp-login.php"
	curl -fs -b "$jar" -c "$jar" -o /dev/null --data-urlencode log=admin --data-urlencode pwd=password \
		--data-urlencode testcookie=1 --data-urlencode "redirect_to=$URL/wp-admin/" "$URL/wp-login.php"
	local page project
	page="$(wp post list --post_type=page --name=unser-sommerfest --field=ID)"
	project="$(wp post list --post_type=vw_project --posts_per_page=1 --field=ID)"
	for path in "/" "/?p=$project" "/?page_id=$page" "/?s=Garten" "/gibt-es-nicht/" \
		"/wp-admin/" "/wp-admin/admin.php?page=wir-mittendrin" "/wp-admin/post.php?post=$page&action=edit" \
		"/wp-admin/edit.php?post_type=vw_project" "/wp-admin/site-editor.php"; do
		code="$(curl -sL -b "$jar" -o "$REPORT/seite.html" -w '%{http_code}' "$URL$path")"
		if [ "$code" != "200" ] && ! { [ "$path" = "/gibt-es-nicht/" ] && [ "$code" = "404" ]; }; then
			echo "✗ $path: HTTP $code"; fail=1
		elif grep -q "Fatal error\|kritischer Fehler\|critical error" "$REPORT/seite.html"; then
			echo "✗ $path: Fehlermeldung in der Seite"; fail=1
		fi
	done
	rm -f "$REPORT/seite.html"
	return $fail
}
status=0
besuchen || status=1

echo "== Ersetzen durch $TO (wie Upload „Ersetzen“)"
wp theme install "$NEW_THEME" --force > /dev/null
wp plugin install "$NEW_CORE" --force > /dev/null
echo "Installiert: Theme $(wp theme get wir-mittendrin --field=version), Core $(wp plugin get wir-mittendrin-core --field=version)"
besuchen || status=1
wp --user=admin eval-file "$HERE/zustand.php" > "$REPORT/nachher.json"

python3 "$HERE/vergleich.py" "$REPORT/vorher.json" "$REPORT/nachher.json" | tee "$REPORT/vergleich.txt" || status=1

echo "== PHP-Fehlerprotokoll"
if [ -s "$DIR/debug.log" ]; then cp "$DIR/debug.log" "$REPORT/debug.log"; cat "$DIR/debug.log"; status=1; else echo "keine Einträge"; fi
[ $status -eq 0 ] && echo "✓ Update $FROM → $TO: Daten erhalten, Seiten ohne Fehler" || echo "✗ Update $FROM → $TO fehlgeschlagen"
exit $status
