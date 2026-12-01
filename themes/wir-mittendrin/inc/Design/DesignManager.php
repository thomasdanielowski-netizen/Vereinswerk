<?php
/**
 * Design-Manager: Designwechsel, Snapshots pro Design, Entwurfsebene, Vorschau (Spike S2, ADR-005, Q1).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Design;

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Theme;
use WP_Error;
use WP_Theme_JSON_Data;
use WP_Theme_JSON_Resolver;

defined( 'ABSPATH' ) || exit;

/**
 * Prinzip (ADR-005, fortgeschrieben in Phase 3):
 * - Ein Design liegt in `designs/{slug}/` (theme.json, design.json, design.css).
 * - Die Werkswerte des aktiven Designs werden über `wp_theme_json_data_theme` in die
 *   Theme-Ebene eingeblendet. Theme-Updates verbessern damit auch bereits aktive Designs,
 *   und die Paletten erscheinen im Editor als Theme-Werte statt als eigene Farben.
 * - Die Anpassungen eines Nutzers liegen – wie im Site Editor – im Beitrag `wp_global_styles`
 *   und enthalten nur echte Anpassungen. Beim Wechsel wird dieser Stand als Snapshot des
 *   bisherigen Designs gesichert und der Snapshot des Zieldesigns eingespielt (ohne Snapshot:
 *   leer, also Werkseinstellung). Jede Änderung erzeugt eine native Global-Styles-Revision.
 * - Zum Snapshot eines Designs gehören außerdem die Einstellungen des Bereichs `layout`
 *   (Kopf-/Fußbereich-Variante, Optionen) und im Site Editor angepasste Template Parts der
 *   Bereiche Kopf und Fuß. Ohne Snapshot gelten die Theme-Dateien.
 * - Design-Optionen (z. B. Tradition „Originalfarbe“) sind Teil-theme.json-Daten im Manifest,
 *   die über die Werkswerte gelegt werden.
 * - Die Designs sind bewusst keine Style Variations unter `styles/`: Der Wechsel läuft
 *   ausschließlich über den Design-Manager, damit Snapshots, Header/Footer-Varianten und
 *   Optionen konsistent mitwechseln.
 * - Ein Entwurf speichert nur geänderte Pfade und die Basis (Hash + Kopie) des Stands,
 *   auf dem er beruht. Hat jemand inzwischen im Site Editor dieselben Eigenschaften
 *   geändert, wird beim Veröffentlichen ein Konflikt gemeldet statt überschrieben;
 *   unabhängige Änderungen werden zusammengeführt (Q1).
 * - Die Vorschau blendet ein Design nur für die aktuelle Anfrage ein, ohne Datenbankänderung.
 */
final class DesignManager {

	public const OPTION        = 'wir_mittendrin_design_state';
	public const BACKUPS       = 'wir_mittendrin_design_backups';
	public const MAX_BACKUPS   = 10;
	public const PREVIEW_PARAM = 'vw_preview_design';
	public const PREVIEW_DRAFT = 'vw_preview_draft';
	public const NONCE_ACTION  = 'wir_mittendrin_preview_design';
	public const DEFAULT       = 'gemeinschaft';

	/**
	 * Hooks registrieren.
	 */
	public static function register(): void {
		add_filter( 'wp_theme_json_data_theme', array( self::class, 'theme_layer' ), 5 );
		add_filter( 'wp_theme_json_data_user', array( self::class, 'preview_filter' ), 20 );
		add_action( 'init', array( self::class, 'prepare_preview' ), 0 );
		add_action( 'template_redirect', array( self::class, 'preview_headers' ), 0 );
		add_filter( 'wp_robots', array( self::class, 'preview_robots' ) );
		add_filter( 'body_class', array( self::class, 'body_class' ) );
	}

	/**
	 * Verfügbare Designs aus `designs/{slug}/theme.json`.
	 *
	 * @return array<string,array{title: string, file: string, dir: string}>
	 */
	public static function designs(): array {
		static $cache = null;
		if ( null === $cache ) {
			$cache = array();
			$files = glob( Theme::path( 'designs/*/theme.json' ) );
			foreach ( false === $files ? array() : $files as $file ) {
				$data = wp_json_file_decode( $file, array( 'associative' => true ) );
				if ( ! is_array( $data ) ) {
					continue;
				}
				$dir            = dirname( $file );
				$slug           = basename( $dir );
				$cache[ $slug ] = array(
					'title' => (string) ( $data['title'] ?? $slug ),
					'file'  => $file,
					'dir'   => $dir,
				);
			}
		}
		/**
		 * Designs erweitern (z. B. ein fünftes Design, Plan §8.1). Jeder Eintrag verweist auf
		 * ein Verzeichnis mit theme.json (Pflicht), design.json und design.css (optional).
		 *
		 * @param array<string,array{title: string, file: string, dir: string}> $designs Designs.
		 */
		$designs = (array) apply_filters( 'wir_mittendrin_designs', $cache );
		// Ungültige Einträge aus dem Filter verwerfen (T-UNIT-DESIGN-MANIFEST): Kennung aus
		// Kleinbuchstaben, Ziffern und Bindestrichen, lesbare theme.json mit gültigem JSON.
		foreach ( $designs as $slug => $design ) {
			if ( isset( $cache[ $slug ] ) && $cache[ $slug ] === $design ) {
				continue;
			}
			if ( ! self::valid_design( $slug, $design ) ) {
				unset( $designs[ $slug ] );
			}
		}
		return $designs;
	}

