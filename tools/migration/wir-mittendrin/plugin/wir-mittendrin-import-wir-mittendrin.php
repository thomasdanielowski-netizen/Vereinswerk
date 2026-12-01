<?php
/**
 * Plugin Name:       Wir-mittendrin – Import „Wir mittendrin e. V.“ (nur Testinstallation)
 * Description:       Legt die Inhalte der bisherigen Vereinsseite www.wir-mittendrin.de mit den Wir-mittendrin-Bausteinen an (Seiten, Förderprojekte, Vorstand, Spendenbox, Kontaktformular, Downloads, Menü, Vereinsdaten, Logo, Design „Tradition“) und dazu jede Seite und jedes Förderprojekt als Entwurf in Einfacher und Leichter Sprache. Werkzeuge › Wir mittendrin importieren. Nur für Testinstallationen.
 * Version:           {{version}}
 * Requires at least: 7.1
 * Requires PHP:      8.3
 * Author:            Wir-mittendrin-Projekt
 * License:           GPL-2.0-or-later (Code). Texte, Bilder und Dokumente: Wir mittendrin e. V.
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wir-mittendrin-import-wir-mittendrin
 *
 * Phase 7 (Migration). Alles, was das Plugin anlegt, trägt die Kennzeichnung der Demo-Inhalte
 * (`_wir_mittendrin_demo = import-wir-mittendrin`) und einen Fingerabdruck. Entfernt wird wie bei
 * den Demo-Webseiten (ADR-021): Vorschau, nur Unverändertes und nirgends Verwendetes, Inhalte in
 * den Papierkorb, Bilder erst nach einer zweiten Bestätigung; Startseite, Logo, Titel, Design und
 * Einstellungen gehen auf den Stand vor dem Import zurück.
 *
 * Ab 0.10.3.1: Fassungen in Einfacher und Leichter Sprache als eigene Seiten, über die vorhandene
 * Zuordnung des Plugins „Wir-mittendrin Core“ (Seiten-Meta der Originalseite) verknüpft. Bestehende
 * Importe lassen sich um fehlende Fassungen ergänzen, ohne Originale, Menü oder Startseite zu ändern.
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;

const WIR_MITTENDRIN_IMPORT_STATE  = 'wir_mittendrin_import_wir_mittendrin';
const WIR_MITTENDRIN_IMPORT_META   = '_wir_mittendrin_import';
const WIR_MITTENDRIN_IMPORT_HASH   = '_wir_mittendrin_import_hash';
const WIR_MITTENDRIN_IMPORT_SOURCE = 'wir-mittendrin';
const WIR_MITTENDRIN_IMPORT_SET    = 'import-wir-mittendrin';

/**
 * Daten des Pakets.
 *
 * @return array<string,mixed>
 */
