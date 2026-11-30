<?php
/**
 * Baut die Demo-Sets (Phase 7, A37) aus den Seitenvorlagen des Themes.
 *
 * Aufruf (lokale Umgebung, Theme und Begleitplugin aktiv):
 *   WPDIR=.local/wordpress php tools/demo/build-sets.php [set …]
 *
 * Je Set liest das Skript `tools/demo/sets/{set}.json` und schreibt
 * `plugins/wir-mittendrin-core/demo/{set}/manifest.json` und `content/*.html`:
 *
 * - Seiten entstehen aus Vorlagen (`patterns`), gerendert in der Sprache de_DE.
 * - Ersetzungen (`replace` je Seite, dann `replace` für alle Seiten) machen aus den
 *   allgemeinen Vorlagentexten die Texte des Beispielvereins. Jede Ersetzung muss treffen.
 * - Bilder des Themes (`assets/images/vorlagen/*`) werden zu `{{img:key}}` (Zuordnung
 *   `images`), Adressen dieser Installation zu `{{page:…}}` bzw. `{{home}}`.
 * - Danach darf kein Hinweistext der Vorlagen mehr übrig sein (Liste FORBIDDEN).
 *
 * @package WirMittendrin
 */

// phpcs:disable WordPress.WP.AlternativeFunctions, WordPress.PHP.DevelopmentFunctions, WordPress.Security.EscapeOutput -- Kommandozeilen-Werkzeug.

$wpdir = getenv( 'WPDIR' );
if ( ! $wpdir || ! is_readable( $wpdir . '/wp-load.php' ) ) {
	fwrite( STDERR, "WPDIR fehlt (Pfad zur lokalen WordPress-Installation).\n" );
	exit( 1 );
}
define( 'WP_USE_THEMES', false );
require $wpdir . '/wp-load.php';

const FORBIDDEN = array(
	'beschreibe',
	'Beschreibe',
	'Schreib in deinen eigenen Worten',
	'Ersetze alle markierten',
	'Ein kurzer, größerer Einleitungssatz',
	'Hier ist Platz für Einzelheiten',
	'Name der Fotografin',
	'localhost',
	'Vorlage – keine Rechtsberatung',
	'Platzhalterbild: bitte',
);

$root  = dirname( __DIR__, 2 );
$sets  = array_slice( $argv, 1 );
$files = $sets ? array_map( static fn( string $s ): string => "$root/tools/demo/sets/$s.json", $sets ) : array_filter( glob( "$root/tools/demo/sets/*.json" ), static fn( string $f ): bool => ! str_ends_with( $f, '.credits.json' ) );
$home  = untrailingslashit( home_url() );
$fail  = 0;

switch_to_locale( 'de_DE' );