	/**
	 * Gültiger Design-Eintrag? (siehe designs()).
	 *
	 * @param mixed $slug   Kennung.
	 * @param mixed $design Eintrag.
	 */
	private static function valid_design( $slug, $design ): bool {
		if ( ! is_string( $slug ) || ! preg_match( '/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug ) || ! is_array( $design ) ) {
			return false;
		}
		$file = $design['file'] ?? null;
		if ( ! is_string( $file ) || 'theme.json' !== basename( $file ) || ! is_readable( $file ) || ! is_string( $design['dir'] ?? null ) ) {
			return false;
		}
		return is_array( wp_json_file_decode( $file, array( 'associative' => true ) ) );
	}

	/**
	 * Gespeicherter Zustand.
	 *
	 * @return array{active: string, snapshots: array<string,array<string,mixed>>, draft: array<string,mixed>}
	 */
	public static function state(): array {
		$state = get_option( self::OPTION, array() );
		$state = is_array( $state ) ? $state : array();
		return array(
			'active'    => (string) ( $state['active'] ?? self::DEFAULT ),
			'snapshots' => is_array( $state['snapshots'] ?? null ) ? $state['snapshots'] : array(),
			'draft'     => is_array( $state['draft'] ?? null ) ? $state['draft'] : array(),
		);
	}

	/**
	 * Aktives Design.
	 */
	public static function active(): string {
		return self::state()['active'];
	}

	/**
	 * Werkseinstellung eines Designs (settings + styles aus `designs/{slug}/theme.json`).
	 *
	 * @param string $slug Design.
	 * @return array<string,mixed>|null
	 */
	public static function factory_data( string $slug ): ?array {
		$designs = self::designs();
		if ( ! isset( $designs[ $slug ] ) ) {
			return null;
		}
		$data = wp_json_file_decode( $designs[ $slug ]['file'], array( 'associative' => true ) );
		return array(
			'version'  => 3,
			'settings' => is_array( $data['settings'] ?? null ) ? $data['settings'] : array(),
			'styles'   => is_array( $data['styles'] ?? null ) ? $data['styles'] : array(),
		);
	}

	/**
	 * Leere Benutzerebene (= Werkseinstellung des aktiven Designs).
	 *
	 * @return array<string,mixed>
	 */
	public static function empty_user_data(): array {
		return array(
			'version'                     => 3,
			'isGlobalStylesUserThemeJSON' => true,
		);
	}

	/**
	 * Design, dessen Werkswerte in dieser Anfrage gelten (Vorschau oder aktives Design).
	 */
	public static function effective(): string {
		$slug = self::requested_preview() ?? self::active();
		return array_key_exists( $slug, self::designs() ) ? $slug : self::DEFAULT;
	}

	/**
	 * Filter `wp_theme_json_data_theme`: Werkswerte des wirksamen Designs einblenden.
	 *
	 * @param WP_Theme_JSON_Data $theme_json Theme-Daten.
	 */
	public static function theme_layer( WP_Theme_JSON_Data $theme_json ): WP_Theme_JSON_Data {
		$slug = self::effective();
		$data = self::factory_data( $slug );
		if ( null === $data ) {
			return $theme_json;
		}
		foreach ( Layout::enabled_options( $slug ) as $option ) {
			if ( is_array( $option['theme'] ?? null ) ) {
				$data = self::merge_design_data( $data, $option['theme'] );
			}
		}
		return $theme_json->update_with( $data );
	}

	/**
	 * Teil-Daten über Design-Daten legen. Preset-Listen (Palette, Schriftgrößen, Schatten …)
	 * werden nach `slug` zusammengeführt statt ersetzt.
	 *
	 * @param array<string,mixed> $base    Design-Daten.
	 * @param array<string,mixed> $overlay Teil-Daten.
	 * @return array<string,mixed>
	 */
	public static function merge_design_data( array $base, array $overlay ): array {
		foreach ( $overlay as $key => $value ) {
			$current = $base[ $key ] ?? null;
			if ( is_array( $value ) && is_array( $current ) && array_is_list( $value ) && array_is_list( $current ) && isset( $value[0]['slug'] ) ) {
				$by_slug = array();
				foreach ( $current as $item ) {
					$by_slug[ (string) ( $item['slug'] ?? '' ) ] = $item;
				}
				foreach ( $value as $item ) {
					$slug             = (string) ( $item['slug'] ?? '' );
					$by_slug[ $slug ] = array_merge( $by_slug[ $slug ] ?? array(), $item );
				}
				$base[ $key ] = array_values( $by_slug );
			} elseif ( is_array( $value ) && is_array( $current ) && ! array_is_list( $value ) ) {
				$base[ $key ] = self::merge_design_data( $current, $value );
			} else {
				$base[ $key ] = $value;
			}
		}
		return $base;
	}

	/**
	 * Im Site Editor angepasste Template Parts der Bereiche Kopf und Fuß.
	 *
	 * @return array<int,array{slug: string, title: string, area: string, content: string, id: int}>
	 */
	public static function custom_parts(): array {
		$parts = array();
		foreach ( get_block_templates( array(), 'wp_template_part' ) as $part ) {
			if ( 'custom' !== $part->source || ! in_array( $part->area, array( 'header', 'footer' ), true ) || empty( $part->wp_id ) ) {
				continue;
			}
			$parts[] = array(
				'slug'    => (string) $part->slug,
				'title'   => (string) $part->title,
				'area'    => (string) $part->area,
				'content' => (string) $part->content,
				'id'      => (int) $part->wp_id,
			);
		}
		return $parts;
	}

	/**
	 * Template Parts eines Snapshots einspielen; ohne Snapshot gelten die Theme-Dateien.
	 * Bisherige Anpassungen wandern in den Papierkorb (sie sind im Snapshot des alten Designs gesichert).
	 *
	 * @param array<int,array<string,mixed>> $parts Template Parts.
	 */
	private static function restore_parts( array $parts ): void {
		foreach ( self::custom_parts() as $part ) {
			if ( EMPTY_TRASH_DAYS ) {
				wp_trash_post( $part['id'] );
			} else {
				wp_delete_post( $part['id'], true );
			}
		}
		foreach ( $parts as $part ) {
			$id = wp_insert_post(
				array(
					'post_type'    => 'wp_template_part',
					'post_status'  => 'publish',
					'post_name'    => sanitize_title( (string) ( $part['slug'] ?? '' ) ),
					'post_title'   => (string) ( $part['title'] ?? '' ),
					'post_content' => wp_slash( (string) ( $part['content'] ?? '' ) ),
				),
				true
			);
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			wp_set_post_terms( $id, array( get_stylesheet() ), 'wp_theme' );
			wp_set_post_terms( $id, array( (string) ( $part['area'] ?? 'uncategorized' ) ), 'wp_template_part_area' );
		}
	}

	/**
	 * Veröffentlichte Werte des Bereichs `layout`.
	 *
	 * @return array<string,mixed>
	 */
	private static function layout_values(): array {
		try {
			return Kernel::instance()->store->published( Layout::SECTION );
		} catch ( \LogicException $e ) {
			return array();
		}
	}

	/**
	 * Werte des Bereichs `layout` setzen (wie gespeichert; leer = Standard des Designs).
	 *
	 * @param array<string,mixed> $values Werte.
	 */
	private static function write_layout( array $values ): void {
		try {
			$store = Kernel::instance()->store;
		} catch ( \LogicException $e ) {
			return;
		}
		$defaults = Kernel::instance()->registry->defaults( Layout::SECTION );
		$values   = array_merge( $defaults, array_intersect_key( $values, $defaults ) );
		$etag     = $store->save_draft( Layout::SECTION, $values, $store->etag( Layout::SECTION ) );
		$store->publish( Layout::SECTION, $etag );
	}

	/**
	 * Vorschau-Anfragen: Theme-JSON-Caches nicht dauerhaft teilen (sonst könnte ein
	 * persistenter Objekt-Cache die Vorschau ausliefern oder die Vorschau den
	 * veröffentlichten Stand zeigen) und bereits berechnete Daten verwerfen.
	 */
	public static function prepare_preview(): void {
		if ( null === self::requested_preview() ) {
			return;
		}
		wp_cache_add_non_persistent_groups( array( 'theme_json' ) );
		wp_clean_theme_json_cache();
	}

	/**
	 * Aktuelle Benutzer-Global-Styles (Inhalt des `wp_global_styles`-Beitrags).
	 *
	 * @return array<string,mixed>
	 */
	public static function current_user_data(): array {
		$post_id = WP_Theme_JSON_Resolver::get_user_global_styles_post_id();
		$post    = $post_id ? get_post( $post_id ) : null;
		$data    = $post ? json_decode( $post->post_content, true ) : null;
		return is_array( $data ) ? $data : array(
			'version'                     => 3,
			'isGlobalStylesUserThemeJSON' => true,
		);
	}

	/**
	 * Zu einem Design wechseln. Die Anpassungen des bisherigen Designs werden gesichert.
	 *
	 * @param string $slug Zieldesign.
	 * @return true|WP_Error
	 */
	public static function switch_to( string $slug ) {
		if ( null === self::factory_data( $slug ) ) {
			return new WP_Error( 'wir_mittendrin_unknown_design', __( 'This design does not exist.', 'wir-mittendrin' ), array( 'status' => 404 ) );
		}
		$state = self::state();
		if ( $state['active'] === $slug ) {
			return true;
		}
		$previous                        = $state['active'];
		$state['snapshots'][ $previous ] = array(
			'data'     => self::current_user_data(),
			'layout'   => self::layout_values(),
			'parts'    => array_map( static fn( array $part ): array => array_diff_key( $part, array( 'id' => true ) ), self::custom_parts() ),
			'saved_at' => current_time( 'mysql', true ),
			'saved_by' => get_current_user_id(),
		);
		$snapshot                        = $state['snapshots'][ $slug ] ?? array();
		$target                          = isset( $state['snapshots'][ $slug ]['data'] ) && is_array( $state['snapshots'][ $slug ]['data'] )
			? $state['snapshots'][ $slug ]['data']
			: self::empty_user_data();
		$result                          = self::write_user_data( (array) $target );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		$layout = self::layout_values();
		self::write_layout(
			array_merge(
				// Zielunabhängige Inhalte (Button im Kopfbereich) bleiben erhalten.
				array_intersect_key( $layout, array_flip( array( 'header_button_label', 'header_button_url' ) ) ),
				array(
					'header_variant' => '',
					'footer_variant' => '',
					'design_options' => array(),
				),
				is_array( $snapshot['layout'] ?? null ) ? array_diff_key( $snapshot['layout'], array_flip( array( 'header_button_label', 'header_button_url' ) ) ) : array()
			)
		);
		self::restore_parts( is_array( $snapshot['parts'] ?? null ) ? $snapshot['parts'] : array() );
		$state['active'] = $slug;
		$state['draft']  = array();
		update_option( self::OPTION, $state, false );
		wp_clean_theme_json_cache();

		/**
		 * Das Design wurde gewechselt.
		 *
		 * @param string $slug     Neues Design.
		 * @param string $previous Bisheriges Design.
		 */
		do_action( 'wir_mittendrin_design_switched', $slug, $previous );
		return true;
	}

	/**
	 * Gestaltung eines Designs auf Werkseinstellung zurücksetzen: Global-Styles-Anpassungen und
	 * angepasste Kopf-/Fußbereiche. Inhalte und die Auswahl unter „Kopf- und Fußbereich“ bleiben.
	 * Vorher wird automatisch eine Sicherung angelegt (A04.99, A35.07; wiederherstellbar unter
	 * „Webseite verwalten › Werkzeuge“).
	 *
	 * @param string $slug Design.
	 * @return true|WP_Error
	 */
	public static function reset( string $slug ) {
		if ( null === self::factory_data( $slug ) ) {
			return new WP_Error( 'wir_mittendrin_unknown_design', __( 'This design does not exist.', 'wir-mittendrin' ), array( 'status' => 404 ) );
		}
		self::backup( $slug, 'reset' );
		$state = self::state();
		unset( $state['snapshots'][ $slug ] );
		if ( $state['active'] === $slug ) {
			$result = self::write_user_data( self::empty_user_data() );
			if ( is_wp_error( $result ) ) {
				return $result;
			}
			self::restore_parts( array() );
			$state['draft'] = array();
		}
		update_option( self::OPTION, $state, false );
		return true;
	}

	/**
	 * Entwurf speichern: nur geänderte Pfade + Basis des aktuellen Stands.
	 *
	 * @param array<string,mixed> $changes Pfad (z. B. "styles.color.background") => Wert.
	 */
	public static function save_draft( array $changes ): void {
		$changes        = self::safe_changes( $changes );
		$state          = self::state();
		$base           = $state['draft']['base'] ?? self::current_user_data();
		$state['draft'] = array(
			'changes'   => array_merge( (array) ( $state['draft']['changes'] ?? array() ), $changes ),
			'base'      => $base,
			'base_hash' => self::hash( (array) $base ),
			'modified'  => current_time( 'mysql', true ),
			'user'      => get_current_user_id(),
		);
		update_option( self::OPTION, $state, false );
	}

	/**
	 * Stile im Entwurf ohne unsichere Werte, wenn die Person kein eigenes CSS schreiben darf
	 * (`edit_css`, z. B. Website-Administratoren in Multisite). Sonst könnte sie über den Entwurf
	 * CSS hinterlegen, das erst jemand mit mehr Rechten in der Vorschau sieht oder veröffentlicht
	 * (Sicherheitsaudit Phase 8-2). Einstellungen (`settings.*`) prüft das Schema der App.
	 *
	 * @param array<string,mixed> $changes Pfad => Wert.
	 * @return array<string,mixed>
	 */
	private static function safe_changes( array $changes ): array {
		if ( current_user_can( 'edit_css' ) ) {
			return $changes;
		}
		foreach ( $changes as $path => $value ) {
			$path = (string) $path;
			if ( ! str_starts_with( $path, 'styles.' ) ) {
				continue;
			}
			$doc   = \WP_Theme_JSON::remove_insecure_properties( self::set_path( array( 'version' => 3 ), $path, $value ), 'custom' );
			$clean = _wp_array_get( $doc, explode( '.', $path ), null );
			if ( null === $clean ) {
				unset( $changes[ $path ] );
			} else {
				$changes[ $path ] = $clean;
			}
		}
		return $changes;
	}

	/**
	 * Entwurf veröffentlichen. Änderungen anderer (z. B. im Site Editor) an denselben
	 * Eigenschaften führen zu einem Konflikt; unabhängige Änderungen werden zusammengeführt.
	 * Mit `$force` (ausdrückliche Wahl „Meine Änderungen übernehmen“) gelten die Werte des
	 * Entwurfs auch für die betroffenen Eigenschaften; alle anderen bleiben erhalten.
	 *
	 * @param bool $force Konflikt bewusst zugunsten des Entwurfs auflösen.
	 * @return array{merged: string[]}|WP_Error
	 */
	public static function publish_draft( bool $force = false ) {
		$state = self::state();
		$draft = $state['draft'];
		if ( empty( $draft['changes'] ) ) {
			return array( 'merged' => array() );
		}
		$current = self::current_user_data();
		$merged  = array();
		if ( ! $force && self::hash( $current ) !== ( $draft['base_hash'] ?? '' ) ) {
			$changed_elsewhere = self::diff_paths( (array) ( $draft['base'] ?? array() ), $current );
			$overlap           = array_values(
				array_filter(
					array_keys( (array) $draft['changes'] ),
					static function ( string $path ) use ( $changed_elsewhere ): bool {
						foreach ( $changed_elsewhere as $other ) {
							if ( str_starts_with( $path . '.', $other . '.' ) || str_starts_with( $other . '.', $path . '.' ) ) {
								return true;
							}
						}
						return false;
					}
				)
			);
			if ( array() !== $overlap ) {
				return new WP_Error(
					'wir_mittendrin_design_conflict',
					__( 'Some of the properties in your draft were changed in the meantime (for example in the Site Editor). To avoid overwriting these changes, nothing was published. Review both versions and decide which one to keep.', 'wir-mittendrin' ),
					array(
						'status'   => 409,
						'paths'    => $overlap,
						'external' => $changed_elsewhere,
					)
				);
			}
			$merged = $changed_elsewhere;
		}//end if
		foreach ( (array) $draft['changes'] as $path => $value ) {
			$current = self::set_path( $current, (string) $path, $value );
		}
		$result = self::write_user_data( $current );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		$state['draft'] = array();
		update_option( self::OPTION, $state, false );
		return array( 'merged' => $merged );
	}

	/**
	 * Entwurf verwerfen.
	 */
	public static function discard_draft(): void {
		$state          = self::state();
		$state['draft'] = array();
		update_option( self::OPTION, $state, false );
	}

	/**
	 * Was beim Wechsel zu einem Design gleich bleibt, was sich ändert und was wiederhergestellt wird
	 * (Plan §8.2, A04.97). Texte sind übersetzt.
	 *
	 * @param string $slug Zieldesign.
	 * @return array<string,mixed>|WP_Error
	 */
	public static function summary( string $slug ) {
		$target = Manifest::get( $slug );
		if ( null === $target ) {
			return new WP_Error( 'wir_mittendrin_unknown_design', __( 'This design does not exist.', 'wir-mittendrin' ), array( 'status' => 404 ) );
		}
		$state    = self::state();
		$current  = Manifest::get( $state['active'] );
		$snapshot = $state['snapshots'][ $slug ] ?? null;
		$header   = $snapshot['layout']['header_variant'] ?? '';
		$footer   = $snapshot['layout']['footer_variant'] ?? '';
		$headers  = Manifest::header_labels();
		$footers  = Manifest::footer_labels();
		$saved_by = isset( $snapshot['saved_by'] ) ? get_userdata( (int) $snapshot['saved_by'] ) : false;
		return array(
			'design'   => $slug,
			'title'    => $target['title'],
			'from'     => $current['title'] ?? $state['active'],
			'stays'    => array(
				__( 'Pages, posts and their texts', 'wir-mittendrin' ),
				__( 'Menus', 'wir-mittendrin' ),
				__( 'Images and documents', 'wir-mittendrin' ),
				__( 'Organisation details and logo', 'wir-mittendrin' ),
				__( 'Forms and module settings', 'wir-mittendrin' ),
			),
			'changes'  => array(
				__( 'Colours and fonts', 'wir-mittendrin' ),
				__( 'Shapes of buttons, cards and images', 'wir-mittendrin' ),
				/* translators: %s: header layout, e.g. "Logo left, menu right". */
				sprintf( __( 'Header: %s', 'wir-mittendrin' ), '' !== $header ? ( $headers[ $header ] ?? $header ) : $target['header']['label'] ),
				/* translators: %s: footer layout, e.g. "Four columns". */
				sprintf( __( 'Footer: %s', 'wir-mittendrin' ), '' !== $footer ? ( $footers[ $footer ] ?? $footer ) : $target['footer']['label'] ),
			),
			'restores' => is_array( $snapshot ) ? array(
				'savedAt' => isset( $snapshot['saved_at'] ) ? mysql_to_rfc3339( (string) $snapshot['saved_at'] ) : null,
				'savedBy' => $saved_by ? $saved_by->display_name : null,
				'parts'   => count( (array) ( $snapshot['parts'] ?? array() ) ),
			) : null,
			'keeps'    => $current['title'] ?? $state['active'],
		);
	}

	/**
	 * Sicherung der Gestaltung eines Designs anlegen (die letzten zehn bleiben).
	 *
	 * @param string $slug   Design.
	 * @param string $reason Anlass (reset, restore).
	 * @return string Kennung der Sicherung.
	 */
	public static function backup( string $slug, string $reason ): string {
		$state  = self::state();
		$active = $state['active'] === $slug;
		$entry  = array(
			'id'      => wp_generate_uuid4(),
			'design'  => $slug,
			'reason'  => sanitize_key( $reason ),
			'data'    => $active ? self::current_user_data() : ( $state['snapshots'][ $slug ]['data'] ?? self::empty_user_data() ),
			'layout'  => $active ? self::layout_values() : ( $state['snapshots'][ $slug ]['layout'] ?? array() ),
			'parts'   => $active
				? array_map( static fn( array $part ): array => array_diff_key( $part, array( 'id' => true ) ), self::custom_parts() )
				: ( $state['snapshots'][ $slug ]['parts'] ?? array() ),
			'created' => current_time( 'mysql', true ),
			'user'    => get_current_user_id(),
		);
		$list   = self::backups();
		array_unshift( $list, $entry );
		update_option( self::BACKUPS, array_slice( $list, 0, self::MAX_BACKUPS ), false );
		return $entry['id'];
	}

	/**
	 * Gestaltung eines Designs für die Export-Datei (A36.02): Global Styles, Layoutwerte,
	 * angepasste Kopf- und Fußbereiche – dieselben Bestandteile wie eine Sicherung.
	 *
	 * @param string $slug Design.
	 * @return array<string,mixed>|WP_Error
	 */
	public static function export( string $slug ) {
		$factory = self::factory_data( $slug );
		if ( null === $factory ) {
			return new WP_Error( 'wir_mittendrin_unknown_design', __( 'This design does not exist.', 'wir-mittendrin' ), array( 'status' => 404 ) );
		}
		$state  = self::state();
		$active = $state['active'] === $slug;
		$layout = $active ? self::layout_values() : (array) ( $state['snapshots'][ $slug ]['layout'] ?? array() );
		return array(
			'design' => $slug,
			'title'  => (string) ( self::designs()[ $slug ]['title'] ?? $slug ),
			'data'   => $active ? self::current_user_data() : (array) ( $state['snapshots'][ $slug ]['data'] ?? self::empty_user_data() ),
			'layout' => array_diff_key( $layout, array_flip( array( 'header_button_label', 'header_button_url' ) ) ),
			'parts'  => $active
				? array_map( static fn( array $part ): array => array_diff_key( $part, array( 'id' => true ) ), self::custom_parts() )
				: (array) ( $state['snapshots'][ $slug ]['parts'] ?? array() ),
		);
	}

	/**
	 * Vorschau eines Design-Imports.
	 *
	 * @param array<string,mixed> $payload Payload einer geprüften Export-Datei.
	 * @return array<string,mixed>
	 */
	public static function import_preview( array $payload ): array {
		$clean = self::import_clean( $payload );
		if ( is_wp_error( $clean ) ) {
			return array(
				'label'   => (string) ( $payload['title'] ?? '' ),
				'status'  => 'error',
				'errors'  => array( $clean->get_error_message() ),
				'changes' => array(),
			);
		}
		$current = self::export( $clean['design'] );
		$paths   = is_wp_error( $current ) ? array() : self::diff_paths( (array) $current['data'], $clean['data'] );
		$layout  = is_wp_error( $current ) ? array() : array_keys( array_diff_assoc( array_map( 'wp_json_encode', $clean['layout'] ), array_map( 'wp_json_encode', array_intersect_key( (array) $current['layout'], $clean['layout'] ) ) ) );
		$errors  = array();
		if ( self::state()['active'] === $clean['design'] && ! empty( self::state()['draft']['changes'] ) ) {
			$errors[] = __( 'There is an unpublished design draft. Publish or discard it first.', 'wir-mittendrin' );
		}
		return array(
			'label'    => (string) ( self::designs()[ $clean['design'] ]['title'] ?? $clean['design'] ),
			'design'   => $clean['design'],
			'active'   => self::state()['active'] === $clean['design'],
			'status'   => $errors ? 'error' : ( array() === $paths && array() === $layout ? 'same' : 'changed' ),
			'changes'  => array_merge( $paths, array_map( static fn( string $key ): string => 'layout.' . $key, $layout ) ),
			'parts'    => count( $clean['parts'] ),
			'warnings' => self::state()['active'] === $clean['design'] ? array() : array( __( 'This design is not active. The imported settings are saved for it and appear when you switch to it.', 'wir-mittendrin' ) ),
			'errors'   => $errors,
		);
	}

	/**
	 * Design-Gestaltung aus einer Export-Datei übernehmen. Vorher wird der bisherige Stand
	 * gesichert (wiederherstellbar unter „Webseite verwalten › Werkzeuge“).
	 *
	 * @param array<string,mixed> $payload Payload einer geprüften Export-Datei.
	 * @return true|WP_Error
	 */
	public static function import( array $payload ) {
		$clean = self::import_clean( $payload );
		if ( is_wp_error( $clean ) ) {
			return $clean;
		}
		$slug  = $clean['design'];
		$state = self::state();
		if ( $state['active'] === $slug && ! empty( $state['draft']['changes'] ) ) {
			return new WP_Error( 'wir_mittendrin_design_draft', __( 'There is an unpublished design draft. Publish or discard it first.', 'wir-mittendrin' ), array( 'status' => 409 ) );
		}
		self::backup( $slug, 'import' );
		if ( $state['active'] === $slug ) {
			$result = self::write_user_data( $clean['data'] );
			if ( is_wp_error( $result ) ) {
				return $result;
			}
			self::write_layout( array_merge( self::layout_values(), $clean['layout'] ) );
			self::restore_parts( $clean['parts'] );
			$state          = self::state();
			$state['draft'] = array();
		} else {
			$state['snapshots'][ $slug ] = array(
				'data'     => $clean['data'],
				'layout'   => $clean['layout'],
				'parts'    => $clean['parts'],
				'saved_at' => current_time( 'mysql', true ),
				'saved_by' => get_current_user_id(),
			);
		}
		update_option( self::OPTION, $state, false );
		wp_clean_theme_json_cache();
		return true;
	}

	/**
	 * Payload eines Design-Exports prüfen und bereinigen: bekanntes Design, Global Styles ohne
	 * unsichere Eigenschaften, Layoutwerte nach Registry-Schema, Kopf-/Fußbereiche als Blöcke.
	 *
	 * @param array<string,mixed> $payload Payload.
	 * @return array{design:string,data:array<string,mixed>,layout:array<string,mixed>,parts:array<int,array<string,string>>}|WP_Error
	 */
	private static function import_clean( array $payload ) {
		$slug = sanitize_key( (string) ( $payload['design'] ?? '' ) );
		if ( '' === $slug || null === self::factory_data( $slug ) ) {
			return new WP_Error( 'wir_mittendrin_unknown_design', __( 'The design in this file does not exist in this version of Wir-mittendrin.', 'wir-mittendrin' ), array( 'status' => 400 ) );
		}
		$data = is_array( $payload['data'] ?? null ) ? $payload['data'] : array();
		$data = \WP_Theme_JSON::remove_insecure_properties( array_merge( $data, array( 'version' => 3 ) ), 'custom' );
		unset( $data['isGlobalStylesUserThemeJSON'] );

		$layout = is_array( $payload['layout'] ?? null ) ? $payload['layout'] : array();
		try {
			$registry = Kernel::instance()->registry;
			$defaults = $registry->defaults( Layout::SECTION );
			$layout   = array_diff_key( array_intersect_key( $layout, $defaults ), array_flip( array_merge( array( 'header_button_label', 'header_button_url' ), array_keys( $registry->references( Layout::SECTION ) ) ) ) );
			$valid    = $registry->validate( Layout::SECTION, $layout );
		} catch ( \LogicException $e ) {
			$valid = array();
		}
		if ( is_wp_error( $valid ) ) {
			return new WP_Error( 'wir_mittendrin_import_invalid', __( 'The layout values in this file are not valid.', 'wir-mittendrin' ), array( 'status' => 400 ) );
		}

		$parts = array();
		foreach ( is_array( $payload['parts'] ?? null ) ? $payload['parts'] : array() as $part ) {
			$area = (string) ( $part['area'] ?? '' );
			if ( ! is_array( $part ) || ! in_array( $area, array( 'header', 'footer' ), true ) ) {
				continue;
			}
			$content = wp_kses_post( (string) ( $part['content'] ?? '' ) );
			if ( array() === array_filter( array_column( parse_blocks( $content ), 'blockName' ) ) ) {
				continue;
			}
			$parts[] = array(
				'slug'    => sanitize_title( (string) ( $part['slug'] ?? '' ) ),
				'title'   => sanitize_text_field( (string) ( $part['title'] ?? '' ) ),
				'area'    => $area,
				'content' => $content,
			);
		}
		return array(
			'design' => $slug,
			'data'   => $data,
			'layout' => (array) $valid,
			'parts'  => $parts,
		);
	}

	/**
	 * Gespeicherte Sicherungen (neueste zuerst).
	 *
	 * @return array<int,array<string,mixed>>
	 */
	public static function backups(): array {
		$list = get_option( self::BACKUPS, array() );
		return is_array( $list ) ? array_values( array_filter( $list, 'is_array' ) ) : array();
	}

	/**
	 * Sicherung wiederherstellen. Der aktuelle Stand wird vorher selbst gesichert, damit auch
	 * die Wiederherstellung umkehrbar ist.
	 *
	 * @param string $id Kennung.
	 * @return true|WP_Error
	 */
	public static function restore_backup( string $id ) {
		$entry = null;
		foreach ( self::backups() as $backup ) {
			if ( ( $backup['id'] ?? '' ) === $id ) {
				$entry = $backup;
				break;
			}
		}
		if ( null === $entry || null === self::factory_data( (string) $entry['design'] ) ) {
			return new WP_Error( 'wir_mittendrin_unknown_backup', __( 'This backup no longer exists.', 'wir-mittendrin' ), array( 'status' => 404 ) );
		}
		$slug = (string) $entry['design'];
		self::backup( $slug, 'restore' );
		$state = self::state();
		if ( $state['active'] === $slug ) {
			$result = self::write_user_data( (array) $entry['data'] );
			if ( is_wp_error( $result ) ) {
				return $result;
			}
			self::write_layout( array_merge( self::layout_values(), (array) $entry['layout'] ) );
			self::restore_parts( (array) $entry['parts'] );
			$state          = self::state();
			$state['draft'] = array();
		} else {
			$state['snapshots'][ $slug ] = array(
				'data'     => (array) $entry['data'],
				'layout'   => (array) $entry['layout'],
				'parts'    => (array) $entry['parts'],
				'saved_at' => current_time( 'mysql', true ),
				'saved_by' => get_current_user_id(),
			);
		}
		update_option( self::OPTION, $state, false );
		wp_clean_theme_json_cache();
		return true;
	}

	/**
	 * Gestaltungsversionen: native Revisionen der Global Styles (neueste zuerst).
	 *
	 * @return array<int,array<string,mixed>>
	 */
	public static function versions(): array {
		$post_id = WP_Theme_JSON_Resolver::get_user_global_styles_post_id();
		if ( ! $post_id ) {
			return array();
		}
		$items = array();
		foreach ( wp_get_post_revisions( $post_id, array( 'posts_per_page' => 20 ) ) as $revision ) {
			$data    = json_decode( $revision->post_content, true );
			$author  = get_userdata( (int) $revision->post_author );
			$items[] = array(
				'id'      => (int) $revision->ID,
				'date'    => mysql_to_rfc3339( $revision->post_date_gmt ),
				'author'  => $author ? $author->display_name : null,
				'changes' => is_array( $data ) ? count( self::diff_paths( self::empty_user_data(), $data ) ) : 0,
			);
		}
		return $items;
	}

	/**
	 * Gestaltungsversion wiederherstellen. Der aktuelle Stand bleibt als Revision erhalten;
	 * ein offener Entwurf wird verworfen, damit er nicht auf einem veralteten Stand beruht.
	 *
	 * @param int $revision_id Revision.
	 * @return true|WP_Error
	 */
	public static function restore_version( int $revision_id ) {
		$revision = wp_get_post_revision( $revision_id );
		$post_id  = WP_Theme_JSON_Resolver::get_user_global_styles_post_id();
		if ( ! $revision || (int) $revision->post_parent !== (int) $post_id ) {
			return new WP_Error( 'wir_mittendrin_unknown_version', __( 'This version no longer exists.', 'wir-mittendrin' ), array( 'status' => 404 ) );
		}
		$data = json_decode( $revision->post_content, true );
		if ( ! is_array( $data ) ) {
			return new WP_Error( 'wir_mittendrin_unknown_version', __( 'This version no longer exists.', 'wir-mittendrin' ), array( 'status' => 404 ) );
		}
		$result = self::write_user_data( $data );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		self::discard_draft();
		return true;
	}

	/**
	 * Vorschau: Design (und optional Entwurf) nur für diese Anfrage einblenden.
	 * Keine Datenbankänderung. Nur für berechtigte, angemeldete Nutzer mit gültigem Nonce.
	 *
	 * @param WP_Theme_JSON_Data $theme_json Benutzerdaten.
	 */
	public static function preview_filter( WP_Theme_JSON_Data $theme_json ): WP_Theme_JSON_Data {
		$slug = self::requested_preview();
		if ( null === $slug ) {
			return $theme_json;
		}
		$state = self::state();
		if ( $slug === $state['active'] ) {
			$data = self::current_user_data();
		} elseif ( isset( $state['snapshots'][ $slug ]['data'] ) ) {
			$data = (array) $state['snapshots'][ $slug ]['data'];
		} else {
			$data = self::empty_user_data();
		}
		if ( $slug === $state['active'] && ! empty( $_GET[ self::PREVIEW_DRAFT ] ) && ! empty( $state['draft']['changes'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce in requested_preview() geprüft.
			foreach ( (array) $state['draft']['changes'] as $path => $value ) {
				$data = self::set_path( $data, (string) $path, $value );
			}
		}
		return new WP_Theme_JSON_Data( $data, 'custom' );
	}

	/**
	 * Vorschau-URL (mit Nonce).
	 *
	 * @param string $slug       Design.
	 * @param bool   $with_draft Entwurf einbeziehen.
	 * @param string $url        Basis-URL.
	 */
	public static function preview_url( string $slug, bool $with_draft = false, string $url = '' ): string {
		$args = array(
			self::PREVIEW_PARAM => $slug,
			'_wpnonce'          => wp_create_nonce( self::NONCE_ACTION ),
		);
		if ( $with_draft ) {
			$args[ self::PREVIEW_DRAFT ] = '1';
		}
		return add_query_arg( $args, '' !== $url ? $url : home_url( '/' ) );
	}

	/**
	 * Angeforderte, erlaubte Vorschau oder null.
	 */
	public static function requested_preview(): ?string {
		if ( empty( $_GET[ self::PREVIEW_PARAM ] ) || empty( $_GET['_wpnonce'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Prüfung folgt.
			return null;
		}
		// Vor `init` steht der angemeldete Nutzer noch nicht verlässlich fest.
		if ( ! did_action( 'init' ) || ! is_user_logged_in() || ! current_user_can( 'edit_theme_options' ) ) {
			return null;
		}
		if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_GET['_wpnonce'] ) ), self::NONCE_ACTION ) ) {
			return null;
		}
		$slug = sanitize_key( wp_unslash( $_GET[ self::PREVIEW_PARAM ] ) );
		return array_key_exists( $slug, self::designs() ) ? $slug : null;
	}

	/**
	 * Vorschauseiten dürfen nicht zwischengespeichert oder indexiert werden.
	 */
	public static function preview_headers(): void {
		if ( null === self::requested_preview() ) {
			return;
		}
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Konvention der Cache-Plugins.
		}
		nocache_headers();
		header( 'Cache-Control: private, no-store, max-age=0' );
		header( 'X-Robots-Tag: noindex, nofollow' );
	}