function wir_mittendrin_import_site(): array {
	static $site = null;
	if ( null === $site ) {
		$site = json_decode( (string) file_get_contents( __DIR__ . '/data/site.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei des Pakets.
	}
	return is_array( $site ) ? $site : array();
}

/**
 * Was fehlt, damit importiert werden kann?
 *
 * @return string[]
 */
function wir_mittendrin_import_missing(): array {
	$missing = array();
	if ( ! class_exists( '\WirMittendrin\Kernel\V1\Kernel' ) || ! class_exists( '\WirMittendrin\Theme\Design\DesignManager' ) ) {
		$missing[] = 'Theme „Wir-mittendrin“ (aktiv)';
	}
	if ( ! class_exists( '\WirMittendrin\Core\Modules\Forms\Kinds' ) || ! post_type_exists( 'vw_project' ) || ! post_type_exists( 'vw_person' ) || ! post_type_exists( 'vw_form' ) ) {
		$missing[] = 'Plugin „Wir-mittendrin Core“ mit den Modulen Förderprojekte, Personen, Spenden und Formulare';
	}
	return $missing;
}

/**
 * Fingerabdruck eines Beitrags (Titel, Inhalt, Auszug).
 *
 * @param WP_Post $post Beitrag.
 */
function wir_mittendrin_import_hash( WP_Post $post ): string {
	return md5( $post->post_title . "\n" . $post->post_content . "\n" . $post->post_excerpt );
}

/**
 * Beitrag anlegen und markieren.
 *
 * @param array<string,mixed> $args wp_insert_post-Argumente.
 * @return int
 * @throws RuntimeException Wenn WordPress den Beitrag nicht anlegen kann.
 */
function wir_mittendrin_import_insert( array $args ): int {
	$args['post_status'] = $args['post_status'] ?? 'publish';
	$id                  = wp_insert_post( wp_slash( $args ), true );
	if ( is_wp_error( $id ) ) {
		throw new RuntimeException( esc_html( $id->get_error_message() ) );
	}
	update_post_meta( $id, WIR_MITTENDRIN_IMPORT_META, WIR_MITTENDRIN_IMPORT_SOURCE );
	update_post_meta( $id, WIR_MITTENDRIN_IMPORT_HASH, wir_mittendrin_import_hash( get_post( $id ) ) );
	return (int) $id;
}

/**
 * Behaltener Inhalt aus einem früheren Import (von dir geändert) – wird übernommen statt doppelt angelegt.
 *
 * @param string $type Inhaltstyp.
 * @param string $slug Adresse (bei Personen: Titel).
 */
function wir_mittendrin_import_kept( string $type, string $slug ): int {
	$args = array(
		'post_type'      => $type,
		'post_status'    => 'any',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_key'       => '_wir_mittendrin_demo', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => WIR_MITTENDRIN_IMPORT_SET, // phpcs:ignore WordPress.DB.SlowDBQuery
	);
	if ( 'vw_person' === $type ) {
		$args['title'] = $slug;
	} else {
		$args['name'] = $slug;
	}
	foreach ( get_posts( $args ) as $id ) {
		if ( ! \WirMittendrin\Core\Demo\Fingerprint::unchanged( get_post( $id ) ) ) {
			return (int) $id;
		}
	}
	return 0;
}

/**
 * Kennzeichnung auf das gemeinsame Verfahren der Demo-Inhalte umstellen (ADR-021). Gilt für den
 * gerade abgeschlossenen Import und für Importe mit Version 0.8.x: Unverändertes bekommt einen
 * neuen Fingerabdruck, Geändertes bleibt als „geändert“ erkennbar.
 */
function wir_mittendrin_import_convert(): void {
	$ids = get_posts(
		array(
			'post_type'      => array( 'attachment', 'page', 'vw_project', 'vw_person', 'vw_form', 'wp_block', 'wp_navigation' ),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => WIR_MITTENDRIN_IMPORT_META, // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => WIR_MITTENDRIN_IMPORT_SOURCE, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	foreach ( $ids as $id ) {
		$post = get_post( (int) $id );
		$hash = (string) get_post_meta( (int) $id, WIR_MITTENDRIN_IMPORT_HASH, true );
		if ( 'attachment' === $post->post_type || wir_mittendrin_import_hash( $post ) === $hash ) {
			\WirMittendrin\Core\Demo\Fingerprint::mark( (int) $id, WIR_MITTENDRIN_IMPORT_SET );
		} else {
			update_post_meta( (int) $id, '_wir_mittendrin_demo', WIR_MITTENDRIN_IMPORT_SET );
			update_post_meta( (int) $id, '_wir_mittendrin_demo_hash', 'changed' );
		}
		delete_post_meta( (int) $id, WIR_MITTENDRIN_IMPORT_META );
		delete_post_meta( (int) $id, WIR_MITTENDRIN_IMPORT_HASH );
	}
	$old = get_option( WIR_MITTENDRIN_IMPORT_STATE );
	if ( is_array( $old ) && array() === \WirMittendrin\Core\Demo\DemoSets::state( WIR_MITTENDRIN_IMPORT_SET ) ) {
		// Importe mit 0.8.x hielten die geänderten Einstellungen nicht fest. Verweise auf importierte
		// Inhalte (Seite für das Impressum, Logo für dunkle Flächen) stammen sicher vom Import.
		$kernel   = \WirMittendrin\Kernel\V1\Kernel::instance();
		$settings = array();
		$previous = array();
		foreach ( $kernel->registry->references( 'organization' ) as $key => $ref ) {
			$value = $kernel->store->published( 'organization' )[ $key ] ?? 0;
			if ( is_int( $value ) && $value && WIR_MITTENDRIN_IMPORT_SET === get_post_meta( $value, '_wir_mittendrin_demo', true ) ) {
				$settings['organization'][ $key ] = $value;
				$previous['organization'][ $key ] = 0;
			}
		}
		\WirMittendrin\Core\Demo\DemoSets::save_state(
			WIR_MITTENDRIN_IMPORT_SET,
			array(
				'imported'          => (string) ( $old['imported'] ?? '' ),
				'previous'          => (array) ( $old['previous'] ?? array() ),
				'options_after'     => array(
					'blogname'        => (string) get_option( 'blogname' ),
					'blogdescription' => (string) get_option( 'blogdescription' ),
				),
				'settings'          => $settings,
				'settings_previous' => $previous,
			)
		);
	}//end if
	delete_option( WIR_MITTENDRIN_IMPORT_STATE );
}

/**
 * Platzhalter im Inhalt ersetzen.
 *
 * Interne Links `{{page:adresse}}` werden über die angelegte Seite aufgelöst, damit sie zur
 * Permalink-Struktur dieser Installation passen (z. B. /index.php/ueber-uns/ ohne mod_rewrite).
 * Ist die Seite noch nicht angelegt, bleibt der Platzhalter für den zweiten Durchgang stehen.
 *
 * @param string              $content Inhalt.
 * @param array<string,mixed> $map     Medien, Formulare, synchronisierte Vorlagen, Seiten.
 */
function wir_mittendrin_import_render( string $content, array $map ): string {
	return (string) preg_replace_callback(
		'/\{\{(img|id|url|form|block|home|theme|page|project)(?::([^}]+))?\}\}/',
		static function ( array $m ) use ( $map ): string {
			$key = $m[2] ?? '';
			switch ( $m[1] ) {
				case 'img':
					return (string) ( $map['media'][ $key ]['large'] ?? '' );
				case 'url':
					return (string) ( $map['media'][ $key ]['url'] ?? '' );
				case 'id':
					return (string) ( $map['media'][ $key ]['id'] ?? 0 );
				case 'form':
					return (string) ( $map['forms'][ $key ] ?? 0 );
				case 'block':
					return (string) ( $map['blocks'][ $key ] ?? 0 );
				case 'page':
					if ( isset( $map['pages'][ $key ] ) ) {
						return (string) get_permalink( $map['pages'][ $key ] );
					}
					return empty( $map['final'] ) ? $m[0] : home_url( user_trailingslashit( $key, 'page' ) );
				case 'project':
					// Förderprojekt (Rückverweis aus den Sprachfassungen): angelegtes oder vorhandenes Projekt.
					$project = (int) ( $map['projects'][ $key ] ?? 0 );
					if ( ! $project ) {
						$found   = get_posts(
							array(
								'post_type'      => 'vw_project',
								'name'           => $key,
								'posts_per_page' => 1,
								'fields'         => 'ids',
							)
						);
						$project = (int) ( $found[0] ?? 0 );
					}
					return $project ? (string) get_permalink( $project ) : home_url( '/' );
				case 'home':
					return untrailingslashit( home_url() );
				case 'theme':
					return get_template_directory_uri();
			}//end switch
			return '';
		},
		$content
	);
}

/**
 * Einstellungsbereich des Kernels speichern und veröffentlichen.
 *
 * @param string              $section Bereich.
 * @param array<string,mixed> $values  Werte.
 */
function wir_mittendrin_import_store( string $section, array $values ): void {
	$store  = \WirMittendrin\Kernel\V1\Kernel::instance()->store;
	$values = array_merge( $store->effective( $section ), $values );
	$etag   = $store->save_draft( $section, $values, $store->etag( $section ) );
	$store->publish( $section, $etag );
}

/**
 * Ein Bild oder Dokument des Pakets in die Mediathek legen und markieren.
 *
 * @param string              $name Dateiname im Paket.
 * @param array<string,mixed> $info Alternativtext.
 * @return int|WP_Error
 */
function wir_mittendrin_import_medium( string $name, array $info ) {
	$tmp = wp_tempnam( $name );
	copy( __DIR__ . '/medien/' . $name, $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => $name,
			'tmp_name' => $tmp,
		),
		0,
		pathinfo( $name, PATHINFO_FILENAME )
	);
	if ( is_wp_error( $id ) ) {
		return $id;
	}
	update_post_meta( $id, WIR_MITTENDRIN_IMPORT_META, WIR_MITTENDRIN_IMPORT_SOURCE );
	update_post_meta( $id, '_wir_mittendrin_import_name', $name );
	if ( ! empty( $info['alt'] ) ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $info['alt'] );
	}
	return (int) $id;
}

/**
 * Adressen eines Mediums für die Platzhalter.
 *
 * @param int $id Anhang.
 * @return array{id:int,url:string,large:string}
 */
function wir_mittendrin_import_media_entry( int $id ): array {
	$large = wp_get_attachment_image_url( $id, 'large' );
	return array(
		'id'    => $id,
		'url'   => (string) wp_get_attachment_url( $id ),
		'large' => (string) ( $large ? $large : wp_get_attachment_url( $id ) ),
	);
}

/**
 * Vorhandene Seite mit dieser Adresse (nicht im Papierkorb): zuerst aus diesem Import, sonst
 * irgendeine – etwa eine übernommene oder selbst angelegte Seite gleicher Adresse.
 *
 * @param string $slug Adresse.
 */
function wir_mittendrin_import_find_page( string $slug ): int {
	$ids = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'name'           => $slug,
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_wir_mittendrin_demo', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => WIR_MITTENDRIN_IMPORT_SET, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $ids ) {
		return (int) $ids[0];
	}
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	return ( $page instanceof WP_Post && 'trash' !== $page->post_status ) ? (int) $page->ID : 0;
}

