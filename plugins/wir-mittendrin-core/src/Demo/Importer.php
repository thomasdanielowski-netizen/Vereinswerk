<?php
/**
 * Demo-Webseite importieren (A37.20/21, ADR-011, ADR-021).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Demo;

use DateTimeImmutable;
use WirMittendrin\Core\Modules\Events\Occurrences;
use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Kernel\V1\Transfer\SettingsTransfer;
use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Legt ein Demo-Set aus seinem Manifest an. Grundregeln:
 *
 * - Nichts Vorhandenes wird überschrieben: Seiten mit einer schon vergebenen Adresse
 *   werden übersprungen (Links zeigen dann auf die vorhandene Seite); Startseite, Logo
 *   und Einstellungen werden nur gesetzt, wo noch nichts gewählt ist.
 * - Alles Angelegte trägt `_wir_mittendrin_demo = {set}` und einen Fingerabdruck.
 * - Vorher werden Design und Einstellungen gesichert; der Zustand (vorherige Optionen,
 *   übernommene Werte) wird gespeichert, damit das Entfernen alles zurücknehmen kann.
 *
 * Platzhalter in Inhalten: `{{img:key}}` (große Fassung), `{{url:key}}`, `{{id:key}}`,
 * `{{page:adresse}}`, `{{post:adresse}}`, `{{entry:key}}` (Adresse eines Moduleintrags),
 * `{{form:key}}`, `{{home}}`, `{{theme}}` (Theme-Ordner), `{{date:+3 weeks|saturday this week}}` (Y-m-d).
 * In Metadaten verweist `@key` auf einen Moduleintrag, `@media:key` auf ein Bild.
 */
final class Importer {

	/**
	 * Zuordnungen während des Imports.
	 *
	 * @var array<string,array<string,mixed>>
	 */
	private array $map = array(
		'media'   => array(),
		'forms'   => array(),
		'pages'   => array(),
		'posts'   => array(),
		'entries' => array(),
	);

	/**
	 * Angelegte IDs.
	 *
	 * @var int[]
	 */
	private array $created = array();

	/**
	 * Meldungen.
	 *
	 * @var string[]
	 */
	private array $notes = array();

	/**
	 * Konstruktor.
	 *
	 * @param array<string,mixed> $manifest Manifest (mit `id` und `dir`).
	 */
	private function __construct( private readonly array $manifest ) {}

	/**
	 * Set importieren.
	 *
	 * @param string $id     Set-Kennung.
	 * @param bool   $design Zum Design des Sets wechseln.
	 * @return array<string,mixed>|WP_Error Bericht.
	 */
	public static function run( string $id, bool $design = true ) {
		$manifest = DemoSets::manifest( $id );
		if ( null === $manifest ) {
			return new WP_Error( 'wir_mittendrin_demo_unknown', __( 'This demo website does not exist.', 'wir-mittendrin-core' ), array( 'status' => 404 ) );
		}
		if ( DemoSets::items( $id ) ) {
			return new WP_Error( 'wir_mittendrin_demo_installed', __( 'This demo website has already been imported. Remove it first if you want to import it again.', 'wir-mittendrin-core' ), array( 'status' => 409 ) );
		}
		$importer = new self( $manifest );
		return $importer->import( $design );
	}

