<?php
/**
 * Vorlagenbibliothek: Kategorien und Metadaten-Register (Phase 4b-2, Plan §9.2, ADR-029).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Editor;

use WirMittendrin\Kernel\V1\Kernel;
use WP_Block_Patterns_Registry;

defined( 'ABSPATH' ) || exit;

/**
 * Liefert die Vorlagen der Bibliothek mit Kategorie, Beschreibung, Einsatzbeispiel,
 * Suchbegriffen und benötigtem Modul. Der Inhalt der Vorlagen bleibt im Core-Register
 * (`register_block_pattern`); die Bibliothek ergänzt nur Metadaten. Andere Komponenten
 * (Plugin, Module) ergänzen Einträge über den Filter `wir_mittendrin_pattern_library`.
 */
final class PatternLibrary {

	/**
	 * Präfix der Kategorien.
	 */
	public const PREFIX = 'wir-mittendrin-';

	/**
	 * Benutzer-Meta für Favoriten und „Zuletzt verwendet“.
	 */
	public const USER_META = 'wir_mittendrin_library';

	/**
	 * Höchstzahl „Zuletzt verwendet“.
	 */
	public const MAX_RECENT = 8;

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'init', array( self::class, 'register_categories' ), 9 );
		add_action( 'init', array( self::class, 'register_meta' ) );
	}

	/**
	 * Kategorien der Bibliothek in fester Reihenfolge.
	 *
	 * @return array<string,string> Slug => Bezeichnung.
	 */
	public static function categories(): array {
		return array(
			'wir-mittendrin-banner'         => __( 'Hero and banners', 'wir-mittendrin' ),
			'wir-mittendrin-text-bild'      => __( 'Text and image', 'wir-mittendrin' ),
			'wir-mittendrin-karten'         => __( 'Cards', 'wir-mittendrin' ),
			'wir-mittendrin-boxen'          => __( 'Boxes', 'wir-mittendrin' ),
			'wir-mittendrin-zahlen'         => __( 'Numbers', 'wir-mittendrin' ),
			'wir-mittendrin-hinweise'       => __( 'Quotes and notices', 'wir-mittendrin' ),
			'wir-mittendrin-aufrufe'        => __( 'Calls to action', 'wir-mittendrin' ),
			'wir-mittendrin-informationen'  => __( 'Information', 'wir-mittendrin' ),
			'wir-mittendrin-faq-downloads'  => __( 'FAQ and downloads', 'wir-mittendrin' ),
			'wir-mittendrin-medien'         => __( 'Media', 'wir-mittendrin' ),
			'wir-mittendrin-beitraege'      => __( 'Posts', 'wir-mittendrin' ),
			'wir-mittendrin-elemente'       => __( 'Small elements', 'wir-mittendrin' ),
			'wir-mittendrin-startseiten'    => __( 'Home pages', 'wir-mittendrin' ),
			'wir-mittendrin-seiten'         => __( 'Pages', 'wir-mittendrin' ),
			'wir-mittendrin-vereinsinhalte' => __( 'Projects, events and team', 'wir-mittendrin' ),
		);
	}

	/**
	 * Kategorien im Core-Register anmelden (auch der Core-Inserter zeigt sie).
	 */
	public static function register_categories(): void {
		foreach ( self::categories() as $slug => $label ) {
			register_block_pattern_category( $slug, array( 'label' => $label ) );
		}
	}

	/**
	 * Benutzer-Meta für Favoriten und zuletzt verwendete Vorlagen (über /wp/v2/users/me).
	 */
	public static function register_meta(): void {
		register_meta(
			'user',
			self::USER_META,
			array(
				'type'              => 'object',
				'single'            => true,
				'default'           => array(
					'favorites' => array(),
					'recent'    => array(),
				),
				'sanitize_callback' => array( self::class, 'sanitize_user_meta' ),
				'auth_callback'     => static fn(): bool => current_user_can( 'edit_posts' ),
				'show_in_rest'      => array(
					'schema' => array(
						'type'                 => 'object',
						'additionalProperties' => false,
						'properties'           => array(
							'favorites' => array(
								'type'  => 'array',
								'items' => array( 'type' => 'string' ),
							),
							'recent'    => array(
								'type'  => 'array',
								'items' => array( 'type' => 'string' ),
							),
						),
					),
				),
			)
		);
	}

	/**
	 * Favoriten und Verlauf bereinigen (nur Vorlagennamen, ohne Doppelte, begrenzt).
	 *
	 * @param mixed $value Rohwert.
	 * @return array{favorites: list<string>, recent: list<string>}
	 */
	public static function sanitize_user_meta( $value ): array {
		$value = is_array( $value ) ? $value : array();
		$clean = static function ( $values, int $max ): array {
			$out = array();
			foreach ( is_array( $values ) ? $values : array() as $name ) {
				$name = is_string( $name ) ? sanitize_text_field( $name ) : '';
				if ( '' !== $name && preg_match( '#^[a-z0-9_/-]+$#', $name ) && ! in_array( $name, $out, true ) ) {
					$out[] = $name;
				}
			}
			return array_slice( $out, 0, $max );
		};
		return array(
			'favorites' => $clean( $value['favorites'] ?? array(), 100 ),
			'recent'    => $clean( $value['recent'] ?? array(), self::MAX_RECENT ),
		);
	}

	/**
	 * Alle Einträge der Bibliothek (ohne Inhalt).
	 *
	 * @return list<array{name: string, title: string, description: string, categories: list<string>, keywords: list<string>, use: string, module: string, available: bool, reason: string, postTypes: list<string>, template: string, preview: string}>
	 */
	public static function items(): array {
		$meta  = self::meta();
		$items = array();
		foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
			$name = (string) $pattern['name'];
			$cats = array_values( array_filter( (array) ( $pattern['categories'] ?? array() ), static fn( $c ): bool => isset( self::categories()[ $c ] ) ) );
			if ( array() === $cats || false === ( $pattern['inserter'] ?? true ) ) {
				continue;
			}
			$extra  = $meta[ $name ] ?? array();
			$module = (string) ( $extra['module'] ?? '' );
			$reason = self::unavailable_reason( $module );
			// Ganze Seiten bestehen aus Verweisen: Plugin-Blöcke darin zählen mit.
			if ( '' === $reason && array() !== self::missing_blocks( self::expand( (string) ( $pattern['content'] ?? '' ) ) ) ) {
				$reason = 'plugin';
			}
			$items[] = array(
				'name'        => $name,
				'title'       => (string) $pattern['title'],
				'description' => (string) ( $pattern['description'] ?? '' ),
				'categories'  => $cats,
				'keywords'    => array_values( array_map( 'strval', (array) ( $pattern['keywords'] ?? array() ) ) ),
				'use'         => (string) ( $extra['use'] ?? '' ),
				'module'      => $module,
				'available'   => '' === $reason,
				'reason'      => $reason,
				'postTypes'   => array_values( array_map( 'strval', (array) ( $pattern['postTypes'] ?? array() ) ) ),
				'template'    => (string) ( $extra['template'] ?? '' ),
				'preview'     => self::preview_url( $name ),
			);
		}//end foreach
		// Reihenfolge: Kategorien wie in categories(), innerhalb davon wie im Metadaten-Register.
		$cat_order  = array_flip( array_keys( self::categories() ) );
		$meta_order = array_flip( array_keys( $meta ) );
		usort(
			$items,
			static fn( array $a, array $b ): int => array( $cat_order[ $a['categories'][0] ] ?? 99, $meta_order[ $a['name'] ] ?? 999 )
				<=> array( $cat_order[ $b['categories'][0] ] ?? 99, $meta_order[ $b['name'] ] ?? 999 )
		);
		/**
		 * Einträge der Vorlagenbibliothek ergänzen oder ändern.
		 *
		 * @param array $items Einträge (siehe PatternLibrary::items()).
		 */
		$items = (array) apply_filters( 'wir_mittendrin_pattern_library', $items );
		return array_values( array_filter( $items, static fn( $i ): bool => is_array( $i ) && isset( $i['name'], $i['title'] ) ) );
	}

	/**
	 * Statisches Vorschaubild einer Theme-Vorlage (WebP, Design „Gemeinschaft“, Phase 5b).
	 *
	 * @param string $name Vorlagenname.
	 */
	public static function preview_url( string $name ): string {
		if ( ! str_starts_with( $name, 'wir-mittendrin/' ) ) {
			return '';
		}
		$slug = substr( $name, strlen( 'wir-mittendrin/' ) );
		if ( ! preg_match( '#^[a-z0-9-]+$#', $slug ) || ! is_readable( \WirMittendrin\Theme\Theme::path( 'assets/previews/' . $slug . '.webp' ) ) ) {
			return '';
		}
		return \WirMittendrin\Theme\Theme::url( 'assets/previews/' . $slug . '.webp' );
	}

	/**
	 * Metadaten der mitgelieferten Vorlagen (Einsatzbeispiel, Modul).
	 *
	 * @return array<string,array{use?: string, module?: string, template?: string}>
	 */
	public static function meta(): array {
		$file = __DIR__ . '/pattern-meta.php';
		$meta = is_readable( $file ) ? include $file : array();
		$meta = is_array( $meta ) ? $meta : array();
		$file = __DIR__ . '/pattern-templates.php';
		$tpls = is_readable( $file ) ? include $file : array();
		foreach ( is_array( $tpls ) ? $tpls : array() as $name => $template ) {
			$meta[ $name ]['template'] = (string) $template;
		}
		return $meta;
	}

	/**
	 * Warum eine Vorlage nicht nutzbar ist ('' = nutzbar).
	 *
	 * @param string $module Benötigtes Modul ('' = keines).
	 */
	public static function unavailable_reason( string $module ): string {
		if ( '' === $module ) {
			return '';
		}
		if ( ! defined( 'WIR_MITTENDRIN_CORE_VERSION' ) ) {
			return 'plugin';
		}
		return self::module_enabled( $module ) ? '' : 'module';
	}

	/**
	 * Blöcke des Begleitplugins, die eine Vorlage braucht, die aber nicht registriert sind
	 * (Plugin nicht aktiv oder nicht gebaut; ADR-031).
	 *
	 * @param string $content Inhalt der Vorlage.
	 * @return list<string>
	 */
	public static function missing_blocks( string $content ): array {
		if ( ! preg_match_all( '#<!--\s+wp:(wir-mittendrin/[a-z0-9-]+)#', $content, $matches ) ) {
			return array();
		}
		$registry = \WP_Block_Type_Registry::get_instance();
		$missing  = array();
		foreach ( array_unique( $matches[1] ) as $name ) {
			if ( ! $registry->is_registered( $name ) ) {
				$missing[] = $name;
			}
		}
		return $missing;
	}

	/**
	 * Ist ein Modul des Begleitplugins eingeschaltet?
	 *
	 * @param string $module Modul-ID (z. B. `events`).
	 */
	public static function module_enabled( string $module ): bool {
		try {
			$store = Kernel::instance()->store;
			return true === $store->get( 'modules', $module );
		} catch ( \Throwable $e ) {
			return false;
		}
	}

	/**
	 * Inhalt einer Vorlage mit aufgelösten Verweisen auf andere Vorlagen
	 * (`<!-- wp:pattern {"slug":…} /-->`), z. B. für Seiten aus Assistent und Schnellstart.
	 *
	 * @param string $name  Vorlagenname.
	 * @param int    $depth Schutz vor Schleifen.
	 */
	public static function content( string $name, int $depth = 0 ): string {
		if ( $depth > 3 ) {
			return '';
		}
		// Theme-Vorlagen frisch aus der Datei, damit Texte in der aktuell gesetzten Sprache
		// erscheinen (das Core-Register hält den Inhalt in der Sprache der ersten Abfrage vor).
		$slug = str_starts_with( $name, 'wir-mittendrin/' ) ? substr( $name, strlen( 'wir-mittendrin/' ) ) : '';
		$file = '' !== $slug ? \WirMittendrin\Theme\Theme::path( 'patterns/' . $slug . '.php' ) : '';
		if ( '' !== $file && preg_match( '#^[a-z0-9-]+$#', $slug ) && is_readable( $file ) ) {
			ob_start();
			include $file;
			return self::expand( (string) ob_get_clean(), $depth );
		}
		$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $name );
		return null === $pattern ? '' : self::expand( (string) $pattern['content'], $depth );
	}

	/**
	 * Statische Boxen aus Phase 5 und ihre modulgebundenen Gegenstücke (Phase 6a). In ganzen
	 * Seiten (Assistent, Schnellstart, Bibliothek) wird bei eingeschaltetem Modul die automatisch
	 * gefüllte Fassung verwendet, damit neue Einträge von selbst erscheinen (A18.32).
	 *
	 * @return array<string,array{0:string,1:string}> Vorlage => [Modul, Ersatz].
	 */
	public static function module_variants(): array {
		return array(
			'wir-mittendrin/box-projekt'              => array( 'projects', 'wir-mittendrin/abschnitt-projekte-karten' ),
			'wir-mittendrin/box-veranstaltung'        => array( 'events', 'wir-mittendrin/abschnitt-termine-karten' ),
			'wir-mittendrin/box-person'               => array( 'people', 'wir-mittendrin/abschnitt-personen-kontakt' ),
			'wir-mittendrin/box-partner'              => array( 'partners', 'wir-mittendrin/abschnitt-partner-logos' ),
			'wir-mittendrin/abschnitt-bankverbindung' => array( 'donations', 'wir-mittendrin/abschnitt-spendenbox' ),
			'wir-mittendrin/abschnitt-kontakt'        => array( 'forms', 'wir-mittendrin/abschnitt-kontakt-formular' ),
		);
	}

	/**
	 * Modulgebundene Fassung einer Vorlage, falls das Modul eingeschaltet ist.
	 *
	 * @param string $name Vorlagenname.
	 */
	public static function bound_to_module( string $name ): string {
		$map = self::module_variants();
		if ( isset( $map[ $name ] ) && defined( 'WIR_MITTENDRIN_CORE_VERSION' ) && self::module_enabled( $map[ $name ][0] ) ) {
			return $map[ $name ][1];
		}
		return $name;
	}

	/**
	 * Verweise auf Vorlagen in einem Inhalt auflösen.
	 *
	 * @param string $content Blockinhalt.
	 * @param int    $depth   Tiefe.
	 */
	public static function expand( string $content, int $depth = 0 ): string {
		return (string) preg_replace_callback(
			'#<!-- wp:pattern (\{[^}]*\}) /-->#',
			static function ( array $m ) use ( $depth ): string {
				$attrs = json_decode( $m[1], true );
				$slug  = is_array( $attrs ) && isset( $attrs['slug'] ) ? (string) $attrs['slug'] : '';
				return '' === $slug ? '' : self::content( self::bound_to_module( $slug ), $depth + 1 );
			},
			$content
		);
	}

	/**
	 * Daten für den Editor (inline, ohne zusätzliche Anfrage).
	 *
	 * @return array{categories: list<array{slug: string, label: string}>, items: list<array<string,mixed>>, canManageModules: bool, modulesUrl: string}
	 */
	public static function editor_data(): array {
		$cats = array();
		foreach ( self::categories() as $slug => $label ) {
			$cats[] = array(
				'slug'  => $slug,
				'label' => $label,
			);
		}
		return array(
			'categories'       => $cats,
			'items'            => self::items(),
			'canManageModules' => current_user_can( 'manage_options' ),
			'modulesUrl'       => admin_url( 'admin.php?page=wir-mittendrin#/verwalten/module' ),
		);
	}
}