/**
 * Sprachfassungen anlegen und der Originalseite zuordnen.
 *
 * - Eine von dir geänderte Fassung aus einem früheren Import wird übernommen, nicht doppelt angelegt.
 * - Die Zuordnung (Seiten-Meta der Originalseite, Plugin „Wir-mittendrin Core“) wird nur gesetzt,
 *   wenn sie leer ist oder auf eine gelöschte Seite zeigt. Eine eigene Zuordnung bleibt.
 * - Förderprojekte haben keine Zuordnung (sie gibt es nur für Seiten); ihre Fassungen verlinken
 *   das Projekt im Text.
 *
 * @param list<array<string,mixed>> $pages    Sprachfassungen aus dem Paket.
 * @param array<string,mixed>       $map      Platzhalter; neue Seiten kommen unter `pages` hinzu.
 * @param int[]                     $posts    Angelegte Einträge (für den zweiten Durchgang).
 * @param string[]                  $warnings Hinweise.
 * @return array{pages:int,assigned:int,originals:int[]}
 */
function wir_mittendrin_import_languages( array $pages, array &$map, array &$posts, array &$warnings ): array {
	$keys      = array(
		'simple' => \WirMittendrin\Core\Modules\LanguageVersions::META_SIMPLE,
		'easy'   => \WirMittendrin\Core\Modules\LanguageVersions::META_EASY,
	);
	$count     = 0;
	$assigned  = 0;
	$originals = array();
	foreach ( $pages as $page ) {
		$id = wir_mittendrin_import_kept( 'page', $page['slug'] );
		if ( $id ) {
			$warnings[] = 'Seite „' . $page['title'] . '“ aus dem früheren Import behalten (von dir geändert).';
		} else {
			$id = wir_mittendrin_import_insert(
				array(
					'post_type'     => 'page',
					'post_name'     => $page['slug'],
					'post_title'    => $page['title'],
					'post_content'  => wir_mittendrin_import_render( $page['content'], $map ),
					'page_template' => $page['template'] ?? '',
				)
			);
			++$count;
		}
		$posts[]                       = $id;
		$map['pages'][ $page['slug'] ] = $id;

		$original = (string) $page['original'];
		if ( str_starts_with( $original, 'project:' ) || ! isset( $keys[ $page['form'] ] ) ) {
			continue;
		}
		$target = (int) ( $map['pages'][ $original ] ?? wir_mittendrin_import_find_page( $original ) );
		if ( ! $target ) {
			$warnings[] = 'Seite „' . $page['title'] . '“: Originalseite „' . $original . '“ fehlt, keine Zuordnung.';
			continue;
		}
		$ours = WIR_MITTENDRIN_IMPORT_SOURCE === get_post_meta( $target, WIR_MITTENDRIN_IMPORT_META, true )
			|| WIR_MITTENDRIN_IMPORT_SET === get_post_meta( $target, '_wir_mittendrin_demo', true );
		if ( ! $ours ) {
			// Übernommene oder eigene Seite: nichts daran ändern. Zuordnen lässt sie sich in der Seite selbst.
			$warnings[] = 'Seite „' . get_the_title( $target ) . '“ gehört dir; die Fassung „' . $page['title'] . '“ ist angelegt, aber nicht zugeordnet.';
			continue;
		}
		$current = (int) get_post_meta( $target, $keys[ $page['form'] ], true );
		if ( $current && $current !== $id && get_post( $current ) && 'trash' !== get_post_status( $current ) ) {
			$warnings[] = 'Seite „' . get_the_title( $target ) . '“ hat schon eine eigene Fassung in ' . ( 'easy' === $page['form'] ? 'Leichter' : 'Einfacher' ) . ' Sprache; Zuordnung bleibt.';
			continue;
		}
		if ( $current !== $id ) {
			update_post_meta( $target, $keys[ $page['form'] ], $id );
			++$assigned;
		}
		$originals[] = $target;
	}//end foreach
	return array(
		'pages'     => $count,
		'assigned'  => $assigned,
		'originals' => array_values( array_unique( $originals ) ),
	);
}

/**
 * Sprachfassungen des Pakets, die in dieser Installation fehlen (z. B. nach einem Import mit 0.10.3).
 *
 * @return list<array<string,mixed>>
 */
function wir_mittendrin_import_languages_missing(): array {
	return array_values(
		array_filter(
			(array) ( wir_mittendrin_import_site()['language_pages'] ?? array() ),
			static fn( array $page ): bool => 0 === wir_mittendrin_import_find_page( (string) $page['slug'] )
		)
	);
}

/**
 * Bestehenden Import um fehlende Sprachfassungen ergänzen. Legt nur Fehlendes an, setzt nur leere
 * Zuordnungen und schaltet die Werkzeugleiste ein; Originale, Menü, Startseite, Medien und übrige
 * Einstellungen bleiben unverändert. Der Zustand für das Entfernen wird um die Werkzeugleiste ergänzt.
 *
 * @return array{created:array<string,int>,warnings:string[]}
 */