	/**
	 * Ablauf.
	 *
	 * @param bool $switch_design Zum Design des Sets wechseln.
	 * @return array<string,mixed>
	 */
	private function import( bool $switch_design ): array {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$set   = (string) $this->manifest['id'];
		$state = array(
			'imported' => current_time( 'mysql', true ),
			'user'     => get_current_user_id(),
			'previous' => array(
				'show_on_front'              => (string) get_option( 'show_on_front' ),
				'page_on_front'              => (int) get_option( 'page_on_front' ),
				'page_for_posts'             => (int) get_option( 'page_for_posts' ),
				'wp_page_for_privacy_policy' => (int) get_option( 'wp_page_for_privacy_policy' ),
				'site_logo'                  => (int) get_option( 'site_logo' ),
				'blogname'                   => (string) get_option( 'blogname' ),
				'blogdescription'            => (string) get_option( 'blogdescription' ),
				'design'                     => self::design_manager() ? \WirMittendrin\Theme\Design\DesignManager::active() : '',
			),
			'settings' => array(),
			'skipped'  => array(),
		);

		// Sprechende Adressen, damit alle Links gleich in ihrer endgültigen Form entstehen.
		if ( '' === (string) get_option( 'permalink_structure' ) ) {
			global $wp_rewrite;
			$wp_rewrite->set_permalink_structure( '/%postname%/' );
			$state['previous']['permalink_structure'] = '';
		}

		$design = (string) ( $this->manifest['design'] ?? '' );
		if ( $switch_design && '' !== $design && self::design_manager() && \WirMittendrin\Theme\Design\DesignManager::active() !== $design ) {
			\WirMittendrin\Theme\Design\DesignManager::backup( \WirMittendrin\Theme\Design\DesignManager::active(), 'demo' );
			$switched = \WirMittendrin\Theme\Design\DesignManager::switch_to( $design );
			if ( true === $switched ) {
				$state['design_switched'] = $design;
			} else {
				$this->notes[] = __( 'The design could not be switched.', 'wir-mittendrin-core' );
			}
		}

		$this->media();
		$this->forms();
		$this->entries();
		$this->pages();
		$this->posts();
		$this->second_pass();
		$this->menu();
		$this->options();
		$state['drafted']       = $this->hide_sample_post();
		$state['options_after'] = $this->site_title();
		$state['settings']      = $this->settings();

		foreach ( $this->created as $post_id ) {
			Fingerprint::mark( $post_id, $set );
		}
		$state['skipped'] = $this->notes;
		DemoSets::save_state( $set, $state );
		flush_rewrite_rules( false );

		/**
		 * Eine Demo-Webseite wurde importiert.
		 *
		 * @param string $set     Set-Kennung.
		 * @param int[]  $created Angelegte Beiträge und Bilder.
		 */
		do_action( 'wir_mittendrin_demo_imported', $set, $this->created );

		return array(
			'set'     => $set,
			'created' => count( $this->created ),
			'pages'   => count( array_filter( $this->map['pages'], static fn( $page ): bool => $page['created'] ) ),
			'media'   => count( $this->map['media'] ),
			'entries' => count( $this->map['entries'] ),
			'notes'   => $this->notes,
		);
	}

	/**
	 * Bildqualität der Zwischengrößen von Demo-Bildern (P-5, Freigabe 20). WordPress nimmt für WebP
	 * sonst 86. Die Demo-Fotos sind damit in 768 px 110–190 KB groß; auf der simulierten
	 * Mobilverbindung liegt der LCP dann über 2,5 s (Phase 8-3). Gilt nur während des Demo-Imports;
	 * Bilder, die ein Verein selbst hochlädt, bleiben unverändert.
	 */
	public const IMAGE_QUALITY = 70;

	/**
	 * Qualität für Demo-Bilder (Filter `wp_editor_set_quality`, nur während media()).
	 *
	 * @return int
	 */
	public static function image_quality(): int {
		return self::IMAGE_QUALITY;
	}

	/**
	 * Bilder und Dokumente in die Mediathek übernehmen.
	 */
	private function media(): void {
		add_filter( 'wp_editor_set_quality', array( self::class, 'image_quality' ), 20 );
		try {
			$this->media_files();
		} finally {
			remove_filter( 'wp_editor_set_quality', array( self::class, 'image_quality' ), 20 );
		}
	}

