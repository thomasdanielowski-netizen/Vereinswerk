<?php
/**
 * Gemeinsame Helfer der Inhaltsmodule: Inhaltstypen, Taxonomien, Metadaten.
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules;

defined( 'ABSPATH' ) || exit;

/**
 * Registriert Inhaltstypen einheitlich (REST, Revisionen, eigene Rechte) und typisierte
 * Metadaten mit Bereinigung und Rechteprüfung (Plan §7, §13.2).
 */
final class Content {

	/**
	 * Inhaltstyp registrieren.
	 *
	 * @param string              $type   Typ.
	 * @param array<string,mixed> $args   Zusätzliche Argumente (labels, rewrite …).
	 */
	public static function register_type( string $type, array $args ): void {
		$defaults = array(
			'public'        => true,
			'show_in_rest'  => true,
			'menu_position' => 6,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields', 'page-attributes' ),
			'has_archive'   => false,
			'template_lock' => false,
		);
		register_post_type( $type, array_merge( $defaults, Capabilities::post_type_args( $type ), $args ) );
	}

	/**
	 * Taxonomie registrieren.
	 *
	 * @param string              $taxonomy Taxonomie.
	 * @param string              $type     Inhaltstyp.
	 * @param array<string,mixed> $args     Argumente.
	 */
	public static function register_taxonomy( string $taxonomy, string $type, array $args ): void {
		$defaults = array(
			'public'            => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'capabilities'      => Capabilities::taxonomy_caps( $type ),
		);
		register_taxonomy( $taxonomy, $type, array_merge( $defaults, $args ) );
	}

	/**
	 * Metadaten registrieren. Erlaubte Typen: string, boolean, integer, array (Liste von
	 * Ganzzahlen oder Zeichenketten), object (mit Schema).
	 *
	 * @param string              $type   Inhaltstyp.
	 * @param string              $key    Schlüssel.
	 * @param array<string,mixed> $schema Schema (`type`, `default`, `items`, `properties`, `sanitize`).
	 */
	public static function register_meta( string $type, string $key, array $schema ): void {
		$sanitize = $schema['sanitize'] ?? null;
		unset( $schema['sanitize'] );
		$rest_schema = array( 'type' => $schema['type'] );
		foreach ( array( 'items', 'properties', 'enum', 'format', 'additionalProperties' ) as $k ) {
			if ( isset( $schema[ $k ] ) ) {
				$rest_schema[ $k ] = $schema[ $k ];
			}
		}
		register_post_meta(
			$type,
			$key,
			array(
				'type'              => $schema['type'],
				'single'            => true,
				'default'           => $schema['default'] ?? self::empty_value( $schema['type'] ),
				'show_in_rest'      => in_array( $schema['type'], array( 'array', 'object' ), true ) ? array( 'schema' => $rest_schema ) : true,
				'revisions_enabled' => true,
				'sanitize_callback' => $sanitize ?? self::sanitizer( $schema ),
				'auth_callback'     => static fn( $allowed, $meta_key, $post_id ): bool => current_user_can( 'edit_post', (int) $post_id ),
			)
		);
	}

	/**
	 * Leerer Wert eines Typs.
	 *
	 * @param string $type Typ.
	 * @return mixed
	 */
	private static function empty_value( string $type ) {
		return match ( $type ) {
			'boolean' => false,
			'integer' => 0,
			'array'   => array(),
			'object'  => array(),
			default   => '',
		};
	}

	/**
	 * Standard-Bereinigung.
	 *
	 * @param array<string,mixed> $schema Schema.
	 */
	private static function sanitizer( array $schema ): callable {
		return static function ( $value ) use ( $schema ) {
			switch ( $schema['type'] ) {
				case 'boolean':
					return (bool) $value;
				case 'integer':
					return max( 0, (int) $value );
				case 'array':
					$items = is_array( $value ) ? array_values( $value ) : array();
					if ( 'integer' === ( $schema['items']['type'] ?? '' ) ) {
						return array_values( array_filter( array_map( 'absint', $items ) ) );
					}
					return array_values( array_filter( array_map( static fn( $v ) => is_scalar( $v ) ? sanitize_text_field( (string) $v ) : '', $items ), static fn( string $v ): bool => '' !== $v ) );
				case 'object':
					return is_array( $value ) ? $value : array();
				default:
					$format = $schema['format'] ?? '';
					if ( 'uri' === $format ) {
						return esc_url_raw( (string) $value );
					}
					if ( 'email' === $format ) {
						return sanitize_email( (string) $value );
					}
					if ( 'textarea' === $format ) {
						return sanitize_textarea_field( (string) $value );
					}
					if ( isset( $schema['enum'] ) ) {
						return in_array( $value, $schema['enum'], true ) ? $value : ( $schema['default'] ?? '' );
					}
					return sanitize_text_field( (string) $value );
			}//end switch
		};
	}

