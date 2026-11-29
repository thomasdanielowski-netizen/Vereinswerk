#!/usr/bin/env bash
# QR-Bibliothek neu erzeugen (ADR-008): bacon/bacon-qr-code mit Namensraum-Präfix per Strauss.
# Übernommen werden nur Encoder, Common, Exception und dasprid/enum; die SVG-Ausgabe ist eigener
# Code (Modules/Donations/Qr.php). Aufruf: bash tools/vendor/qr/update.sh
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/../../.." && pwd)"
WORK="$(mktemp -d)"
cp "$ROOT/tools/vendor/qr/composer.json" "$WORK/"
( cd "$WORK" && composer install --no-interaction --quiet && vendor/bin/strauss --quiet )
DEST="$ROOT/plugins/wir-mittendrin-core/lib"
rm -rf "$DEST/bacon-qr-code" "$DEST/dasprid-enum"
mkdir -p "$DEST/bacon-qr-code" "$DEST/dasprid-enum"
cp -r "$WORK/lib/bacon/bacon-qr-code/src/Common" "$WORK/lib/bacon/bacon-qr-code/src/Encoder" "$WORK/lib/bacon/bacon-qr-code/src/Exception" "$DEST/bacon-qr-code/"
cp "$WORK/lib/bacon/bacon-qr-code/LICENSE" "$DEST/bacon-qr-code/"
cp -r "$WORK/lib/dasprid/enum/src/." "$DEST/dasprid-enum/"
cp "$WORK/lib/dasprid/enum/LICENSE" "$DEST/dasprid-enum/"
rm -rf "$WORK"
# Plugin Check: Ausnahmetexte der Bibliothek werden nie ausgegeben (Donations\Qr fängt alle
# Ausnahmen ab und zeigt dann keinen Code). Nur diese eine Regel wird je Datei abgeschaltet.
find "$DEST" -name '*.php' -path '*/bacon-qr-code/*' -o -name '*.php' -path '*/dasprid-enum/*' | while read -r f; do
	grep -q 'phpcs:disable WordPress.Security.EscapeOutput.ExceptionNotEscaped' "$f" || \
		sed -i '0,/^<?php/s//<?php\n\/\/ phpcs:disable WordPress.Security.EscapeOutput.ExceptionNotEscaped -- Bibliothek (BSD-2-Clause), Ausnahmetexte werden nicht ausgegeben (Donations\\Qr)./' "$f"
done
echo "QR-Bibliothek aktualisiert: $DEST"