	/**
	 * Dateien des Sets einzeln übernehmen.
	 */
	private function media_files(): void {
		foreach ( (array) ( $this->manifest['media'] ?? array() ) as $key => $info ) {
			$file = (string) ( $info['file'] ?? '' );
			$path = realpath( $this->manifest['dir'] . '/' . $file );
			// Nur Dateien des Sets oder des gemeinsamen Ordners `_shared` neben den Sets.
			if ( ! $path || ! str_starts_with( $path, (string) realpath( dirname( $this->manifest['dir'] ) ) . DIRECTORY_SEPARATOR ) || ! is_readable( $path ) ) {
				continue;
			}
			$check = wp_check_filetype_and_ext( $path, basename( $path ) );
			if ( empty( $check['type'] ) ) {
				continue;
			}
			$upload = wp_upload_bits( basename( $path ), null, (string) file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei des Plugins.
			if ( ! empty( $upload['error'] ) ) {
				continue;
			}
			$id = wp_insert_attachment(
				array(
					'post_mime_type' => (string) $check['type'],
					'post_title'     => (string) ( $info['title'] ?? pathinfo( $path, PATHINFO_FILENAME ) ),
					'post_excerpt'   => (string) ( $info['caption'] ?? '' ),
					'post_content'   => (string) ( $info['credit'] ?? '' ),
					'post_status'    => 'inherit',
				),
				$upload['file']
			);
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
			update_post_meta( $id, '_wp_attachment_image_alt', (string) ( $info['alt'] ?? '' ) );
			$this->created[]            = (int) $id;
			$large                      = wp_get_attachment_image_url( $id, 'large' );
			$this->map['media'][ $key ] = array(
				'id'    => (int) $id,
				'url'   => (string) wp_get_attachment_url( $id ),
				'large' => $large ? (string) $large : (string) wp_get_attachment_url( $id ),
			);
		}//end foreach
	}

	/**
	 * Formulare (Modul „Formulare“).
	 */
	private function forms(): void {
		if ( ! class_exists( '\WirMittendrin\Core\Modules\Forms\Kinds' ) || ! post_type_exists( 'vw_form' ) ) {
			return;
		}
		foreach ( (array) ( $this->manifest['forms'] ?? array() ) as $form ) {
			$id = \WirMittendrin\Core\Modules\Forms\Kinds::create( (string) ( $form['kind'] ?? 'contact' ), (string) ( $form['title'] ?? '' ) );
			if ( is_int( $id ) && $id ) {
				$this->created[]                             = $id;
				$this->map['forms'][ (string) $form['key'] ] = $id;
			}
		}
	}

	/**
	 * Einträge der Inhaltsmodule (Personen, Partner, Projekte, Termine). Verweise
	 * untereinander (`@key`) werden in einem zweiten Schritt gesetzt.
	 */
	private function entries(): void {
		$pending = array();
		foreach ( (array) ( $this->manifest['entries'] ?? array() ) as $entry ) {
			$type = (string) ( $entry['type'] ?? '' );
			if ( ! post_type_exists( $type ) ) {
				/* translators: %s: title of an entry. */
				$this->notes[] = sprintf( __( '“%s” was skipped because its module is switched off.', 'wir-mittendrin-core' ), (string) ( $entry['title'] ?? '' ) );
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'    => $type,
					'post_status'  => 'publish',
					'post_title'   => wp_slash( (string) ( $entry['title'] ?? '' ) ),
					'post_name'    => sanitize_title( (string) ( $entry['slug'] ?? '' ) ),
					'post_excerpt' => wp_slash( (string) ( $entry['excerpt'] ?? '' ) ),
					'post_content' => wp_slash( $this->content( $entry ) ),
					'menu_order'   => (int) ( $entry['order'] ?? 0 ),
				),
				true
			);
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			$this->created[] = (int) $id;
			$this->map['entries'][ (string) ( $entry['key'] ?? $id ) ] = (int) $id;
			$this->terms( (int) $id, (array) ( $entry['terms'] ?? array() ) );
			if ( ! empty( $entry['image'] ) && isset( $this->map['media'][ $entry['image'] ] ) ) {
				set_post_thumbnail( (int) $id, $this->map['media'][ $entry['image'] ]['id'] );
			}
			$pending[ (int) $id ] = (array) ( $entry['meta'] ?? array() );
		}//end foreach
		foreach ( $pending as $id => $meta ) {
			foreach ( $meta as $key => $value ) {
				if ( str_starts_with( (string) $key, 'wm_' ) ) {
					update_post_meta( $id, (string) $key, $this->resolve( $value ) );
				}
			}
			if ( 'vw_event' === get_post_type( $id ) && class_exists( Occurrences::class ) ) {
				Occurrences::sync( $id );
			}
		}
	}