function wir_mittendrin_import_supplement(): array {
	$site     = wir_mittendrin_import_site();
	$warnings = array();
	$missing  = wir_mittendrin_import_languages_missing();
	$map      = array(
		'media'    => array(),
		'forms'    => array(),
		'blocks'   => array(),
		'pages'    => array(),
		'projects' => array(),
	);
	foreach ( \WirMittendrin\Core\Demo\DemoSets::items( WIR_MITTENDRIN_IMPORT_SET ) as $post ) {
		if ( 'attachment' === $post->post_type ) {
			$name = (string) get_post_meta( $post->ID, '_wir_mittendrin_import_name', true );
			if ( '' !== $name ) {
				$map['media'][ $name ] = wir_mittendrin_import_media_entry( $post->ID );
			}
		} elseif ( 'vw_form' === $post->post_type ) {
			foreach ( (array) $site['forms'] as $form ) {
				if ( $form['title'] === $post->post_title ) {
					$map['forms'][ $form['key'] ] = $post->ID;
				}
			}
		} elseif ( 'vw_project' === $post->post_type ) {
			$map['projects'][ $post->post_name ] = $post->ID;
		}
	}
	foreach ( (array) $site['pages'] as $page ) {
		$id = wir_mittendrin_import_find_page( (string) $page['slug'] );
		if ( $id ) {
			$map['pages'][ $page['slug'] ] = $id;
		}
	}
	foreach ( (array) ( $site['language_pages'] ?? array() ) as $page ) {
		$id = wir_mittendrin_import_find_page( (string) $page['slug'] );
		if ( $id ) {
			$map['pages'][ $page['slug'] ] = $id;
		}
	}

	// Medien, die eine Fassung braucht und die fehlen (gelöscht), wieder anlegen – nie doppelt.
	foreach ( $missing as $page ) {
		preg_match_all( '/\{\{(?:img|id|url):([^}]+)\}\}/', (string) $page['content'], $m );
		foreach ( array_unique( $m[1] ) as $name ) {
			if ( isset( $map['media'][ $name ] ) || ! isset( $site['media'][ $name ] ) ) {
				continue;
			}
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$id = wir_mittendrin_import_medium( $name, (array) $site['media'][ $name ] );
			if ( is_wp_error( $id ) ) {
				$warnings[] = $name . ': ' . $id->get_error_message();
				continue;
			}
			$map['media'][ $name ] = wir_mittendrin_import_media_entry( $id );
		}
	}

	// Unveränderte Originale vorher merken: Die Zuordnung ist Seiten-Meta (`wm_*`) und zählt zum
	// Fingerabdruck. Nur diese Seiten bekommen danach einen neuen Fingerabdruck.
	$unchanged = array();
	foreach ( $map['pages'] as $id ) {
		$post = get_post( (int) $id );
		if ( $post && WIR_MITTENDRIN_IMPORT_SET === get_post_meta( $post->ID, '_wir_mittendrin_demo', true ) && \WirMittendrin\Core\Demo\Fingerprint::unchanged( $post ) ) {
			$unchanged[] = (int) $id;
		}
	}

	$posts     = array();
	$languages = wir_mittendrin_import_languages( $missing, $map, $posts, $warnings );

	// Zweiter Durchgang für Links zwischen den neuen Fassungen.
	$map['final'] = true;
	// Ohne Revision: Sie würde die Zuordnung (`wm_*`) mitnehmen und beim Entfernen als Verwendung zählen.
	add_filter( 'wp_revisions_to_keep', '__return_zero' );
	foreach ( $posts as $post_id ) {
		$post = get_post( $post_id );
		if ( ! $post || ! str_contains( $post->post_content, '{{' ) || get_post_meta( $post->ID, WIR_MITTENDRIN_IMPORT_HASH, true ) !== wir_mittendrin_import_hash( $post ) ) {
			continue;
		}
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $post->ID,
					'post_content' => wir_mittendrin_import_render( $post->post_content, $map ),
				)
			)
		);
		update_post_meta( $post->ID, WIR_MITTENDRIN_IMPORT_HASH, wir_mittendrin_import_hash( get_post( $post->ID ) ) );
	}
	remove_filter( 'wp_revisions_to_keep', '__return_zero' );
	foreach ( array_intersect( $unchanged, $languages['originals'] ) as $id ) {
		\WirMittendrin\Core\Demo\Fingerprint::mark( (int) $id, WIR_MITTENDRIN_IMPORT_SET );
	}

	// Werkzeugleiste einschalten, vorherigen Stand für das Entfernen festhalten.
	$state = \WirMittendrin\Core\Demo\DemoSets::state( WIR_MITTENDRIN_IMPORT_SET );
	if ( isset( $site['toolbar'] ) && array() !== $state && ! isset( $state['settings']['toolbar'] ) ) {
		$store  = \WirMittendrin\Kernel\V1\Kernel::instance()->store;
		$before = $store->published( 'toolbar' );
		try {
			wir_mittendrin_import_store( 'toolbar', (array) $site['toolbar'] );
			foreach ( $store->published( 'toolbar' ) as $key => $value ) {
				if ( ( $before[ $key ] ?? null ) !== $value ) {
					$state['settings']['toolbar'][ $key ]          = $value;
					$state['settings_previous']['toolbar'][ $key ] = $before[ $key ] ?? null;
				}
			}
			\WirMittendrin\Core\Demo\DemoSets::save_state( WIR_MITTENDRIN_IMPORT_SET, $state );
		} catch ( Throwable $e ) {
			$warnings[] = 'Werkzeugleiste: ' . $e->getMessage();
		}
	}
	wir_mittendrin_import_convert();
	return array(
		'created'  => array(
			'Sprachfassungen' => $languages['pages'],
			'Zuordnungen'     => $languages['assigned'],
		),
		'warnings' => $warnings,
	);
}

/**
 * Import ausführen.
 *
 * @return array{created:array<string,int>,warnings:string[]}
 */