	/**
	 * Datum (Y-m-d) prüfen.
	 *
	 * @param mixed $value Wert.
	 */
	public static function date( $value ): string {
		$value = is_string( $value ) ? trim( $value ) : '';
		return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) && checkdate( (int) substr( $value, 5, 2 ), (int) substr( $value, 8, 2 ), (int) substr( $value, 0, 4 ) ) ? $value : '';
	}

	/**
	 * Liste von Links ({label,url}) bereinigen.
	 *
	 * @param mixed $value Wert.
	 * @return list<array{label:string,url:string}>
	 */
	public static function links( $value ): array {
		$out = array();
		foreach ( is_array( $value ) ? $value : array() as $link ) {
			$url = esc_url_raw( (string) ( $link['url'] ?? '' ) );
			if ( '' === $url ) {
				continue;
			}
			$out[] = array(
				'label' => sanitize_text_field( (string) ( $link['label'] ?? '' ) ),
				'url'   => $url,
			);
		}
		return array_slice( $out, 0, 20 );
	}

	/**
	 * Feste, nicht löschbare Begriffe einer Taxonomie anlegen und schützen.
	 *
	 * @param string               $taxonomy Taxonomie.
	 * @param array<string,string> $terms    Slug => Name.
	 */
	public static function fixed_terms( string $taxonomy, array $terms ): void {
		add_filter(
			'map_meta_cap',
			static function ( array $caps, string $cap, int $user_id, array $args ) use ( $taxonomy, $terms ): array {
				if ( ! in_array( $cap, array( 'delete_term', 'edit_term' ), true ) || empty( $args[0] ) ) {
					return $caps;
				}
				$term = get_term( (int) $args[0] );
				if ( $term instanceof \WP_Term && $term->taxonomy === $taxonomy && isset( $terms[ $term->slug ] ) && 'delete_term' === $cap ) {
					return array( 'do_not_allow' );
				}
				return $caps;
			},
			10,
			4
		);
		// Feste Begriffe (A18.19–22, A21.11–14) erscheinen auf der Webseite und im Editor in der
		// aktuellen Sprache; gespeichert ist der Name aus der Sprache beim Anlegen. In der
		// klassischen Begriffsverwaltung bleibt der gespeicherte Name sichtbar.
		add_filter(
			"get_{$taxonomy}",
			static function ( $term ) use ( $terms ) {
				if ( $term instanceof \WP_Term && isset( $terms[ $term->slug ] ) && ! is_admin() ) {
					$term->name = $terms[ $term->slug ];
				}
				return $term;
			}
		);
		if ( get_option( "wir_mittendrin_terms_{$taxonomy}" ) === md5( (string) wp_json_encode( $terms ) ) ) {
			return;
		}
		foreach ( $terms as $slug => $name ) {
			if ( ! term_exists( $slug, $taxonomy ) ) {
				wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
			}
		}
		update_option( "wir_mittendrin_terms_{$taxonomy}", md5( (string) wp_json_encode( $terms ) ), true );
	}

	/**
	 * URL-Teil in der Sprache der **Webseite** (nicht der Sprache der angemeldeten Person):
	 * Permalinks müssen für alle gleich sein, sonst führen Links aus der Verwaltung ins Leere.
	 *
	 * @param string $text    Englischer URL-Teil.
	 * @param string $context Übersetzungskontext.
	 */
	public static function slug( string $text, string $context ): string {
		static $mo = array();
		$locale    = get_locale();
		if ( determine_locale() === $locale ) {
			return _x( $text, $context, 'wir-mittendrin-core' ); // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText,WordPress.WP.I18n.NonSingularStringLiteralContext -- feste URL-Teile, für make-pot in translatable_slugs() aufgeführt.
		}
		if ( ! isset( $mo[ $locale ] ) ) {
			$mo[ $locale ] = new \MO();
			$file          = dirname( WIR_MITTENDRIN_CORE_FILE ) . '/languages/wir-mittendrin-core-' . $locale . '.mo';
			if ( is_readable( $file ) ) {
				$mo[ $locale ]->import_from_file( $file );
			}
		}
		return (string) $mo[ $locale ]->translate( $text, $context );
	}

	/**
	 * Alle URL-Teile als übersetzbare Texte (damit make-pot sie erfasst; Content::slug()
	 * übersetzt sie zur Laufzeit in der Sprache der Webseite).
	 *
	 * @return list<string>
	 */
	public static function translatable_slugs(): array {
		return array(
			_x( 'projects', 'URL slug of the project archive', 'wir-mittendrin-core' ),
			_x( 'events', 'URL slug of the event archive', 'wir-mittendrin-core' ),
			_x( 'partners', 'URL slug of the partner overview', 'wir-mittendrin-core' ),
			_x( 'person', 'URL slug', 'wir-mittendrin-core' ),
			_x( 'project-category', 'URL slug', 'wir-mittendrin-core' ),
			_x( 'project-status', 'URL slug', 'wir-mittendrin-core' ),
			_x( 'event-category', 'URL slug', 'wir-mittendrin-core' ),
			_x( 'partner-category', 'URL slug', 'wir-mittendrin-core' ),
		);
	}

	/**
	 * Teaser auf Wortgrenze kürzen (Plan §12: nie Titel oder Pflichtangaben).
	 *
	 * @param string $text  Text.
	 * @param int    $words Wörter.
	 */
	public static function teaser( string $text, int $words = 24 ): string {
		return wp_trim_words( wp_strip_all_tags( $text ), $words, '…' );
	}

	/**
	 * Aufgabe in der Sprache der Webseite ausführen (Inhalte, die angelegt werden, sollen nicht in
	 * der Sprache der Verwaltung der angemeldeten Person entstehen).
	 *
	 * @template T
	 * @param callable():T $task Aufgabe.
	 * @return T
	 */
	public static function in_site_locale( callable $task ) {
		$switched = switch_to_locale( get_locale() );
		if ( $switched ) {
			unload_textdomain( 'wir-mittendrin-core' );
			load_textdomain( 'wir-mittendrin-core', dirname( WIR_MITTENDRIN_CORE_FILE ) . '/languages/wir-mittendrin-core-' . get_locale() . '.mo' );
		}
		try {
			return $task();
		} finally {
			if ( $switched ) {
				restore_previous_locale();
				unload_textdomain( 'wir-mittendrin-core' );
				load_textdomain( 'wir-mittendrin-core', dirname( WIR_MITTENDRIN_CORE_FILE ) . '/languages/wir-mittendrin-core-' . determine_locale() . '.mo' );
			}
		}
	}
}