	/**
	 * Seiten (nie über vorhandene Adressen).
	 */
	private function pages(): void {
		foreach ( (array) ( $this->manifest['pages'] ?? array() ) as $page ) {
			$slug     = sanitize_title( (string) ( $page['slug'] ?? '' ) );
			$existing = get_page_by_path( $slug, OBJECT, 'page' );
			if ( $existing && 'trash' !== $existing->post_status ) {
				$this->map['pages'][ $slug ] = array(
					'id'      => (int) $existing->ID,
					'created' => false,
					'page'    => $page,
				);
				/* translators: %s: page title. */
				$this->notes[] = sprintf( __( 'The page “%s” already exists and was kept; the demo page was skipped.', 'wir-mittendrin-core' ), get_the_title( $existing ) );
				continue;
			}
			$parent = (string) ( $page['parent'] ?? '' );
			$id     = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_name'    => $slug,
					'post_title'   => wp_slash( (string) ( $page['title'] ?? $slug ) ),
					'post_content' => wp_slash( $this->content( $page ) ),
					'post_parent'  => '' !== $parent ? (int) ( $this->map['pages'][ $parent ]['id'] ?? 0 ) : 0,
					'menu_order'   => (int) ( $page['menu'] ?? 0 ),
				),
				true
			);
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			if ( ! empty( $page['template'] ) ) {
				update_post_meta( (int) $id, '_wp_page_template', sanitize_key( (string) $page['template'] ) );
			}
			$this->created[]             = (int) $id;
			$this->map['pages'][ $slug ] = array(
				'id'      => (int) $id,
				'created' => true,
				'page'    => $page,
			);
		}//end foreach
	}

	/**
	 * Beiträge („Aktuelles“).
	 */
	private function posts(): void {
		foreach ( (array) ( $this->manifest['posts'] ?? array() ) as $post ) {
			$date = $this->render( (string) ( $post['date'] ?? '' ) );
			$id   = wp_insert_post(
				array(
					'post_type'    => 'post',
					'post_status'  => 'publish',
					'post_name'    => sanitize_title( (string) ( $post['slug'] ?? '' ) ),
					'post_title'   => wp_slash( (string) ( $post['title'] ?? '' ) ),
					'post_excerpt' => wp_slash( (string) ( $post['excerpt'] ?? '' ) ),
					'post_content' => wp_slash( $this->content( $post ) ),
					'post_date'    => preg_match( '/^\d{4}-\d{2}-\d{2}/', $date ) ? substr( $date, 0, 10 ) . ' 10:00:00' : '',
				),
				true
			);
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			$this->created[] = (int) $id;
			$this->map['posts'][ sanitize_title( (string) $post['slug'] ) ] = (int) $id;
			if ( ! empty( $post['image'] ) && isset( $this->map['media'][ $post['image'] ] ) ) {
				set_post_thumbnail( (int) $id, $this->map['media'][ $post['image'] ]['id'] );
			}
			if ( ! empty( $post['category'] ) ) {
				$this->terms( (int) $id, array( 'category' => array( sanitize_title( (string) $post['category'] ) => (string) $post['category'] ) ) );
			}
		}//end foreach
	}

	/**
	 * Platzhalter auflösen, deren Ziel beim ersten Durchgang noch fehlte.
	 */
	private function second_pass(): void {
		foreach ( $this->created as $id ) {
			$post = get_post( $id );
			if ( ! $post || 'attachment' === $post->post_type || ! str_contains( $post->post_content, '{{' ) ) {
				continue;
			}
			wp_update_post(
				array(
					'ID'           => $id,
					'post_content' => wp_slash( $this->render( $post->post_content, true ) ),
				)
			);
		}
	}

	/**
	 * Hauptmenü aus den Seiten mit `menu`-Position.
	 */
	private function menu(): void {
		$items = array_filter( $this->map['pages'], static fn( array $page ): bool => ! empty( $page['page']['menu'] ) );
		uasort( $items, static fn( array $a, array $b ): int => (int) $a['page']['menu'] <=> (int) $b['page']['menu'] );
		if ( ! $items || ! post_type_exists( 'wp_navigation' ) ) {
			return;
		}
		$links = array();
		foreach ( $items as $item ) {
			$links[] = sprintf(
				'<!-- wp:navigation-link {"label":%s,"type":"page","id":%d,"url":%s,"kind":"post-type"} /-->',
				wp_json_encode( (string) ( $item['page']['menu_label'] ?? get_the_title( $item['id'] ) ) ),
				$item['id'],
				wp_json_encode( (string) get_permalink( $item['id'] ) )
			);
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'wp_navigation',
				'post_status'  => 'publish',
				/* translators: %s: name of the demo club. */
				'post_title'   => wp_slash( sprintf( __( 'Main menu (demo: %s)', 'wir-mittendrin-core' ), (string) ( $this->manifest['club'] ?? '' ) ) ),
				'post_content' => wp_slash( implode( "\n", $links ) ),
			),
			true
		);
		if ( ! is_wp_error( $id ) && $id ) {
			$this->created[] = (int) $id;
		}
	}

	/**
	 * Beispielbeitrag einer frischen WordPress-Installation („Hello world!“ bzw. „Hallo Welt!“)
	 * auf Entwurf setzen, damit er nicht zwischen den Demo-Beiträgen steht (Freigabe 15). Nur,
	 * wenn er veröffentlicht und nie bearbeitet wurde; das Entfernen der Demo stellt ihn wieder
	 * her (Remover::restore_state). Andere Inhalte bleiben unberührt (ADR-021).
	 *
	 * @return array<int,array{after:string,modified:string,modified_gmt:string}> Beitrags-ID =>
	 *         Änderungszeit nach dem Umstellen und die ursprüngliche Änderungszeit.
	 */
	private function hide_sample_post(): array {
		foreach ( array( 'hello-world', 'hallo-welt' ) as $slug ) {
			$post = get_page_by_path( $slug, OBJECT, 'post' );
			if ( ! $post instanceof \WP_Post || 'publish' !== $post->post_status || $post->post_modified_gmt !== $post->post_date_gmt || '' !== (string) get_post_meta( (int) $post->ID, Fingerprint::META, true ) ) {
				continue;
			}
			$result = wp_update_post(
				array(
					'ID'          => (int) $post->ID,
					'post_status' => 'draft',
				),
				true
			);
			if ( is_wp_error( $result ) || ! $result ) {
				continue;
			}
			$after = get_post( (int) $post->ID );
			if ( ! $after instanceof \WP_Post ) {
				return array();
			}
			return array(
				(int) $post->ID => array(
					'after'        => (string) $after->post_modified_gmt,
					'modified'     => (string) $post->post_modified,
					'modified_gmt' => (string) $post->post_modified_gmt,
				),
			);
		}//end foreach
		return array();
	}

	/**
	 * Startseite, Beitragsseite, Datenschutzseite und Logo – nur, wo noch nichts gewählt ist.
	 */
	private function options(): void {
		$free = static function ( string $option ): bool {
			$id = (int) get_option( $option );
			return ! $id || ! get_post( $id ) || 'trash' === get_post_status( $id );
		};
		foreach ( $this->map['pages'] as $page ) {
			if ( ! $page['created'] ) {
				continue;
			}
			if ( ! empty( $page['page']['front'] ) && ( 'page' !== get_option( 'show_on_front' ) || $free( 'page_on_front' ) ) ) {
				update_option( 'show_on_front', 'page' );
				update_option( 'page_on_front', $page['id'] );
			}
			if ( ! empty( $page['page']['posts_page'] ) && $free( 'page_for_posts' ) ) {
				update_option( 'page_for_posts', $page['id'] );
			}
			if ( ! empty( $page['page']['privacy'] ) && $free( 'wp_page_for_privacy_policy' ) ) {
				update_option( 'wp_page_for_privacy_policy', $page['id'] );
			}
		}
		$logo = (string) ( $this->manifest['logo'] ?? '' );
		if ( '' !== $logo && isset( $this->map['media'][ $logo ] ) && $free( 'site_logo' ) ) {
			update_option( 'site_logo', $this->map['media'][ $logo ]['id'] );
		}
	}

	/**
	 * Titel und Untertitel der Webseite nur setzen, solange noch der WordPress-Standard gilt.
	 *
	 * @return array<string,string> Gesetzte Optionen (für das Zurücknehmen beim Entfernen).
	 */
	private function site_title(): array {
		$defaults = array( '', 'My WordPress Website', 'My WordPress Site', 'My Blog', 'Meine WordPress-Website', 'Meine Website', 'Mein Blog' );
		$taglines = array( '', 'Just another WordPress site', 'Eine weitere WordPress-Website' );
		$set      = array();
		$club     = (string) ( $this->manifest['club'] ?? '' );
		if ( '' !== $club && in_array( (string) get_option( 'blogname' ), $defaults, true ) ) {
			update_option( 'blogname', $club );
			$set['blogname'] = $club;
		}
		$claim = (string) ( $this->manifest['settings']['organization']['description'] ?? '' );
		if ( '' !== $claim && in_array( (string) get_option( 'blogdescription' ), $taglines, true ) ) {
			$claim = wp_trim_words( $claim, 12, '…' );
			update_option( 'blogdescription', $claim );
			$set['blogdescription'] = $claim;
		}
		return $set;
	}

	/**
	 * Einstellungen nur dort übernehmen, wo diese Webseite noch den Standard hat
	 * („Zusammenführen“); Verweise auf Bilder aus dem Set werden aufgelöst.
	 *
	 * @return array<string,array<string,mixed>> Tatsächlich geänderte Werte je Bereich.
	 */
	private function settings(): array {
		try {
			$kernel = Kernel::instance();
		} catch ( \LogicException $e ) {
			return array();
		}
		$sections = array();
		foreach ( (array) ( $this->manifest['settings'] ?? array() ) as $section => $values ) {
			if ( $kernel->registry->has_section( (string) $section ) && is_array( $values ) ) {
				$sections[ $section ] = $this->resolve( $values );
			}
		}
		$before  = array();
		$choices = array();
		$refs    = array();
		foreach ( array_keys( $sections ) as $section ) {
			$before[ $section ]  = $kernel->store->published( $section );
			$choices[ $section ] = SettingsTransfer::MERGE;
			$refs[ $section ]    = array_intersect_key( $sections[ $section ], $kernel->registry->references( $section ) );
		}
		( new SettingsTransfer( $kernel->registry, $kernel->store ) )->import( array( 'sections' => $sections ), $choices );

		// Verweis-Felder (z. B. Logo für dunkle Flächen) übernimmt der Import bewusst nicht;
		// beim Demo-Import zeigen sie auf eigene Bilder des Sets und werden gesetzt, wenn frei.
		foreach ( $refs as $section => $values ) {
			$current = $kernel->store->published( $section );
			$free    = array_filter( $values, static fn( $value, $key ): bool => empty( $current[ $key ] ) && ! empty( $value ), ARRAY_FILTER_USE_BOTH );
			if ( $free && array() === ( $kernel->store->draft( $section )['changes'] ?? array() ) ) {
				$clean = $kernel->registry->validate( $section, array_merge( $current, $free ) );
				if ( ! is_wp_error( $clean ) ) {
					$kernel->store->publish( $section, $kernel->store->save_draft( $section, $free, $kernel->store->etag( $section ) ) );
				}
			}
		}

		$applied = array();
		foreach ( array_keys( $sections ) as $section ) {
			$after = $kernel->store->published( $section );
			foreach ( $after as $key => $value ) {
				if ( ( $before[ $section ][ $key ] ?? null ) !== $value ) {
					$applied[ $section ][ $key ] = $value;
				}
			}
		}
		return $applied;
	}

	/**
	 * Begriffe setzen (neue werden als Demo gekennzeichnet).
	 *
	 * @param int                                $id    Beitrag.
	 * @param array<string,array<string,string>> $terms Taxonomie => [Slug => Name].
	 */
	private function terms( int $id, array $terms ): void {
		foreach ( $terms as $taxonomy => $list ) {
			if ( ! taxonomy_exists( (string) $taxonomy ) ) {
				continue;
			}
			$ids = array();
			foreach ( (array) $list as $slug => $name ) {
				$slug = is_string( $slug ) ? $slug : sanitize_title( (string) $name );
				$term = get_term_by( 'slug', $slug, (string) $taxonomy );
				if ( ! $term ) {
					$new = wp_insert_term( (string) $name, (string) $taxonomy, array( 'slug' => $slug ) );
					if ( is_wp_error( $new ) ) {
						continue;
					}
					update_term_meta( (int) $new['term_id'], Fingerprint::META, (string) $this->manifest['id'] );
					$ids[] = (int) $new['term_id'];
				} else {
					$ids[] = (int) $term->term_id;
				}
			}
			wp_set_object_terms( $id, $ids, (string) $taxonomy );
		}//end foreach
	}

	/**
	 * Inhalt eines Eintrags: Datei (`file`) oder Text (`content`, als Absätze).
	 *
	 * @param array<string,mixed> $item Eintrag aus dem Manifest.
	 */
	private function content( array $item ): string {
		$file = (string) ( $item['file'] ?? '' );
		if ( '' !== $file ) {
			$path = realpath( $this->manifest['dir'] . '/' . $file );
			if ( $path && str_starts_with( $path, (string) realpath( $this->manifest['dir'] ) ) && is_readable( $path ) ) {
				return $this->image_ids( $this->render( (string) file_get_contents( $path ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei des Plugins.
			}
			return '';
		}
		$text = (string) ( $item['content'] ?? '' );
		if ( '' === $text || str_contains( $text, '<!-- wp:' ) ) {
			return $this->image_ids( $this->render( $text ) );
		}
		$out = '';
		foreach ( preg_split( "/\n\s*\n/", trim( $text ) ) as $paragraph ) {
			$out .= "<!-- wp:paragraph -->\n<p>" . esc_html( trim( $paragraph ) ) . "</p>\n<!-- /wp:paragraph -->\n\n";
		}
		return trim( $out );
	}

	/**
	 * Bild- und Cover-Blöcke der Demo mit ihrem Anhang verknüpfen (`id` und `wp-image-<ID>`),
	 * wie beim Einfügen im Editor. Erst damit ergänzt WordPress `srcset`, Größen und verzögertes
	 * Laden; ohne lud die Startseite mobil 1,2 MB Bilder in voller Größe (Phase 8-3).
	 *
	 * @param string $content Blockinhalt.
	 */
	private function image_ids( string $content ): string {
		if ( ! str_contains( $content, '<!-- wp:image' ) && ! str_contains( $content, '<!-- wp:cover' ) ) {
			return $content;
		}
		$ids = array();
		foreach ( (array) ( $this->map['media'] ?? array() ) as $media ) {
			foreach ( array( 'large', 'url' ) as $key ) {
				if ( ! empty( $media[ $key ] ) && ! empty( $media['id'] ) ) {
					$ids[ (string) $media[ $key ] ] = (int) $media['id'];
				}
			}
		}
		if ( array() === $ids ) {
			return $content;
		}
		$walk = function ( array $blocks ) use ( &$walk, $ids ): array {
			foreach ( $blocks as $i => $block ) {
				if ( ! empty( $block['innerBlocks'] ) ) {
					$blocks[ $i ]['innerBlocks'] = $walk( $block['innerBlocks'] );
				}
				$name = (string) ( $block['blockName'] ?? '' );
				if ( ! in_array( $name, array( 'core/image', 'core/cover' ), true ) || ! empty( $block['attrs']['id'] ) ) {
					continue;
				}
				$url = (string) ( 'core/cover' === $name ? ( $block['attrs']['url'] ?? '' ) : '' );
				if ( '' === $url && preg_match( '/<img[^>]*\ssrc="([^"]+)"/', (string) $block['innerHTML'], $m ) ) {
					$url = html_entity_decode( $m[1] );
				}
				$id = $ids[ $url ] ?? 0;
				if ( ! $id ) {
					continue;
				}
				$blocks[ $i ]['attrs']['id'] = $id;
				$add                         = static function ( string $html ) use ( $id ): string {
					$tags = new \WP_HTML_Tag_Processor( $html );
					if ( $tags->next_tag( array( 'tag_name' => 'IMG' ) ) ) {
						$tags->add_class( 'wp-image-' . $id );
					}
					return $tags->get_updated_html();
				};
				$blocks[ $i ]['innerHTML']   = $add( (string) $block['innerHTML'] );
				foreach ( (array) $block['innerContent'] as $j => $part ) {
					if ( is_string( $part ) && str_contains( $part, '<img' ) ) {
						$blocks[ $i ]['innerContent'][ $j ] = $add( $part );
					}
				}
			}//end foreach
			return $blocks;
		};
		return serialize_blocks( $walk( parse_blocks( $content ) ) );
	}

	/**
	 * Platzhalter ersetzen.
	 *
	 * @param string $text  Text.
	 * @param bool   $last Letzter Durchgang (unbekannte Ziele werden entfernt).
	 */
	private function render( string $text, bool $last = false ): string {
		return (string) preg_replace_callback(
			'/\{\{(img|url|id|page|post|entry|form|home|theme|date)(?::([^}]+))?\}\}/',
			function ( array $m ) use ( $last ): string {
				$key = (string) ( $m[2] ?? '' );
				switch ( $m[1] ) {
					case 'img':
						return (string) ( $this->map['media'][ $key ]['large'] ?? '' );
					case 'url':
						return (string) ( $this->map['media'][ $key ]['url'] ?? '' );
					case 'id':
						return (string) ( $this->map['media'][ $key ]['id'] ?? 0 );
					case 'form':
						return (string) ( $this->map['forms'][ $key ] ?? 0 );
					case 'home':
						return untrailingslashit( home_url() );
					case 'theme':
						return get_template_directory_uri();
					case 'date':
						return $this->date( $key );
					case 'page':
						$id = (int) ( $this->map['pages'][ sanitize_title( $key ) ]['id'] ?? 0 );
						break;
					case 'post':
						$id = (int) ( $this->map['posts'][ sanitize_title( $key ) ] ?? 0 );
						break;
					default:
						$id = (int) ( $this->map['entries'][ $key ] ?? 0 );
				}//end switch
				if ( $id ) {
					return (string) get_permalink( $id );
				}
				return $last ? home_url( '/' ) : $m[0];
			},
			$text
		);
	}

	/**
	 * Relatives Datum („+5 weeks|saturday this week“) als Y-m-d.
	 *
	 * @param string $spec Angabe.
	 */
	private function date( string $spec ): string {
		$date = new DateTimeImmutable( 'today', wp_timezone() );
		foreach ( explode( '|', $spec ) as $step ) {
			$next = $date->modify( trim( $step ) );
			$date = false === $next ? $date : $next;
		}
		return $date->format( 'Y-m-d' );
	}

	/**
	 * Verweise in Metadaten und Einstellungen auflösen (`@key`, `@media:key`, `{{…}}`).
	 *
	 * @param mixed $value Wert.
	 * @return mixed
	 */
	private function resolve( $value ) {
		if ( is_array( $value ) ) {
			return array_map( array( $this, 'resolve' ), $value );
		}
		if ( ! is_string( $value ) ) {
			return $value;
		}
		if ( str_starts_with( $value, '@media:' ) ) {
			return (int) ( $this->map['media'][ substr( $value, 7 ) ]['id'] ?? 0 );
		}
		if ( str_starts_with( $value, '@' ) && 1 === preg_match( '/^@[a-z0-9-]+$/', $value ) ) {
			return (int) ( $this->map['entries'][ substr( $value, 1 ) ] ?? 0 );
		}
		return str_contains( $value, '{{' ) ? $this->render( $value, true ) : $value;
	}

	/**
	 * Theme mit Design-Manager aktiv?
	 */
	private static function design_manager(): bool {
		return class_exists( '\WirMittendrin\Theme\Design\DesignManager' );
	}
}