function wir_mittendrin_import_import(): array {
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$site     = wir_mittendrin_import_site();
	$warnings = array();
	$state    = array(
		'posts'    => array(),
		'previous' => array(
			'blogname'                   => get_option( 'blogname' ),
			'blogdescription'            => get_option( 'blogdescription' ),
			'site_logo'                  => get_option( 'site_logo' ),
			'show_on_front'              => get_option( 'show_on_front' ),
			'page_on_front'              => get_option( 'page_on_front' ),
			'wp_page_for_privacy_policy' => get_option( 'wp_page_for_privacy_policy' ),
		),
		'imported' => current_time( 'mysql' ),
	);
	$map      = array(
		'media'    => array(),
		'forms'    => array(),
		'blocks'   => array(),
		'pages'    => array(),
		'projects' => array(),
	);

	// Sprechende Adressen vor dem Anlegen, damit alle Links schon in der endgültigen Form entstehen.
	// Eine vorhandene Struktur (z. B. /index.php/%postname%/ ohne mod_rewrite) bleibt unverändert.
	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
	}

	// 1. Medien.
	foreach ( $site['media'] as $name => $info ) {
		$id = wir_mittendrin_import_medium( $name, (array) $info );
		if ( is_wp_error( $id ) ) {
			$warnings[] = $name . ': ' . $id->get_error_message();
			continue;
		}
		$state['posts'][]      = $id;
		$map['media'][ $name ] = wir_mittendrin_import_media_entry( $id );
	}

	// 2. Formulare – Empfänger ist die Admin-Adresse dieser Installation, nie die des Vereins.
	foreach ( $site['forms'] as $form ) {
		$id = \WirMittendrin\Core\Modules\Forms\Kinds::create( $form['kind'], $form['title'] );
		if ( is_wp_error( $id ) || ! $id ) {
			$warnings[] = 'Formular ' . $form['title'] . ' konnte nicht angelegt werden.';
			continue;
		}
		update_post_meta( $id, 'wm_recipients', (string) get_option( 'admin_email' ) );
		update_post_meta( $id, WIR_MITTENDRIN_IMPORT_META, WIR_MITTENDRIN_IMPORT_SOURCE );
		update_post_meta( $id, WIR_MITTENDRIN_IMPORT_HASH, wir_mittendrin_import_hash( get_post( $id ) ) );
		$state['posts'][]             = (int) $id;
		$map['forms'][ $form['key'] ] = (int) $id;
	}

	// 3. Synchronisierte Vorlagen (wiederkehrende Abschnitte der alten Seite).
	foreach ( $site['blocks'] as $block ) {
		$id                             = wir_mittendrin_import_insert(
			array(
				'post_type'    => 'wp_block',
				'post_title'   => $block['title'],
				'post_content' => wir_mittendrin_import_render( $block['content'], $map ),
			)
		);
		$state['posts'][]               = $id;
		$map['blocks'][ $block['key'] ] = $id;
	}

	// 4. Seiten.
	$menu = array();
	foreach ( $site['pages'] as $page ) {
		$id = wir_mittendrin_import_kept( 'page', $page['slug'] );
		if ( $id ) {
			$warnings[] = 'Seite „' . $page['title'] . '“ aus dem früheren Import behalten (von dir geändert).';
		} else {
			$id = wir_mittendrin_import_insert(
				array(
					'post_type'     => 'page',
					'post_name'     => $page['slug'],
					'post_title'    => $page['title'],
					'post_content'  => wir_mittendrin_import_render( $page['content'], $map ),
					'page_template' => $page['template'] ?? '',
				)
			);
		}
		$state['posts'][]              = $id;
		$map['pages'][ $page['slug'] ] = $id;
		if ( ! empty( $page['front'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $id );
		}
		if ( 'impressum' === $page['slug'] ) {
			// Link „Impressum“ im Fußbereich (Vereinsdaten › Rechtliches, ab Theme 0.8.1).
			$site['organization']['imprint_page'] = $id;
		}
		if ( ! empty( $page['privacy'] ) ) {
			update_option( 'wp_page_for_privacy_policy', $id );
		}
		if ( ! empty( $page['menu'] ) ) {
			$menu[ (int) $page['menu'] ] = array( $id, $page['title'] );
		}
	}//end foreach

	// 5. Förderprojekte.
	foreach ( $site['projects'] as $project ) {
		$kept = wir_mittendrin_import_kept( 'vw_project', $project['slug'] );
		if ( $kept ) {
			$map['projects'][ $project['slug'] ] = $kept;
			$warnings[]                          = 'Projekt „' . $project['title'] . '“ aus dem früheren Import behalten (von dir geändert).';
			continue;
		}
		$id                                  = wir_mittendrin_import_insert(
			array(
				'post_type'    => 'vw_project',
				'post_name'    => $project['slug'],
				'post_title'   => $project['title'],
				'post_excerpt' => $project['excerpt'],
				'post_content' => wir_mittendrin_import_render( $project['content'], $map ),
			)
		);
		$state['posts'][]                    = $id;
		$map['projects'][ $project['slug'] ] = $id;
		wp_set_object_terms( $id, $project['status'], 'vw_project_status' );
		if ( isset( $map['media'][ $project['image'] ] ) ) {
			set_post_thumbnail( $id, $map['media'][ $project['image'] ]['id'] );
		}
		update_post_meta( $id, WIR_MITTENDRIN_IMPORT_HASH, wir_mittendrin_import_hash( get_post( $id ) ) );
	}//end foreach

	// 6. Vorstand (Name und Funktion wie auf der alten Seite; keine Kontaktdaten, keine Fotos).
	foreach ( $site['people'] as $person ) {
		if ( wir_mittendrin_import_kept( 'vw_person', $person['name'] ) ) {
			continue;
		}
		$id               = wir_mittendrin_import_insert(
			array(
				'post_type'  => 'vw_person',
				'post_title' => $person['name'],
				'menu_order' => (int) $person['order'],
			)
		);
		$state['posts'][] = $id;
		update_post_meta( $id, 'wm_role_title', $person['role'] );
		update_post_meta( $id, 'wm_publish_email', false );
		update_post_meta( $id, 'wm_publish_phone', false );
		update_post_meta( $id, 'wm_detail_page', false );
		wp_set_object_terms( $id, 'vorstand', 'vw_person_group' );
	}

	// 6a. Fassungen in Einfacher und Leichter Sprache (nicht im Menü), Zuordnung an der Originalseite.
	$languages = wir_mittendrin_import_languages( (array) ( $site['language_pages'] ?? array() ), $map, $state['posts'], $warnings );

	// 6b. Interne Links, deren Zielseite beim ersten Durchgang noch fehlte (synchronisierte Vorlagen,
	// Seiten vor ihrer Zielseite). Behaltene, von dir geänderte Inhalte werden nicht angefasst.
	$map['final'] = true;
	// Ohne Revision: Sie würde die Zuordnung (`wm_*`) mitnehmen und beim Entfernen als Verwendung zählen.
	add_filter( 'wp_revisions_to_keep', '__return_zero' );
	foreach ( $state['posts'] as $post_id ) {
		$post = get_post( $post_id );
		if ( ! $post || ! str_contains( $post->post_content, '{{page:' ) ) {
			continue;
		}
		if ( get_post_meta( $post->ID, WIR_MITTENDRIN_IMPORT_HASH, true ) !== wir_mittendrin_import_hash( $post ) ) {
			continue;
		}
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $post->ID,
					'post_content' => wir_mittendrin_import_render( $post->post_content, $map ),
				)
			)
		);
		update_post_meta( $post->ID, WIR_MITTENDRIN_IMPORT_HASH, wir_mittendrin_import_hash( get_post( $post->ID ) ) );
	}
	remove_filter( 'wp_revisions_to_keep', '__return_zero' );

	// 7. Hauptmenü (Kopf- und Fußbereich nutzen das zuletzt angelegte Menü).
	ksort( $menu );
	$links            = array_map(
		static fn( array $item ): string => sprintf(
			'<!-- wp:navigation-link {"label":%s,"type":"page","id":%d,"url":%s,"kind":"post-type"} /-->',
			wp_json_encode( $item[1] ),
			$item[0],
			wp_json_encode( (string) get_permalink( $item[0] ) )
		),
		$menu
	);
	$state['posts'][] = wir_mittendrin_import_insert(
		array(
			'post_type'    => 'wp_navigation',
			'post_title'   => 'Hauptmenü (Wir mittendrin)',
			'post_content' => implode( "\n", $links ),
		)
	);

	// 8. Webseite, Design, Vereinsdaten, Spenden.
	update_option( 'blogname', $site['title'] );
	update_option( 'blogdescription', $site['tagline'] );
	if ( isset( $map['media']['logo.png'] ) ) {
		update_option( 'site_logo', $map['media']['logo.png']['id'] );
	}
	if ( isset( $map['media']['logo-icon.png'] ) ) {
		// Bildzeichen für dunkle Flächen (Fußbereich), wie auf der bisherigen Seite.
		$site['organization']['logo_dark'] = $map['media']['logo-icon.png']['id'];
	}
	flush_rewrite_rules();
	$design_before = \WirMittendrin\Theme\Design\DesignManager::active();
	$design        = \WirMittendrin\Theme\Design\DesignManager::switch_to( $site['design'] );
	if ( is_wp_error( $design ) ) {
		$warnings[] = 'Design: ' . $design->get_error_message();
	}
	$store  = \WirMittendrin\Kernel\V1\Kernel::instance()->store;
	$before = array();
	// Werkzeugleiste mit „Einfache und Leichte Sprache“ (ab 0.10.3.1); vorheriger Stand für das Entfernen.
	$sections = isset( $site['toolbar'] ) ? array( 'organization', 'layout', 'donations', 'toolbar' ) : array( 'organization', 'layout', 'donations' );
	foreach ( $sections as $section ) {
		$before[ $section ] = $store->published( $section );
		// Platzhalter auch in Einstellungen auflösen (z. B. Knopf „Jetzt spenden“ im Kopfbereich).
		array_walk_recursive(
			$site[ $section ],
			static function ( &$value ) use ( $map ): void {
				if ( is_string( $value ) && str_contains( $value, '{{' ) ) {
					$value = wir_mittendrin_import_render( $value, $map );
				}
			}
		);
		try {
			wir_mittendrin_import_store( $section, $site[ $section ] );
		} catch ( Throwable $e ) {
			$warnings[] = $section . ': ' . $e->getMessage();
		}
	}

	// Zustand für das Entfernen (gemeinsames Verfahren der Demo-Inhalte): was der Import geändert
	// hat und wie es vorher war.
	$applied  = array();
	$previous = array();
	foreach ( $before as $section => $values ) {
		foreach ( $store->published( $section ) as $key => $value ) {
			if ( ( $values[ $key ] ?? null ) !== $value ) {
				$applied[ $section ][ $key ]  = $value;
				$previous[ $section ][ $key ] = $values[ $key ] ?? null;
			}
		}
	}
	\WirMittendrin\Core\Demo\DemoSets::save_state(
		WIR_MITTENDRIN_IMPORT_SET,
		array(
			'imported'          => $state['imported'],
			'previous'          => array_merge( $state['previous'], array( 'design' => $design_before ) ),
			'design_switched'   => true === $design ? $site['design'] : '',
			'options_after'     => array(
				'blogname'        => (string) get_option( 'blogname' ),
				'blogdescription' => (string) get_option( 'blogdescription' ),
			),
			'settings'          => $applied,
			'settings_previous' => $previous,
		)
	);
	wir_mittendrin_import_convert();
	return array(
		'created'  => array(
			'Seiten'                   => count( $site['pages'] ),
			'Förderprojekte'           => count( $site['projects'] ),
			'Vorstandsmitglieder'      => count( $site['people'] ),
			'Formulare'                => count( $map['forms'] ),
			'Synchronisierte Vorlagen' => count( $map['blocks'] ),
			'Bilder und Dokumente'     => count( $map['media'] ),
			'Sprachfassungen'          => $languages['pages'],
			'Zuordnungen'              => $languages['assigned'],
		),
		'warnings' => $warnings,
	);
}

