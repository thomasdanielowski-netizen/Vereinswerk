<?php
/**
 * Ablauftest Sprachfassungen (Importpaket 0.10.3.1) auf einer Testinstallation mit Theme und Core
 * 0.10.3 (emuliert, ohne Browser). Aufruf über ablauftest.sh (WP-CLI: wp eval-file ablauftest.php <a|b1|b2>).
 *
 * a  = frischer Import liegt vor: erneut, bearbeiten, entfernen, wieder importieren, übernehmen
 * b1 = Import mit 0.10.3 liegt vor (Zustand vorher merken)
 * b2 = nach Wechsel auf 0.10.3.1: ergänzen, Originale unverändert, entfernen
 */
use WirMittendrin\Core\Demo\Remover;
use WirMittendrin\Core\Demo\Fingerprint;
use WirMittendrin\Core\Demo\DemoSets;

$phase = $args[0] ?? 'a';
$set   = 'import-wir-mittendrin';
$fails = 0;
$ok    = static function ( bool $cond, string $msg ) use ( &$fails ): void {
	echo ( $cond ? '  ✓ ' : '  ✗ ' ) . $msg . "\n";
	$fails += $cond ? 0 : 1;
};
$slugs = static function (): array {
	return wp_list_pluck( get_posts( array( 'post_type' => 'page', 'post_status' => array( 'publish', 'draft' ), 'posts_per_page' => -1 ) ), 'post_name' );
};
$lang_count = static function () use ( $slugs ): int {
	return count( preg_grep( '/-(einfache|leichte)-sprache(-\d+)?$/', $slugs() ) );
};
$dupes = static function () use ( $slugs ): array {
	return array_values( preg_grep( '/-\d+$/', $slugs() ) );
};
$toolbar = static fn() => \WirMittendrin\Kernel\V1\Kernel::instance()->store->published( 'toolbar' );
$screen = static function (): string {
	ob_start();
	wir_mittendrin_import_screen();
	return (string) ob_get_clean();
};
$nav_links = static function (): int {
	$nav = get_posts( array( 'post_type' => 'wp_navigation', 'posts_per_page' => 1, 'post_status' => 'publish' ) );
	return $nav ? substr_count( $nav[0]->post_content, 'wp:navigation-link' ) : 0;
};

if ( 'a' === $phase ) {
	echo "A1 Ausgangslage nach dem Import\n";
	$ok( 26 === $lang_count(), '26 Fassungen angelegt (' . $lang_count() . ')' );
	$ok( array() === wir_mittendrin_import_languages_missing(), 'keine Fassung fehlt' );
	$ok( ! str_contains( $screen(), 'Sprachfassungen ergänzen' ), 'Bildschirm: kein „Ergänzen“, wenn nichts fehlt' );
	$ok( ! str_contains( $screen(), 'Jetzt importieren' ), 'Bildschirm: kein zweiter Import über einen unveränderten Import' );

	echo "A2 Fassung bearbeiten, entfernen\n";
	$edited = wir_mittendrin_import_find_page( 'ueber-uns-leichte-sprache' );
	wp_update_post( array( 'ID' => $edited, 'post_content' => get_post_field( 'post_content', $edited ) . "\n\n<!-- wp:paragraph -->\n<p>Von der Prüfgruppe ergänzt.</p>\n<!-- /wp:paragraph -->" ) );
	$preview = Remover::preview( $set );
	$kept    = array_column( $preview['kept'], 'id' );
	$ok( in_array( $edited, $kept, true ), 'bearbeitete Fassung bleibt stehen (Vorschau)' );
	$result = Remover::remove( $set );
	$ok( 'publish' === get_post_status( $edited ), 'bearbeitete Fassung nach dem Entfernen noch veröffentlicht' );
	$ok( 1 === $lang_count(), 'übrige 25 Fassungen im Papierkorb (' . $lang_count() . ' verbleibend)' );
	$ok( empty( $toolbar()['enabled'] ), 'Werkzeugleiste auf den Stand vor dem Import zurückgesetzt' );
	echo '    Entfernt: ' . $result['removed'] . '; zurückgesetzt: ' . implode( ', ', $result['restored'] ) . "\n";

	echo "A3 Erneut importieren: keine Duplikate, Bearbeitung bleibt\n";
	$ok( ! wir_mittendrin_import_unchanged(), 'Import wieder möglich' );
	$r = wir_mittendrin_import_import();
	$ok( 25 === $r['created']['Sprachfassungen'], '25 Fassungen neu angelegt, die bearbeitete übernommen (' . $r['created']['Sprachfassungen'] . ')' );
	$ok( array() === $dupes(), 'keine doppelten Adressen (' . implode( ', ', $dupes() ) . ')' );
	$ok( 26 === $lang_count(), '26 Fassungen' );
	$ok( str_contains( get_post_field( 'post_content', $edited ), 'Von der Prüfgruppe ergänzt.' ), 'Bearbeitung erhalten' );
	$orig = wir_mittendrin_import_find_page( 'ueber-uns' );
	$ok( $edited === (int) get_post_meta( $orig, 'wm_easy_language_page', true ), 'neue Originalseite der bearbeiteten Fassung zugeordnet' );
	$ok( 5 === $nav_links(), 'Menü: 5 Einträge' );

	echo "A4 Übernehmen schützt die Fassung\n";
	$kept = array_column( Remover::preview( $set )['kept'], 'id' );
	$ok( in_array( $edited, $kept, true ), 'bearbeitete Fassung in „Bleibt stehen“' );
	$ok( 1 === Remover::adopt( array( $edited ) ), 'übernommen' );
	Remover::remove( $set );
	$ok( 'publish' === get_post_status( $edited ) && '' === get_post_meta( $edited, Fingerprint::META, true ), 'übernommene Fassung bleibt und gehört nicht mehr zum Import' );
	$ok( 1 === $lang_count(), 'nur die übernommene Fassung steht noch' );
}

