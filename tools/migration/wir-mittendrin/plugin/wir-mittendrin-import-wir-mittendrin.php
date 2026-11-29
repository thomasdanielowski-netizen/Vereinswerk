<?php
/**
 * Plugin Name:       Wir-mittendrin – Import „Wir mittendrin e. V.“ (nur Testinstallation)
 * Description:       Legt die Inhalte der bisherigen Vereinsseite www.wir-mittendrin.de mit den Wir-mittendrin-Bausteinen an (Seiten, Förderprojekte, Vorstand, Spendenbox, Kontaktformular, Downloads, Menü, Vereinsdaten, Logo, Design „Tradition“). Werkzeuge › Wir mittendrin importieren. Nur für Testinstallationen.
 * Version:           {{version}}
 * Requires at least: 7.1
 * Requires PHP:      8.3
 * Author:            Wir-mittendrin-Projekt
 * License:           GPL-2.0-or-later (Code). Texte, Bilder und Dokumente: Wir mittendrin e. V.
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wir-mittendrin-import-wir-mittendrin
 *
 * Vorgriff auf Phase 7 (Migration). Alles, was das Plugin anlegt, trägt die Meta
 * `_wir_mittendrin_import` und einen Fingerabdruck. „Entfernen“ löscht nur Unverändertes; was du
 * bearbeitet hast, bleibt und wird aufgelistet.
 *
 * @package WirMittendrin
 */

defined( 'ABSPATH' ) || exit;

const WIR_MITTENDRIN_IMPORT_STATE  = 'wir_mittendrin_import_wir_mittendrin';
const WIR_MITTENDRIN_IMPORT_META   = '_wir_mittendrin_import';
const WIR_MITTENDRIN_IMPORT_HASH   = '_wir_mittendrin_import_hash';
const WIR_MITTENDRIN_IMPORT_SOURCE = 'wir-mittendrin';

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
		'meta_key'       => WIR_MITTENDRIN_IMPORT_META, // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => WIR_MITTENDRIN_IMPORT_SOURCE, // phpcs:ignore WordPress.DB.SlowDBQuery
	);
	if ( 'vw_person' === $type ) {
		$args['title'] = $slug;
	} else {
		$args['name'] = $slug;
	}
	$ids = get_posts( $args );
	return $ids ? (int) $ids[0] : 0;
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
		'/\{\{(img|id|url|form|block|home|theme|page)(?::([^}]+))?\}\}/',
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
		'media'  => array(),
		'forms'  => array(),
		'blocks' => array(),
		'pages'  => array(),
	);

	// Sprechende Adressen vor dem Anlegen, damit alle Links schon in der endgültigen Form entstehen.
	// Eine vorhandene Struktur (z. B. /index.php/%postname%/ ohne mod_rewrite) bleibt unverändert.
	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
	}

	// 1. Medien.
	foreach ( $site['media'] as $name => $info ) {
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
			$warnings[] = $name . ': ' . $id->get_error_message();
			continue;
		}
		update_post_meta( $id, WIR_MITTENDRIN_IMPORT_META, WIR_MITTENDRIN_IMPORT_SOURCE );
		if ( ! empty( $info['alt'] ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', $info['alt'] );
		}
		$state['posts'][]      = $id;
		$map['media'][ $name ] = array(
			'id'    => $id,
			'url'   => (string) wp_get_attachment_url( $id ),
			'large' => (string) ( wp_get_attachment_image_url( $id, 'large' ) ? wp_get_attachment_image_url( $id, 'large' ) : wp_get_attachment_url( $id ) ),
		);
	}//end foreach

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
		if ( wir_mittendrin_import_kept( 'vw_project', $project['slug'] ) ) {
			$warnings[] = 'Projekt „' . $project['title'] . '“ aus dem früheren Import behalten (von dir geändert).';
			continue;
		}
		$id               = wir_mittendrin_import_insert(
			array(
				'post_type'    => 'vw_project',
				'post_name'    => $project['slug'],
				'post_title'   => $project['title'],
				'post_excerpt' => $project['excerpt'],
				'post_content' => wir_mittendrin_import_render( $project['content'], $map ),
			)
		);
		$state['posts'][] = $id;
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

	// 6b. Interne Links, deren Zielseite beim ersten Durchgang noch fehlte (synchronisierte Vorlagen,
	// Seiten vor ihrer Zielseite). Behaltene, von dir geänderte Inhalte werden nicht angefasst.
	$map['final'] = true;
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
	$design = \WirMittendrin\Theme\Design\DesignManager::switch_to( $site['design'] );
	if ( is_wp_error( $design ) ) {
		$warnings[] = 'Design: ' . $design->get_error_message();
	}
	foreach ( array( 'organization', 'layout', 'donations' ) as $section ) {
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

	update_option( WIR_MITTENDRIN_IMPORT_STATE, $state, false );
	return array(
		'created'  => array(
			'Seiten'                   => count( $site['pages'] ),
			'Förderprojekte'           => count( $site['projects'] ),
			'Vorstandsmitglieder'      => count( $site['people'] ),
			'Formulare'                => count( $map['forms'] ),
			'Synchronisierte Vorlagen' => count( $map['blocks'] ),
			'Bilder und Dokumente'     => count( $map['media'] ),
		),
		'warnings' => $warnings,
	);
}