/**
 * Weiterleitungen als CSV für das Plugin „Redirection“ (Spalten source, target, regex, code).
 * Ziele von Dateien werden über die importierten Medien aufgelöst; fehlt ein Medium, entfällt die Zeile.
 *
 * @return list<array{0:string,1:string,2:int,3:int}>
 */
function wir_mittendrin_import_redirects(): array {
	$site = wir_mittendrin_import_site();
	$rows = array();
	foreach ( (array) ( $site['redirects'] ?? array() ) as $redirect ) {
		$target = (string) $redirect['target'];
		if ( preg_match( '/^\{\{url:(.+)\}\}$/', $target, $m ) ) {
			$ids    = get_posts(
				array(
					'post_type'      => 'attachment',
					'post_status'    => 'inherit',
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'meta_key'       => '_wir_mittendrin_import_name', // phpcs:ignore WordPress.DB.SlowDBQuery
					'meta_value'     => $m[1], // phpcs:ignore WordPress.DB.SlowDBQuery
				)
			);
			$target = $ids ? (string) wp_make_link_relative( (string) wp_get_attachment_url( $ids[0] ) ) : '';
		}
		if ( '' !== $target ) {
			$rows[] = array( (string) $redirect['source'], $target, 0, 301 );
		}
	}
	return $rows;
}

add_action(
	'admin_post_wir_mittendrin_import_redirects',
	static function (): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Keine Berechtigung.', '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'wir_mittendrin_import_redirects' );
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="weiterleitungen-wir-mittendrin.csv"' );
		$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		fputcsv( $out, array( 'source', 'target', 'regex', 'code' ) );
		foreach ( wir_mittendrin_import_redirects() as $row ) {
			fputcsv( $out, $row );
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
);

add_action(
	'admin_menu',
	static function (): void {
		add_management_page( 'Wir mittendrin importieren', 'Wir mittendrin importieren', 'manage_options', 'wir-mittendrin-import', 'wir_mittendrin_import_screen' );
	}
);

/**
 * Liste für den Bildschirm.
 *
 * @param list<array<string,mixed>> $items Einträge (Remover).
 */