foreach ( $files as $file ) {
	$config = json_decode( (string) file_get_contents( $file ), true );
	if ( ! is_array( $config ) ) {
		fwrite( STDERR, "✗ $file: kein gültiges JSON\n" );
		$fail = 1;
		continue;
	}
	if ( ! isset( $config['manifest'], $config['pages'] ) ) {
		continue; // Keine Set-Beschreibung (z. B. suchbegriffe.json, *.credits.json).
	}
	$set      = basename( $file, '.json' );
	$out      = "$root/plugins/wir-mittendrin-core/demo/$set";
	$manifest = $config['manifest'];
	$slugs    = array_column( $config['pages'], 'slug' );
	$problems = array();
	if ( is_dir( "$out/content" ) ) {
		array_map( 'unlink', glob( "$out/content/*.html" ) );
	}
	wp_mkdir_p( "$out/content" );

	$manifest['pages'] = array();
	foreach ( $config['pages'] as $page ) {
		$html = '';
		foreach ( (array) ( $page['patterns'] ?? array() ) as $pattern ) {
			$content = \WirMittendrin\Theme\Editor\PatternLibrary::content( 'wir-mittendrin/' . $pattern );
			if ( '' === $content ) {
				$problems[] = "{$page['slug']}: Vorlage $pattern nicht gefunden";
			}
			$html .= $content . "\n\n";
		}
		$html .= (string) ( $page['append'] ?? '' );
		foreach ( array( (array) ( $page['replace'] ?? array() ), (array) ( $config['replace'] ?? array() ) ) as $index => $map ) {
			foreach ( $map as $old => $new ) {
				if ( ! str_contains( $html, $old ) ) {
					// Seitenersetzungen müssen treffen, allgemeine nur, wo der Text vorkommt.
					if ( 0 === $index ) {
						$problems[] = "{$page['slug']}: Ersetzung trifft nicht: " . mb_substr( $old, 0, 60 );
					}
					continue;
				}
				$html = str_replace( $old, $new, $html );
			}
		}
		// Downloads-Blöcke: Titel → Beispiel-PDF des Sets (Kommentar und HTML gemeinsam, damit der Block gültig bleibt).
		$html = (string) preg_replace_callback(
			'~<!-- wp:wir-mittendrin/downloads (\{.*?\}) -->.*?<!-- /wp:wir-mittendrin/downloads -->~s',
			static function ( array $m ) use ( $config, &$problems, $page ): string {
				$attrs = json_decode( $m[1], true );
				$items = '';
				$files = array();
				foreach ( (array) ( $attrs['files'] ?? array() ) as $file ) {
					$key = $config['documents'][ $file['title'] ] ?? null;
					if ( null === $key ) {
						$problems[] = "{$page['slug']}: kein Dokument für „{$file['title']}“";
						return $m[0];
					}
					$files[] = array(
						'id'    => '__ID_' . $key . '__',
						'url'   => '{{url:' . $key . '}}',
						'title' => $file['title'],
					);
					$items  .= '<li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="{{url:' . $key . '}}" data-id="{{id:' . $key . '}}">' . esc_html( $file['title'] ) . '</a></li>';
				}
				$json = (string) preg_replace( '/"__ID_([a-z0-9-]+)__"/', '{{id:$1}}', (string) wp_json_encode( array_merge( $attrs, array( 'files' => $files ) ), JSON_UNESCAPED_SLASHES ) );
				return '<!-- wp:wir-mittendrin/downloads ' . $json . ' -->' . "\n" . '<div class="wp-block-wir-mittendrin-downloads"><ul class="wp-block-wir-mittendrin-downloads__list">' . $items . '</ul></div>' . "\n" . '<!-- /wp:wir-mittendrin/downloads -->';
			},
			$html
		);
		// Links der Vorlagen, die nur auf „#“ zeigen → Seiten des Sets (nach Linktext).
		$html = (string) preg_replace_callback(
			'~<a ([^>]*?)href="#"([^>]*)>([^<]+)</a>~',
			static function ( array $m ) use ( $config, &$problems, $page ): string {
				$target = $config['links'][ html_entity_decode( $m[3] ) ] ?? null;
				if ( null === $target ) {
					$problems[] = "{$page['slug']}: kein Ziel für den Link „{$m[3]}“";
					return $m[0];
				}
				return '<a ' . $m[1] . 'href="' . esc_attr( $target ) . '"' . $m[2] . '>' . $m[3] . '</a>';
			},
			$html
		);
		// Ausgefüllte Platzhalter (Impressum, Datenschutz) verlieren die Markierung – Blockkommentar
		// und Klasse zusammen, damit der Block gültig bleibt.
		$html = (string) preg_replace( '#<!-- wp:paragraph \{"className":"wm-placeholder"\} -->\s*<p class="wm-placeholder">(?!\[)#', "<!-- wp:paragraph -->\n<p>", $html );
		// Galerien: Die Vorlagen kennen nur fünf Bilder, deshalb wiederholen sie sich. Hier
		// bekommen die Bilder einer Galerie reihum die Fotos des Sets (`gallery`), über alle
		// Galerien einer Seite fortlaufend; die Bildunterschrift wird zum Titel des Fotos.
		$pool = (array) ( $config['gallery'] ?? array() );
		$next = 0;
		if ( $pool ) {
			$html = (string) preg_replace_callback(
				'~<!-- wp:gallery .*?<!-- /wp:gallery -->~s',
				static function ( array $g ) use ( $pool, &$next, $manifest ): string {
					return (string) preg_replace_callback(
						'~<img src="https?://[^"]+/assets/images/vorlagen/[a-z0-9-]+\.(?:jpg|png|webp)"([^>]*)/?>(?:<figcaption class="wp-element-caption">[^<]*</figcaption>)?~',
						static function ( array $m ) use ( $pool, &$next, $manifest ): string {
							$key = $pool[ $next++ % count( $pool ) ];
							$out = '<img src="{{img:' . $key . '}}"' . $m[1] . '/>';
							if ( str_contains( $m[0], '<figcaption' ) ) {
								$out .= '<figcaption class="wp-element-caption">' . esc_html( (string) ( $manifest['media'][ $key ]['title'] ?? '' ) ) . '</figcaption>';
							}
							return $out;
						},
						$g[0]
					);
				},
				$html
			);
		}
		// Bilder der Vorlagen → Bilder des Sets.
		$html = (string) preg_replace_callback(
			'#https?://[^"\')\s]+/assets/images/vorlagen/([a-z0-9-]+)\.(?:jpg|png|webp|svg)#',
			static function ( array $m ) use ( $config, &$problems, $page ): string {
				$key = $config['images'][ $m[1] ] ?? null;
				if ( null === $key ) {
					if ( 'karte' === $m[1] ) {
						return '{{theme}}/assets/images/vorlagen/karte.svg';
					}
					$problems[] = "{$page['slug']}: keine Zuordnung für Vorlagenbild {$m[1]}";
					return $m[0];
				}
				return '{{img:' . $key . '}}';
			},
			$html
		);
		// Alternativtexte der Vorlagenbilder („Platzhalterbild: …“) → Beschreibung des Set-Bildes.
		$html = (string) preg_replace_callback(
			'~src="\{\{img:([a-z0-9-]+)\}\}"(\s+)alt="[^"]*"~',
			static fn( array $m ): string => 'src="{{img:' . $m[1] . '}}"' . $m[2] . 'alt="' . esc_attr( (string) ( $manifest['media'][ $m[1] ]['alt'] ?? '' ) ) . '"',
			$html
		);
		// Erfahrungsberichte (Karten mit Porträt): statt des Hochformat-Fotos die gezeichneten
		// Personen des Sets, reihum; das Porträt ist Schmuck (Name steht im Text), daher alt="".
		$person = 0;
		$html   = (string) preg_replace_callback(
			'~(<!-- wp:group \{"className":"[^"]*wm-box--avatar[^"]*".*?)\{\{img:[a-z0-9-]+\}\}"(\s+)alt="[^"]*"~s',
			static function ( array $m ) use ( &$person ): string {
				$key = 'person-' . ( ( $person++ % 6 ) + 1 );
				return $m[1] . '{{img:' . $key . '}}"' . $m[2] . 'alt=""';
			},
			$html
		);
		// Adressen dieser Installation → Platzhalter.
		$html = (string) preg_replace_callback(
			'~' . preg_quote( $home, '~' ) . '/([a-z0-9-]+)/?(?=["#?])~',
			static fn( array $m ): string => in_array( $m[1], $slugs, true ) ? '{{page:' . $m[1] . '}}' : '{{home}}/' . $m[1] . '/',
			$html
		);
		$html = str_replace( $home . '/', '{{home}}/', $html );
		$html = str_replace( $home, '{{home}}', $html );

		$text = html_entity_decode( (string) preg_replace( '/<[^>]+>/', ' ', (string) preg_replace( '/<!--.*?-->/s', '', $html ) ) );
		foreach ( FORBIDDEN as $phrase ) {
			if ( str_contains( $html, $phrase ) || str_contains( $text, $phrase ) ) {
				$problems[] = "{$page['slug']}: Hinweistext der Vorlage übrig: $phrase";
			}
		}
		if ( preg_match( '/\[[A-ZÄÖÜ][^\]]{3,}\]/u', $text, $m ) ) {
			$problems[] = "{$page['slug']}: Platzhalter in Klammern übrig: {$m[0]}";
		}

		if ( ! empty( $page['patterns'] ) && '' === trim( $html ) ) {
			$problems[] = "{$page['slug']}: Inhalt leer (Fehler bei der Verarbeitung)";
		}
		$entry = array_diff_key( $page, array_flip( array( 'patterns', 'replace', 'append' ) ) );
		if ( '' !== trim( $html ) ) {
			file_put_contents( "$out/content/{$page['slug']}.html", trim( $html ) . "\n" );
			$entry['file'] = "content/{$page['slug']}.html";
		}
		$manifest['pages'][] = $entry;
	}//end foreach

	// Medien müssen vorhanden sein.
	foreach ( (array) ( $manifest['media'] ?? array() ) as $key => $media ) {
		if ( ! is_readable( $out . '/' . $media['file'] ) ) {
			$problems[] = "Medium $key fehlt: {$media['file']}";
		}
	}

	file_put_contents( "$out/manifest.json", wp_json_encode( $manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "\n" );
	if ( $problems ) {
		$fail = 1;
		fwrite( STDERR, "✗ $set:\n  - " . implode( "\n  - ", $problems ) . "\n" );
	} else {
		echo "✓ $set: " . count( $manifest['pages'] ) . ' Seiten, ' . count( $manifest['entries'] ?? array() ) . ' Einträge, ' . count( $manifest['posts'] ?? array() ) . ' Beiträge, ' . count( $manifest['media'] ?? array() ) . " Medien\n";
	}
}//end foreach

exit( $fail );
