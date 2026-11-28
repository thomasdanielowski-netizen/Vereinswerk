<?php
/**
 * Kopf- und Fußbereich-Varianten, Design-Manifeste und Design-Optionen (Phase 3, ADR-025).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Design;

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Prinzip:
 * - `parts/header.html` und `parts/footer.html` enthalten nur die Patterns
 *   `wir-mittendrin/header-auto` bzw. `wir-mittendrin/footer-auto`. Diese geben die gewählte
 *   Variante aus (`patterns/header-{variante}.php`).
 * - Gewählt wird über den Einstellungsbereich `layout` (Registry, Eigentümer Theme). Ein leerer
 *   Wert bedeutet „Standard des Designs“ aus `designs/{slug}/design.json`.
 * - Die Werte des Bereichs `layout` gehören zum Design und werden vom Design-Manager pro
 *   Design gesichert und wiederhergestellt.
 * - Bearbeitet jemand Kopf- oder Fußbereich im Site Editor, speichert WordPress die aufgelöste
 *   Variante als eigenen Template Part; auch dieser wird pro Design gesichert.
 */
final class Layout {

	public const SECTION = 'layout';

	public const HEADERS = array( 'links', 'zentriert', 'geteilt', 'zweizeilig', 'kompakt', 'transparent', 'klassisch' );
	public const FOOTERS = array( '1sp', '2sp', '3sp', '4sp', 'kompakt', 'umfangreich', 'klassisch' );

	/**
	 * Hooks registrieren.
	 */
	public static function register(): void {
		add_action( 'wir_mittendrin_kernel_loaded', array( self::class, 'register_settings' ) );
		add_action( 'init', array( self::class, 'register_pattern_category' ) );
		add_action( 'wp_enqueue_scripts', array( self::class, 'register_scripts' ) );
		add_filter( 'render_block_core/group', array( self::class, 'enqueue_header_script' ), 10, 2 );
		add_filter( 'body_class', array( self::class, 'body_class' ) );
		add_filter( 'render_block_core/template-part', array( self::class, 'footer_top_link' ), 10, 2 );
		add_filter( 'render_block_core/site-logo', array( self::class, 'compact_logo' ), 10, 2 );
	}

