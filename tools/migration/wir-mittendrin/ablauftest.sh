#!/bin/bash
# Ablauftest der Sprachfassungen (Importpaket 0.10.3.1) auf einer eigenen, frischen Testinstallation
# in .local/import-test (SQLite, WP-CLI aus .local/cache, siehe tools/local-env). Braucht in dist/:
# Theme und Core 0.10.3, Importpaket 0.10.3 und 0.10.3.1. Löscht die Datenbank dieser Testinstallation.
#
#   A: Import 0.10.3.1 → erneut, Fassung bearbeiten, entfernen, wieder importieren, übernehmen
#   B: Import 0.10.3 → Plugin 0.10.3.1 → „Sprachfassungen ergänzen“ → entfernen
#
# Aufruf: bash tools/migration/wir-mittendrin/ablauftest.sh
set -euo pipefail
R=$(cd "$(dirname "$0")/../../.." && pwd)
T=$R/.local/import-test
WP=(php "$R/.local/cache/wp-cli.phar" --path="$T/wordpress" --url=http://localhost:8891 --allow-root)
HERE=$R/tools/migration/wir-mittendrin

setup() {
	rm -f "$T/db/check.sqlite"
	"${WP[@]}" core install --title=Importtest --admin_user=admin --admin_password=password --admin_email=admin@example.org --skip-email >/dev/null
	"${WP[@]}" site switch-language de_DE >/dev/null 2>&1 || true
	for d in themes/wir-mittendrin plugins/wir-mittendrin-core plugins/wir-mittendrin-import-wir-mittendrin uploads; do
		rm -rf "${T:?}/wordpress/wp-content/$d"
	done
	mkdir -p "$T/wordpress/wp-content/uploads"
	unzip -q "$R/dist/wir-mittendrin-0.10.3.zip" -d "$T/wordpress/wp-content/themes"
	unzip -q "$R/dist/wir-mittendrin-core-0.10.3.zip" -d "$T/wordpress/wp-content/plugins"
	plugin "$1"
	"${WP[@]}" theme activate wir-mittendrin >/dev/null
	"${WP[@]}" plugin activate wir-mittendrin-core wir-mittendrin-import-wir-mittendrin >/dev/null
}
plugin() {
	rm -rf "$T/wordpress/wp-content/plugins/wir-mittendrin-import-wir-mittendrin"
	unzip -q "$R/dist/wir-mittendrin-import-wir-mittendrin-$1.zip" -d "$T/wordpress/wp-content/plugins"
}
run() { "${WP[@]}" --user=admin eval-file "$@"; }
import() { "${WP[@]}" --user=admin eval 'wir_mittendrin_import_import();'; }

status=0
echo "== A: frischer Import 0.10.3.1"
setup 0.10.3.1 && import
run "$HERE/ablauftest.php" a || status=1
echo "== B: Import 0.10.3, dann Plugin 0.10.3.1 und „Sprachfassungen ergänzen“"
setup 0.10.3 && import
run "$HERE/ablauftest.php" b1 || status=1
plugin 0.10.3.1
run "$HERE/ablauftest.php" b2 || status=1
exit $status