function wir_mittendrin_import_list( array $items ): string {
	$reasons = array(
		'changed' => 'von dir geändert',
		'used'    => 'wird noch verwendet',
	);
	$out     = '<ul style="list-style:disc;margin-left:2em">';
	foreach ( array_slice( $items, 0, 60 ) as $item ) {
		$extra = isset( $reasons[ $item['reason'] ] ) ? ' – ' . $reasons[ $item['reason'] ] . ( $item['usedIn'] ? ': ' . implode( ', ', $item['usedIn'] ) : '' ) : '';
		$out  .= '<li>' . esc_html( $item['title'] . ' (' . $item['type'] . ')' . $extra ) . '</li>';
	}
	return $out . ( count( $items ) > 60 ? '<li>… und ' . esc_html( (string) ( count( $items ) - 60 ) ) . ' weitere</li>' : '' ) . '</ul>';
}

/**
 * Sprachfassungen für die Vorschau, nach Ausgangsseite gruppiert (Listenpunkte).
 *
 * @param list<array<string,mixed>> $pages Sprachfassungen.
 */
function wir_mittendrin_import_language_list( array $pages ): string {
	if ( ! $pages ) {
		return '';
	}
	$groups = array();
	foreach ( $pages as $page ) {
		$base                             = (string) preg_replace( '/ – (Einfache|Leichte) Sprache$/u', '', (string) $page['title'] );
		$groups[ $base ][ $page['form'] ] = 'easy' === $page['form'] ? 'Leichte Sprache' : 'Einfache Sprache';
	}
	$items = array();
	foreach ( $groups as $base => $forms ) {
		ksort( $forms );
		$items[] = $base . ' (' . implode( ', ', array_reverse( $forms ) ) . ')';
	}
	return '<li>' . esc_html( count( $pages ) . ' Fassungen in Einfacher und Leichter Sprache, als Entwurf zur Prüfung (nicht im Menü): ' . implode( '; ', $items ) ) . '</li>';
}

/**
 * Formular mit einer Aktion.
 *
 * @param string $action Aktion.
 * @param string $label  Beschriftung.
 * @param string $extra  Zusätzliches HTML vor dem Knopf.
 * @param string $class  CSS-Klasse des Knopfs.
 */
function wir_mittendrin_import_form( string $action, string $label, string $extra = '', string $class = 'button' ): string {
	return '<form method="post">' . wp_nonce_field( 'wir_mittendrin_import', '_wpnonce', true, false )
		. '<input type="hidden" name="wir_mittendrin_import_action" value="' . esc_attr( $action ) . '">' . $extra
		. '<p><button class="' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></p></form>';
}

/**
 * Bildschirm unter Werkzeuge.
 */