/**
 * Importierte Inhalte entfernen – nur Unverändertes.
 *
 * @return array{removed:int,kept:string[]}
 */
function wir_mittendrin_import_remove(): array {
	$state = get_option( WIR_MITTENDRIN_IMPORT_STATE );
	// Ausdrücklich alle Typen nennen: `any` lässt Typen ohne Suche aus (z. B. Personen).
	$ids   = get_posts(
		array(
			'post_type'      => array( 'attachment', 'page', 'vw_project', 'vw_person', 'vw_form', 'wp_block', 'wp_navigation' ),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => WIR_MITTENDRIN_IMPORT_META, // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => WIR_MITTENDRIN_IMPORT_SOURCE, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	$ids   = array_unique( array_map( 'intval', $ids ) );
	$kept  = array();
	$keep  = array();
	$count = 0;
	// Erst Inhalte, dann Medien (die noch von Behaltenem genutzt werden, bleiben).
	foreach ( $ids as $id ) {
		$post = get_post( $id );
		if ( ! $post || 'attachment' === $post->post_type ) {
			continue;
		}
		if ( get_post_meta( $id, WIR_MITTENDRIN_IMPORT_HASH, true ) !== wir_mittendrin_import_hash( $post ) ) {
			$kept[] = $post->post_title . ' (' . $post->post_type . ', geändert)';
			$keep[] = $post;
			continue;
		}
		wp_delete_post( $id, true );
		++$count;
	}
	foreach ( $ids as $id ) {
		$post = get_post( $id );
		if ( ! $post || 'attachment' !== $post->post_type ) {
			continue;
		}
		$used = false;
		foreach ( $keep as $other ) {
			if ( (int) get_post_thumbnail_id( $other ) === $id || str_contains( $other->post_content, 'wp-image-' . $id ) || str_contains( $other->post_content, (string) wp_get_attachment_url( $id ) ) ) {
				$used = true;
				break;
			}
		}
		if ( $used ) {
			$kept[] = $post->post_title . ' (Bild, wird noch verwendet)';
			continue;
		}
		wp_delete_attachment( $id, true );
		++$count;
	}
	// Frühere Einstellungen zurück, soweit sie auf importierte Inhalte zeigten.
	if ( is_array( $state ) ) {
		foreach ( (array) $state['previous'] as $option => $value ) {
			if ( in_array( $option, array( 'page_on_front', 'site_logo', 'wp_page_for_privacy_policy' ), true ) && get_post( (int) get_option( $option ) ) ) {
				// Zeigt auf etwas Behaltenes oder Eigenes.
				continue;
			}
			update_option( $option, $value );
		}
	}
	delete_option( WIR_MITTENDRIN_IMPORT_STATE );
	return array(
		'removed' => $count,
		'kept'    => $kept,
	);
}

add_action(
	'admin_menu',
	static function (): void {
		add_management_page( 'Wir mittendrin importieren', 'Wir mittendrin importieren', 'manage_options', 'wir-mittendrin-import', 'wir_mittendrin_import_screen' );
	}
);

/**
 * Bildschirm unter Werkzeuge.
 */
function wir_mittendrin_import_screen(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$site    = wir_mittendrin_import_site();
	$state   = get_option( WIR_MITTENDRIN_IMPORT_STATE );
	$message = '';
	if ( isset( $_POST['wir_mittendrin_import_action'] ) && check_admin_referer( 'wir_mittendrin_import' ) ) {
		$action = sanitize_key( wp_unslash( $_POST['wir_mittendrin_import_action'] ) );
		try {
			if ( 'import' === $action && ! $state && ! wir_mittendrin_import_missing() ) {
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
			} elseif ( 'remove' === $action ) {
				$result  = wir_mittendrin_import_remove();
				$message = '<div class="notice notice-success"><p><strong>' . esc_html( $result['removed'] . ' importierte Inhalte entfernt.' ) . '</strong></p>';
				if ( $result['kept'] ) {
					$message .= '<p>Behalten, weil du sie geändert hast oder sie noch verwendet werden:</p><ul style="list-style:disc;margin-left:2em">';
					foreach ( $result['kept'] as $item ) {
						$message .= '<li>' . esc_html( $item ) . '</li>';
					}
					$message .= '</ul>';
				}
				$message .= '</div>';
			}//end if
		} catch ( Throwable $e ) {
			$message = '<div class="notice notice-error"><p>' . esc_html( 'Fehler: ' . $e->getMessage() ) . '</p></div>';
		}//end try
		$state = get_option( WIR_MITTENDRIN_IMPORT_STATE );
	}//end if

	echo '<div class="wrap"><h1>Wir mittendrin importieren</h1>';
	echo wp_kses_post( $message );
	echo '<p>Dieses Werkzeug legt die Inhalte der bisherigen Vereinsseite <strong>www.wir-mittendrin.de</strong> mit den Wir-mittendrin-Bausteinen an. Es ist für eine <strong>Testinstallation</strong> gedacht.</p>';
	if ( 'production' === wp_get_environment_type() ) {
		echo '<div class="notice notice-warning inline"><p>Diese Installation ist als Produktivseite gekennzeichnet. Importiere nur, wenn es sich um eine Testseite handelt.</p></div>';
	}
	$missing = wir_mittendrin_import_missing();
	if ( $missing ) {
		echo '<div class="notice notice-error inline"><p>Bitte zuerst aktivieren: ' . esc_html( implode( ', ', $missing ) ) . '.</p></div>';
	}
	echo '<p>Stand der Inhalte: ' . esc_html( wp_date( 'j. F Y, H:i', strtotime( (string) $site['source']['fetched'] ) ) ) . ' Uhr (gelesen von ' . esc_html( $site['source']['url'] ) . ').</p>';

	if ( ! $state ) {
		echo '<h2>Was angelegt wird</h2><ul style="list-style:disc;margin-left:2em">';
		echo '<li>' . esc_html( count( $site['pages'] ) ) . ' Seiten: ' . esc_html( implode( ', ', array_column( $site['pages'], 'title' ) ) ) . '</li>';
		echo '<li>' . esc_html( count( $site['projects'] ) ) . ' Förderprojekte: ' . esc_html( implode( ', ', array_column( $site['projects'], 'title' ) ) ) . '</li>';
		echo '<li>Vorstand: ' . esc_html( count( $site['people'] ) ) . ' Personen (Name und Funktion, keine Kontaktdaten)</li>';
		echo '<li>Kontaktformular und Mitgliedschaftsanfrage (Empfänger: ' . esc_html( (string) get_option( 'admin_email' ) ) . ')</li>';
		echo '<li>Spendenbox mit Bankverbindung, QR-Code und PayPal-Link; 2 Dokumente zum Herunterladen</li>';
		echo '<li>' . esc_html( count( $site['media'] ) ) . ' Bilder und Dokumente in der Mediathek</li></ul>';
		echo '<h2>Was überschrieben wird</h2><p>Titel und Untertitel der Webseite, Logo, Startseite, Seite für die Datenschutzerklärung, Vereinsdaten, Spendeneinstellungen, Schaltfläche im Kopfbereich und das Design (→ „Tradition“; das bisherige Design wird gesichert).</p>';
		echo '<form method="post">';
		wp_nonce_field( 'wir_mittendrin_import' );
		echo '<input type="hidden" name="wir_mittendrin_import_action" value="import"><p><button class="button button-primary button-hero"' . ( $missing ? ' disabled' : '' ) . '>Jetzt importieren</button></p></form>';
	} else {
		echo '<p><strong>Importiert am ' . esc_html( (string) $state['imported'] ) . '.</strong></p>';
		echo '<form method="post">';
		wp_nonce_field( 'wir_mittendrin_import' );
		echo '<input type="hidden" name="wir_mittendrin_import_action" value="remove"><p><button class="button">Importierte Inhalte entfernen</button> <span class="description">Löscht nur, was du nicht geändert hast. Danach kannst du erneut importieren.</span></p></form>';
	}

	echo '<h2>Bitte prüfen</h2><ul style="list-style:disc;margin-left:2em">';
	foreach ( (array) $site['review'] as $item ) {
		echo '<li>' . esc_html( $item ) . '</li>';
	}
	echo '</ul></div>';
}