	/**
	 * Robots-Meta für Vorschauseiten.
	 *
	 * @param array<string,bool|string> $robots Direktiven.
	 * @return array<string,bool|string>
	 */
	public static function preview_robots( array $robots ): array {
		if ( null !== self::requested_preview() ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
		}
		return $robots;
	}

	/**
	 * Body-Klasse `vw-design-{slug}` für design-spezifisches CSS.
	 *
	 * @param string[] $classes Klassen.
	 * @return string[]
	 */
	public static function body_class( array $classes ): array {
		$classes[] = 'vw-design-' . sanitize_html_class( self::effective() );
		return $classes;
	}

	/**
	 * Pfade, die sich zwischen zwei Ständen unterscheiden.
	 *
	 * @param array<string,mixed> $a      Stand A.
	 * @param array<string,mixed> $b      Stand B.
	 * @param string              $prefix Präfix.
	 * @return string[]
	 */
	public static function diff_paths( array $a, array $b, string $prefix = '' ): array {
		$paths = array();
		foreach ( array_unique( array_merge( array_keys( $a ), array_keys( $b ) ) ) as $key ) {
			if ( in_array( $key, array( 'version', 'isGlobalStylesUserThemeJSON' ), true ) && '' === $prefix ) {
				continue;
			}
			$path = '' === $prefix ? (string) $key : $prefix . '.' . $key;
			$va   = $a[ $key ] ?? null;
			$vb   = $b[ $key ] ?? null;
			// Fehlt ein Teilbaum auf einer Seite, werden nur die tatsächlich gesetzten Blätter verglichen.
			$is_map = static fn( $value ): bool => is_array( $value ) && ( array() === $value || ! array_is_list( $value ) );
			$va     = ( null === $va && $is_map( $vb ) ) ? array() : $va;
			$vb     = ( null === $vb && $is_map( $va ) ) ? array() : $vb;
			if ( $is_map( $va ) && $is_map( $vb ) ) {
				$paths = array_merge( $paths, self::diff_paths( $va, $vb, $path ) );
			} elseif ( $va !== $vb ) {
				$paths[] = $path;
			}
		}
		return $paths;
	}