function wir_mittendrin_import_screen(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$site    = wir_mittendrin_import_site();
	$ready   = ! wir_mittendrin_import_missing();
	$message = '';
	if ( $ready ) {
		wir_mittendrin_import_convert();
	}
	if ( isset( $_POST['wir_mittendrin_import_action'] ) && check_admin_referer( 'wir_mittendrin_import' ) && $ready ) {
		$action = sanitize_key( wp_unslash( $_POST['wir_mittendrin_import_action'] ) );
		try {
			if ( 'import' === $action && ! wir_mittendrin_import_unchanged() ) {
				$result  = wir_mittendrin_import_import();
				$message = '<div class="notice notice-success"><p><strong>Import abgeschlossen.</strong> ';
				foreach ( $result['created'] as $label => $n ) {
					$message .= esc_html( $n . ' ' . $label ) . ' · ';
				}
				$message = rtrim( $message, ' · ' ) . '</p>';
				if ( $result['warnings'] ) {
					$message .= '<p>Hinweise: ' . esc_html( implode( '; ', $result['warnings'] ) ) . '</p>';
				}
				$message .= '<p><a class="button button-primary" href="' . esc_url( home_url( '/' ) ) . '">Webseite ansehen</a></p></div>';
			} elseif ( 'supplement' === $action && wir_mittendrin_import_unchanged() && wir_mittendrin_import_languages_missing() ) {
				$result  = wir_mittendrin_import_supplement();
				$message = '<div class="notice notice-success"><p><strong>Sprachfassungen ergänzt.</strong> '
					. esc_html( $result['created']['Sprachfassungen'] . ' Seiten angelegt · ' . $result['created']['Zuordnungen'] . ' Zuordnungen gesetzt' ) . '</p>';
				if ( $result['warnings'] ) {
					$message .= '<p>Hinweise: ' . esc_html( implode( '; ', $result['warnings'] ) ) . '</p>';
				}
				$message .= '</div>';
			} elseif ( 'remove' === $action ) {
				$result  = \WirMittendrin\Core\Demo\Remover::remove( WIR_MITTENDRIN_IMPORT_SET );
				$message = '<div class="notice notice-success"><p><strong>' . esc_html( $result['removed'] . ' importierte Inhalte in den Papierkorb gelegt.' ) . '</strong>'
					. ( $result['restored'] ? ' Zurückgesetzt: ' . esc_html( implode( ', ', $result['restored'] ) ) . '.' : '' ) . '</p></div>';
			} elseif ( 'remove_media' === $action && ! empty( $_POST['wir_mittendrin_import_confirm'] ) ) {
				$result  = \WirMittendrin\Core\Demo\Remover::remove_media( WIR_MITTENDRIN_IMPORT_SET );
				$message = '<div class="notice notice-success"><p><strong>' . esc_html( $result['removed'] . ' Bilder und Dokumente gelöscht.' ) . '</strong></p></div>';
			} elseif ( 'adopt' === $action ) {
				$kept    = array_column( \WirMittendrin\Core\Demo\Remover::preview( WIR_MITTENDRIN_IMPORT_SET )['kept'], 'id' );
				$count   = \WirMittendrin\Core\Demo\Remover::adopt( $kept );
				$message = '<div class="notice notice-success"><p>' . esc_html( $count . ' Inhalte gehören jetzt dir und werden vom Entfernen nicht mehr erfasst.' ) . '</p></div>';
			}//end if
		} catch ( Throwable $e ) {
			$message = '<div class="notice notice-error"><p>' . esc_html( 'Fehler: ' . $e->getMessage() ) . '</p></div>';
		}//end try
	}//end if

	echo '<div class="wrap"><h1>Wir mittendrin importieren</h1>';
	echo wp_kses_post( $message );
	echo '<p>Dieses Werkzeug legt die Inhalte der bisherigen Vereinsseite <strong>www.wir-mittendrin.de</strong> mit den Wir-mittendrin-Bausteinen an. Es ist für eine <strong>Testinstallation</strong> gedacht.</p>';
	if ( 'production' === wp_get_environment_type() ) {
		echo '<div class="notice notice-warning inline"><p>Diese Installation ist als Produktivseite gekennzeichnet. Importiere nur, wenn es sich um eine Testseite handelt.</p></div>';
	}
	if ( ! $ready ) {
		echo '<div class="notice notice-error inline"><p>Bitte zuerst aktivieren: ' . esc_html( implode( ', ', wir_mittendrin_import_missing() ) ) . '.</p></div>';
	}
	echo '<p>Stand der Inhalte: ' . esc_html( wp_date( 'j. F Y, H:i', strtotime( (string) $site['source']['fetched'] ) ) ) . ' Uhr (gelesen von ' . esc_html( $site['source']['url'] ) . ').</p>';

	$preview = $ready ? \WirMittendrin\Core\Demo\Remover::preview( WIR_MITTENDRIN_IMPORT_SET ) : array(
		'remove'    => array(),
		'kept'      => array(),
		'media'     => array(),
		'keptMedia' => array(),
	);
	if ( ! $ready || ! wir_mittendrin_import_unchanged() ) {
		echo '<h2>Was angelegt wird</h2><ul style="list-style:disc;margin-left:2em">';
		echo '<li>' . esc_html( count( $site['pages'] ) ) . ' Seiten: ' . esc_html( implode( ', ', array_column( $site['pages'], 'title' ) ) ) . '</li>';
		echo '<li>' . esc_html( count( $site['projects'] ) ) . ' Förderprojekte: ' . esc_html( implode( ', ', array_column( $site['projects'], 'title' ) ) ) . '</li>';
		echo '<li>Vorstand: ' . esc_html( count( $site['people'] ) ) . ' Personen (Name und Funktion, keine Kontaktdaten)</li>';
		echo '<li>Kontaktformular und Mitgliedschaftsanfrage (Empfänger: ' . esc_html( (string) get_option( 'admin_email' ) ) . ')</li>';
		echo '<li>Spendenbox mit Bankverbindung, QR-Code und PayPal-Link; 2 Dokumente zum Herunterladen</li>';
		echo '<li>' . esc_html( count( $site['media'] ) ) . ' Bilder und Dokumente in der Mediathek</li>';
		echo wir_mittendrin_import_language_list( (array) ( $site['language_pages'] ?? array() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- intern escaped.
		echo '</ul>';
		echo '<h2>Was geändert wird</h2><p>Titel und Untertitel der Webseite, Logo, Startseite, Seite für die Datenschutzerklärung, Vereinsdaten, Spendeneinstellungen, Schaltfläche im Kopfbereich, die Werkzeugleiste (eingeschaltet, mit „Einfache und Leichte Sprache“) und das Design (→ „Tradition“; das bisherige Design wird gesichert). Beim Entfernen geht all das auf den Stand vor dem Import zurück, soweit du es nicht selbst geändert hast.</p>';
		if ( $ready ) {
			echo wir_mittendrin_import_form( 'import', 'Jetzt importieren', '', 'button button-primary button-hero' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- intern escaped.
		}
	}
	$missing = $ready && wir_mittendrin_import_unchanged() ? wir_mittendrin_import_languages_missing() : array();
	if ( $missing ) {
		echo '<h2>Sprachfassungen ergänzen</h2><p>Dieses Paket enthält Fassungen in Einfacher und Leichter Sprache, die in dieser Installation fehlen. Angelegt wird nur, was fehlt:</p><ul style="list-style:disc;margin-left:2em">';
		echo wir_mittendrin_import_language_list( $missing ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- intern escaped.
		echo '</ul><p>Die Fassungen werden den Originalseiten zugeordnet, wenn dort noch keine Fassung eingetragen ist. Die Werkzeugleiste wird mit „Einfache und Leichte Sprache“ eingeschaltet. Originalseiten, Menü, Startseite, Bilder und übrige Einstellungen bleiben unverändert. Beim Entfernen werden auch die Fassungen erfasst.</p>';
		echo wir_mittendrin_import_form( 'supplement', 'Sprachfassungen ergänzen', '', 'button button-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- intern escaped.
	}
	if ( $preview['remove'] ) {
		echo '<h2>Entfernen</h2><p>' . esc_html( count( $preview['remove'] ) ) . ' unveränderte Inhalte kommen in den Papierkorb:</p>';
		echo wir_mittendrin_import_list( $preview['remove'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- intern escaped.
		echo wir_mittendrin_import_form( 'remove', 'In den Papierkorb legen' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- intern escaped.
	}
	if ( $preview['kept'] ) {
		echo '<h2>Bleibt stehen</h2>';
		echo wir_mittendrin_import_list( $preview['kept'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- intern escaped.
		echo wir_mittendrin_import_form( 'adopt', 'Als eigene Inhalte übernehmen' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- intern escaped.
	}
	if ( ! $preview['remove'] && $preview['media'] ) {
		echo '<h2>Ungenutzte Bilder und Dokumente</h2><p>' . esc_html( count( $preview['media'] ) ) . ' Dateien aus dem Import werden nirgends mehr verwendet. Sie werden erst gelöscht, wenn du es bestätigst – endgültig; Seiten aus dem Papierkorb haben danach keine Bilder mehr.</p>';
		echo wir_mittendrin_import_form( 'remove_media', 'Bilder und Dokumente löschen', '<p><label><input type="checkbox" name="wir_mittendrin_import_confirm" value="1" required> Ja, endgültig löschen</label></p>', 'button button-link-delete' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- intern escaped.
	}

	if ( $ready && wir_mittendrin_import_unchanged() ) {
		$rows = wir_mittendrin_import_redirects();
		echo '<h2>Weiterleitungen</h2><p>Die Seiten behalten ihre Adressen. Umgeleitet werden nur Dokumente, der Logo-Download und die alte Sitemap (' . esc_html( count( $rows ) ) . ' Einträge). Die Datei lässt sich im Plugin „Redirection“ unter „Import/Export“ einlesen; alternativ richtet der Hoster die Umleitungen ein.</p>';
		echo '<p><a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=wir_mittendrin_import_redirects' ), 'wir_mittendrin_import_redirects' ) ) . '">Weiterleitungen als CSV herunterladen</a></p>';
	}
	echo '<h2>Bitte prüfen</h2><ul style="list-style:disc;margin-left:2em">';
	foreach ( (array) $site['review'] as $item ) {
		echo '<li>' . esc_html( $item ) . '</li>';
	}
	echo '</ul></div>';
}

/**
 * Liegt ein unveränderter Import vor (dann erst entfernen, nicht doppelt anlegen)?
 */
function wir_mittendrin_import_unchanged(): bool {
	foreach ( \WirMittendrin\Core\Demo\DemoSets::items( WIR_MITTENDRIN_IMPORT_SET, false ) as $post ) {
		if ( \WirMittendrin\Core\Demo\Fingerprint::unchanged( $post ) ) {
			return true;
		}
	}
	return false;
}