	/**
	 * Link „Nach oben“ am Ende des Fußbereichs (A16), abschaltbar unter „Fußbereich“.
	 *
	 * @param string              $content Ausgabe.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function footer_top_link( string $content, array $block ): string {
		if ( 'footer' !== ( $block['attrs']['tagName'] ?? $block['attrs']['area'] ?? '' ) && 'footer' !== ( $block['attrs']['slug'] ?? '' ) ) {
			return $content;
		}
		if ( empty( self::settings()['footer_top_link'] ) || str_contains( $content, 'vw-to-top' ) ) {
			return $content;
		}
		$link = sprintf(
			'<p class="vw-to-top"><a href="#">%s <span aria-hidden="true">↑</span></a></p>',
			esc_html__( 'Back to top', 'wir-mittendrin' )
		);
		// In die farbige Fläche des Fußbereichs setzen: vor das letzte schließende </div> vor </footer>.
		$end = strrpos( $content, '</footer>' );
		$pos = false === $end ? strrpos( $content, '</div>' ) : strrpos( substr( $content, 0, $end ), '</div>' );
		return false === $pos ? $content . $link : substr_replace( $content, $link, $pos, 0 );
	}

	/**
	 * Zweites, kompaktes Logo (Bildzeichen) für Smartphones und den verkleinerten Kopfbereich
	 * beim Scrollen (Vereinsdaten „Kompaktes Logo“). Ohne Angabe bleibt das Hauptlogo.
	 *
	 * @param string              $content Ausgabe.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function compact_logo( string $content, array $block ): string {
		unset( $block );
		try {
			$id = (int) Kernel::instance()->store->get( 'organization', 'logo_compact' );
		} catch ( \Throwable $e ) {
			$id = 0;
		}
		if ( $id <= 0 || '' === $content || str_contains( $content, 'vw-logo-compact' ) ) {
			return $content;
		}
		$image = wp_get_attachment_image(
			$id,
			'thumbnail',
			false,
			array(
				'class'   => 'vw-logo-compact',
				'alt'     => '',
				'loading' => 'eager',
			)
		);
		if ( '' === $image ) {
			return $content;
		}
		$pos = strrpos( $content, '</a>' );
		return false === $pos ? $content : substr_replace( $content, $image, $pos, 0 );
	}

	/**
	 * Einstellungsbereich `layout`.
	 *
	 * @param Kernel $kernel Kern.
	 */
	public static function register_settings( Kernel $kernel ): void {
		$registry = $kernel->registry;
		if ( $registry->has_section( self::SECTION ) ) {
			return;
		}
		$registry->register_section(
			self::SECTION,
			array(
				'label'       => __( 'Header and footer', 'wir-mittendrin' ),
				'description' => __( 'Layout of the header and footer and the options of the active design. These settings belong to the design: each design remembers its own choice.', 'wir-mittendrin' ),
				'capability'  => 'edit_theme_options',
				'owner'       => 'theme',
				'area'        => 'design',
			)
		);
		$registry->register(
			self::SECTION,
			'header_variant',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Header layout', 'wir-mittendrin' ),
				'help'     => __( 'Leave empty to use the layout recommended by the design.', 'wir-mittendrin' ),
				'keywords' => array( 'header', 'menu', 'logo', 'navigation' ),
				'schema'   => array( 'enum' => array_merge( array( '' ), self::HEADERS ) ),
			)
		);
		$registry->register(
			self::SECTION,
			'footer_variant',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Footer layout', 'wir-mittendrin' ),
				'help'     => __( 'Leave empty to use the layout recommended by the design.', 'wir-mittendrin' ),
				'keywords' => array( 'footer', 'contact', 'imprint' ),
				'schema'   => array( 'enum' => array_merge( array( '' ), self::FOOTERS ) ),
			)
		);
		$registry->register(
			self::SECTION,
			'header_button_label',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Highlighted button in the header: label', 'wir-mittendrin' ),
				'help'     => __( 'For example “Donate now”. The button is only shown if a target page is set.', 'wir-mittendrin' ),
				'keywords' => array( 'donate', 'button', 'call to action' ),
				'schema'   => array( 'maxLength' => 40 ),
			)
		);
		$registry->register(
			self::SECTION,
			'header_button_url',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Highlighted button in the header: target', 'wir-mittendrin' ),
				'help'     => __( 'Address of the page the button leads to, for example /donate/.', 'wir-mittendrin' ),
				'keywords' => array( 'donate', 'button', 'link' ),
				'schema'   => array( 'maxLength' => 300 ),
			)
		);
		if ( $registry->has_section( 'organization' ) && ! array_key_exists( 'logo_compact', $registry->defaults( 'organization' ) ) ) {
			$registry->register(
				'organization',
				'logo_compact',
				array(
					'type'     => 'integer',
					'default'  => 0,
					'label'    => __( 'Compact logo (symbol)', 'wir-mittendrin' ),
					'help'     => __( 'Optional: a small version of your logo, for example only the symbol. It is shown on smartphones and when the header gets smaller while scrolling.', 'wir-mittendrin' ),
					'keywords' => array( 'logo', 'icon', 'symbol', 'mobile' ),
					'owner'    => 'theme',
					'mode'     => 'expert',
					'schema'   => array( 'minimum' => 0 ),
				)
			);
		}
		$registry->register(
			self::SECTION,
			'logo_size',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Logo size', 'wir-mittendrin' ),
				'help'     => __( 'Leave empty to use the size recommended by the design. On smartphones the logo is shown a little smaller.', 'wir-mittendrin' ),
				'keywords' => array( 'logo', 'bigger', 'smaller', 'size' ),
				'schema'   => array( 'enum' => array( '', 'small', 'medium', 'large' ) ),
			)
		);
		$registry->register(
			self::SECTION,
			'header_sticky',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Keep the header visible when scrolling', 'wir-mittendrin' ),
				'help'     => __( 'Leave empty to use the behaviour of the header layout.', 'wir-mittendrin' ),
				'keywords' => array( 'sticky', 'fixed', 'scroll', 'header' ),
				'schema'   => array( 'enum' => array( '', 'on', 'off' ) ),
			)
		);
		$registry->register(
			self::SECTION,
			'footer_top_link',
			array(
				'type'     => 'boolean',
				'default'  => true,
				'label'    => __( 'Link “Back to top” in the footer', 'wir-mittendrin' ),
				'help'     => __( 'Helps visitors on long pages to get back to the menu quickly.', 'wir-mittendrin' ),
				'keywords' => array( 'scroll to top', 'top', 'footer' ),
			)
		);
		$registry->register(
			self::SECTION,
			'card_look',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Appearance of cards', 'wir-mittendrin' ),
				'help'     => __( 'Applies to all cards in the style “Card”. Leave empty to use the look of the design.', 'wir-mittendrin' ),
				'keywords' => array( 'boxes', 'cards', 'shadow', 'border' ),
				'schema'   => array( 'enum' => array( '', 'flaeche', 'rahmen', 'schatten', 'ohne' ) ),
			)
		);
		$registry->register(
			self::SECTION,
			'card_radius',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Corners of cards and boxes', 'wir-mittendrin' ),
				'help'     => __( 'Applies to all card styles. Leave empty to use the corners of the design.', 'wir-mittendrin' ),
				'keywords' => array( 'corners', 'rounded', 'radius', 'boxes' ),
				'schema'   => array( 'enum' => array( '', 'eckig', 'leicht', 'rund' ) ),
			)
		);
		$registry->register(
			self::SECTION,
			'card_spacing',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Inner spacing of cards', 'wir-mittendrin' ),
				'help'     => __( 'Space between the edge of a card and its content.', 'wir-mittendrin' ),
				'keywords' => array( 'padding', 'spacing', 'boxes', 'cards' ),
				'schema'   => array( 'enum' => array( '', 'kompakt', 'normal', 'grosszuegig' ) ),
			)
		);
		$registry->register(
			self::SECTION,
			'design_options',
			array(
				'type'    => 'array',
				'default' => array(),
				'label'   => __( 'Design options', 'wir-mittendrin' ),
				'help'    => __( 'Optional variants offered by the active design, for example the original colour.', 'wir-mittendrin' ),
				'mode'    => 'expert',
				'schema'  => array(
					'items'       => array(
						'type'    => 'string',
						'pattern' => '^[a-z0-9-]{1,40}$',
					),
					'uniqueItems' => true,
				),
			)
		);
	}

	/**
	 * Werte des Bereichs `layout` (veröffentlicht; in der Vorschau eines anderen Designs aus dessen Snapshot).
	 *
	 * @return array<string,mixed>
	 */
	public static function settings(): array {
		$defaults = array(
			'header_variant'      => '',
			'footer_variant'      => '',
			'header_button_label' => '',
			'header_button_url'   => '',
			'design_options'      => array(),
			'logo_size'           => '',
			'header_sticky'       => '',
			'footer_top_link'     => true,
			'card_look'           => '',
			'card_radius'         => '',
			'card_spacing'        => '',
		);
		$preview  = DesignManager::requested_preview();
		if ( null !== $preview && DesignManager::active() !== $preview ) {
			$snapshot = DesignManager::state()['snapshots'][ $preview ]['layout'] ?? array();
			return array_merge( $defaults, is_array( $snapshot ) ? $snapshot : array() );
		}
		// Vorschau mit Entwurf: auch unveröffentlichte Einstellungen dieses Bereichs zeigen
		// (nur in der geprüften Vorschau-Anfrage, nichts wird geschrieben).
		$with_draft = null !== $preview && ! empty( $_GET[ DesignManager::PREVIEW_DRAFT ] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce in requested_preview() geprüft.
		try {
			$values = $with_draft
				? Kernel::instance()->store->effective( self::SECTION, true )
				: Kernel::instance()->store->published( self::SECTION );
		} catch ( \LogicException $e ) {
			$values = array();
		}
		return array_merge( $defaults, $values );
	}

	/**
	 * Manifest eines Designs (`designs/{slug}/design.json`).
	 *
	 * @param string $slug Design.
	 * @return array<string,mixed>
	 */
	public static function manifest( string $slug ): array {
		$designs = DesignManager::designs();
		if ( ! isset( $designs[ $slug ] ) ) {
			return array();
		}
		$file = $designs[ $slug ]['dir'] . '/design.json';
		$data = is_readable( $file ) ? wp_json_file_decode( $file, array( 'associative' => true ) ) : null;
		return is_array( $data ) ? $data : array();
	}

	/**
	 * Wirksame Kopfbereich-Variante.
	 */
	public static function header_variant(): string {
		$chosen = (string) self::settings()['header_variant'];
		if ( in_array( $chosen, self::HEADERS, true ) ) {
			return $chosen;
		}
		$default = (string) ( self::manifest( DesignManager::effective() )['header'] ?? 'links' );
		return in_array( $default, self::HEADERS, true ) ? $default : 'links';
	}

	/**
	 * Wirksame Fußbereich-Variante.
	 */
	public static function footer_variant(): string {
		$chosen = (string) self::settings()['footer_variant'];
		if ( in_array( $chosen, self::FOOTERS, true ) ) {
			return $chosen;
		}
		$default = (string) ( self::manifest( DesignManager::effective() )['footer'] ?? '4sp' );
		return in_array( $default, self::FOOTERS, true ) ? $default : '4sp';
	}

	/**
	 * Aktivierte Optionen eines Designs (nur solche, die das Manifest anbietet).
	 *
	 * @param string $slug Design.
	 * @return array<string,array<string,mixed>> Option => Definition.
	 */
	public static function enabled_options( string $slug ): array {
		$offered = (array) ( self::manifest( $slug )['options'] ?? array() );
		$enabled = array();
		foreach ( (array) self::settings()['design_options'] as $option ) {
			if ( is_string( $option ) && isset( $offered[ $option ] ) && is_array( $offered[ $option ] ) ) {
				$enabled[ $option ] = $offered[ $option ];
			}
		}
		return $enabled;
	}

	/**
	 * Pattern-Kategorie für die Varianten (nicht im Inserter sichtbar).
	 */
	public static function register_pattern_category(): void {
		register_block_pattern_category(
			'wir-mittendrin-layout',
			array( 'label' => __( 'Wir-mittendrin: header and footer', 'wir-mittendrin' ) )
		);
	}

	/**
	 * Markup eines Absatzes, der an Vereinsdaten gebunden ist.
	 *
	 * @param string              $key   Schlüssel (siehe Organization::DERIVED_KEYS und Felder).
	 * @param array<string,mixed> $attrs Weitere Blockattribute.
	 */
	public static function bound( string $key, array $attrs = array() ): string {
		$attrs['metadata'] = array(
			'bindings' => array(
				'content' => array(
					'source' => 'wir-mittendrin/organization',
					'args'   => array( 'key' => $key ),
				),
			),
		);
		$classes           = array();
		if ( isset( $attrs['fontSize'] ) ) {
			$classes[] = 'has-' . $attrs['fontSize'] . '-font-size';
		}
		if ( isset( $attrs['className'] ) ) {
			$classes[] = $attrs['className'];
		}
		$class = array() === $classes ? '' : ' class="' . esc_attr( implode( ' ', $classes ) ) . '"';
		return '<!-- wp:paragraph ' . wp_json_encode( $attrs ) . " -->\n<p{$class}></p>\n<!-- /wp:paragraph -->";
	}

	/**
	 * Hervorgehobener Button im Kopfbereich (nur, wenn ein Ziel eingestellt ist).
	 *
	 * @param string $style Block-Style des Buttons (fill|outline).
	 */
	public static function header_button( string $style = 'fill' ): string {
		$settings = self::settings();
		$url      = trim( (string) $settings['header_button_url'] );
		if ( '' === $url ) {
			return '';
		}
		$label = trim( (string) $settings['header_button_label'] );
		$label = '' !== $label ? $label : __( 'Donate now', 'wir-mittendrin' );
		$class = 'outline' === $style ? ' is-style-outline' : '';
		$attrs = 'outline' === $style ? array( 'className' => 'is-style-outline' ) : array();
		return '<!-- wp:buttons {"className":"vw-header-button"} --><div class="wp-block-buttons vw-header-button">'
			. '<!-- wp:button ' . ( array() === $attrs ? '' : wp_json_encode( $attrs ) . ' ' ) . '--><div class="wp-block-button' . $class . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></div><!-- /wp:button -->'
			. '</div><!-- /wp:buttons -->';
	}

	/**
	 * Inhalt einer Variante (für die Auto-Patterns).
	 *
	 * @param string $area header|footer.
	 */
	public static function variant_markup( string $area ): string {
		$variant = 'header' === $area ? self::header_variant() : self::footer_variant();
		$file    = Theme::path( "patterns/{$area}-{$variant}.php" );
		if ( ! is_readable( $file ) ) {
			return '';
		}
		ob_start();
		include $file;
		return (string) ob_get_clean();
	}

	/**
	 * Kleines Skript für den Zustand „beim Scrollen“ (nur registriert; geladen, wenn ein
	 * fixierter Kopfbereich ausgegeben wird).
	 */
	public static function register_scripts(): void {
		wp_register_script(
			'wir-mittendrin-header',
			Theme::url( 'assets/js/header.js' ),
			array(),
			WIR_MITTENDRIN_THEME_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	/**
	 * Lädt das Header-Skript, sobald ein fixierter Kopfbereich gerendert wird.
	 *
	 * @param string              $content Markup.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function enqueue_header_script( string $content, array $block ): string {
		$class = (string) ( $block['attrs']['className'] ?? '' );
		if ( str_contains( $class, 'vw-is-sticky' ) && ! is_admin() ) {
			wp_enqueue_script( 'wir-mittendrin-header' );
		}
		return $content;
	}

	/**
	 * Body-Klasse `vw-has-hero`, wenn der Inhalt mit einem Banner (Cover) beginnt; ein
	 * transparenter Kopfbereich liegt nur dann über dem Banner.
	 *
	 * @param string[] $classes Klassen.
	 * @return string[]
	 */
	public static function body_class( array $classes ): array {
		if ( is_singular() ) {
			$post   = get_post();
			$blocks = $post ? parse_blocks( (string) $post->post_content ) : array();
			$blocks = array_values( array_filter( $blocks, static fn( array $b ): bool => null !== $b['blockName'] ) );
			if ( isset( $blocks[0] ) && 'core/cover' === $blocks[0]['blockName'] && 'full' === ( $blocks[0]['attrs']['align'] ?? '' ) ) {
				$classes[] = 'vw-has-hero';
			}
		}
		$classes[] = 'vw-header-' . sanitize_html_class( self::header_variant() );
		$settings  = self::settings();
		// Einstellungen aus „Webseite gestalten“ wirken über Klassen und CSS-Variablen (base.css).
		foreach ( array(
			'logo_size'     => 'vw-logo-',
			'header_sticky' => 'vw-sticky-',
			'card_look'     => 'vw-cards-',
			'card_radius'   => 'vw-card-radius-',
			'card_spacing'  => 'vw-card-space-',
		) as $key => $prefix ) {
			$value = (string) ( $settings[ $key ] ?? '' );
			if ( '' !== $value ) {
				$classes[] = $prefix . sanitize_html_class( $value );
			}
		}
		return $classes;
	}
}