	/**
	 * Wert an einem Pfad setzen.
	 *
	 * @param array<string,mixed> $data  Daten.
	 * @param string              $path  Pfad mit Punkten.
	 * @param mixed               $value Wert (null entfernt den Pfad).
	 * @return array<string,mixed>
	 */
	public static function set_path( array $data, string $path, $value ): array {
		$keys = explode( '.', $path );
		$ref  = &$data;
		foreach ( array_slice( $keys, 0, -1 ) as $key ) {
			if ( ! isset( $ref[ $key ] ) || ! is_array( $ref[ $key ] ) ) {
				$ref[ $key ] = array();
			}
			$ref = &$ref[ $key ];
		}
		$last = (string) end( $keys );
		if ( null === $value ) {
			unset( $ref[ $last ] );
		} else {
			$ref[ $last ] = $value;
		}
		unset( $ref );
		return $data;
	}

	/**
	 * Stabiler Hash eines Stands.
	 *
	 * @param array<string,mixed> $data Daten.
	 */
	public static function hash( array $data ): string {
		$normalize = static function ( $value ) use ( &$normalize ) {
			if ( is_array( $value ) ) {
				if ( ! array_is_list( $value ) ) {
					ksort( $value );
				}
				return array_map( $normalize, $value );
			}
			return $value;
		};
		return hash( 'sha256', (string) wp_json_encode( $normalize( $data ) ) );
	}

	/**
	 * Benutzer-Global-Styles schreiben (erzeugt eine native Revision).
	 *
	 * @param array<string,mixed> $data Daten.
	 * @return true|WP_Error
	 */
	private static function write_user_data( array $data ) {
		$post_id = WP_Theme_JSON_Resolver::get_user_global_styles_post_id();
		if ( ! $post_id ) {
			return new WP_Error( 'wir_mittendrin_no_global_styles', __( 'The design settings could not be saved.', 'wir-mittendrin' ) );
		}
		$data['version']                     = 3;
		$data['isGlobalStylesUserThemeJSON'] = true;
		$result                              = wp_update_post(
			array(
				'ID'           => $post_id,
				'post_content' => wp_slash( (string) wp_json_encode( $data ) ),
			),
			true
		);
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		wp_clean_theme_json_cache();
		return true;
	}
}