if ( 'b1' === $phase ) {
	echo "B1 Import mit 0.10.3\n";
	$ok( 0 === $lang_count(), 'keine Fassungen' );
	$ok( ! isset( wir_mittendrin_import_site()['language_pages'] ), 'Paket 0.10.3 ohne Sprachfassungen' );
	$snap = array();
	foreach ( DemoSets::items( $set, false ) as $post ) {
		$snap[ $post->ID ] = array( $post->post_title, $post->post_content, $post->post_modified_gmt );
	}
	update_option( 'ls_test_snapshot', $snap, false );
	update_option( 'ls_test_front', (int) get_option( 'page_on_front' ), false );
	echo '    ' . count( $snap ) . " Einträge gemerkt\n";
}

if ( 'b2' === $phase ) {
	echo "B2 Plugin 0.10.3.1, Sprachfassungen ergänzen\n";
	$missing = wir_mittendrin_import_languages_missing();
	$ok( 26 === count( $missing ), '26 Fassungen fehlen' );
	$html = $screen();
	$ok( str_contains( $html, 'Sprachfassungen ergänzen' ) && str_contains( $html, '26 Fassungen in Einfacher und Leichter Sprache' ), 'Bildschirm zeigt „Sprachfassungen ergänzen“ mit Liste' );
	$tb_before = $toolbar();
	$r         = wir_mittendrin_import_supplement();
	$ok( 26 === $r['created']['Sprachfassungen'] && 20 === $r['created']['Zuordnungen'], '26 angelegt, 20 zugeordnet' );
	$ok( array() === $r['warnings'], 'keine Hinweise (' . implode( '; ', $r['warnings'] ) . ')' );
	$snap    = (array) get_option( 'ls_test_snapshot' );
	$changed = array();
	foreach ( $snap as $id => $before ) {
		$post = get_post( (int) $id );
		if ( ! $post || array( $post->post_title, $post->post_content, $post->post_modified_gmt ) !== $before ) {
			$changed[] = $id;
		}
	}
	$ok( array() === $changed, 'Originale, Menü, Vorlagen, Projekte unverändert (Titel, Inhalt, Änderungszeit)' );
	$ok( (int) get_option( 'ls_test_front' ) === (int) get_option( 'page_on_front' ), 'Startseite unverändert' );
	$ok( 5 === $nav_links(), 'Menü: 5 Einträge' );
	$ok( ! empty( $toolbar()['enabled'] ) && ! empty( $toolbar()['f_language'] ), 'Werkzeugleiste mit „Einfache und Leichte Sprache“ eingeschaltet' );
	$p = Remover::preview( $set );
	$ok( array() === $p['kept'], 'alles weiter als unverändert erkannt (' . count( $p['remove'] ) . ' entfernbar, ' . count( $p['kept'] ) . ' bleiben)' );
	$ok( array() === wir_mittendrin_import_languages_missing(), 'nach dem Ergänzen fehlt nichts mehr' );
	$ok( ! str_contains( $screen(), 'Sprachfassungen ergänzen' ), 'Bildschirm: „Ergänzen“ verschwunden' );
	global $wpdb;
	$ok( 0 === (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_status<>'trash' AND post_content LIKE '%{{%'" ), 'keine offenen Platzhalter' );
	$media = count( get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'posts_per_page' => -1, 'fields' => 'ids' ) ) );
	$ok( 48 === $media, "keine neuen Medien ($media)" );

	echo "B3 Entfernen\n";
	$result = Remover::remove( $set );
	$ok( 0 === $lang_count(), 'alle Fassungen entfernt' );
	$ok( $tb_before === $toolbar(), 'Werkzeugleiste wie vor dem Ergänzen' );
	echo '    Entfernt: ' . $result['removed'] . '; zurückgesetzt: ' . implode( ', ', $result['restored'] ) . "\n";
	delete_option( 'ls_test_snapshot' );
	delete_option( 'ls_test_front' );
}
echo $fails ? "\n$fails Befunde.\n" : "\nKeine Befunde.\n";
WP_CLI::halt( $fails ? 1 : 0 );
