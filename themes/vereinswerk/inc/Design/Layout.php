<?php
/**
 * Kopf- und Fußbereich-Varianten, Design-Manifeste und Design-Optionen (Phase 3, ADR-025).
 *
 * @package Vereinswerk
 */

namespace Vereinswerk\Theme\Design;

use Vereinswerk\Kernel\V1\Kernel;
use Vereinswerk\Theme\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Prinzip:
 * - `parts/header.html` und `parts/footer.html` enthalten nur die Patterns
 *   `vereinswerk/header-auto` bzw. `vereinswerk/footer-auto`. Diese geben die gewählte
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
		add_action( 'vereinswerk_kernel_loaded', array( self::class, 'register_settings' ) );
		add_action( 'init', array( self::class, 'register_pattern_category' ) );
		add_action( 'wp_enqueue_scripts', array( self::class, 'register_scripts' ) );
		add_filter( 'render_block_core/group', array( self::class, 'enqueue_header_script' ), 10, 2 );
		add_filter( 'body_class', array( self::class, 'body_class' ) );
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
				'label'       => __( 'Header and footer', 'vereinswerk' ),
				'description' => __( 'Layout of the header and footer and the options of the active design. These settings belong to the design: each design remembers its own choice.', 'vereinswerk' ),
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
				'label'    => __( 'Header layout', 'vereinswerk' ),
				'help'     => __( 'Leave empty to use the layout recommended by the design.', 'vereinswerk' ),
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
				'label'    => __( 'Footer layout', 'vereinswerk' ),
				'help'     => __( 'Leave empty to use the layout recommended by the design.', 'vereinswerk' ),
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
				'label'    => __( 'Highlighted button in the header: label', 'vereinswerk' ),
				'help'     => __( 'For example “Donate now”. The button is only shown if a target page is set.', 'vereinswerk' ),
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
				'label'    => __( 'Highlighted button in the header: target', 'vereinswerk' ),
				'help'     => __( 'Address of the page the button leads to, for example /donate/.', 'vereinswerk' ),
				'keywords' => array( 'donate', 'button', 'link' ),
				'schema'   => array( 'maxLength' => 300 ),
			)
		);
		$registry->register(
			self::SECTION,
			'design_options',
			array(
				'type'    => 'array',
				'default' => array(),
				'label'   => __( 'Design options', 'vereinswerk' ),
				'help'    => __( 'Optional variants offered by the active design, for example the original colour.', 'vereinswerk' ),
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
		);
		$preview  = DesignManager::requested_preview();
		if ( null !== $preview && DesignManager::active() !== $preview ) {
			$snapshot = DesignManager::state()['snapshots'][ $preview ]['layout'] ?? array();
			return array_merge( $defaults, is_array( $snapshot ) ? $snapshot : array() );
		}
		try {
			$values = Kernel::instance()->store->published( self::SECTION );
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
			'vereinswerk-layout',
			array( 'label' => __( 'Vereinswerk: header and footer', 'vereinswerk' ) )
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
					'source' => 'vereinswerk/organization',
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
		$label = '' !== $label ? $label : __( 'Donate now', 'vereinswerk' );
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
			'vereinswerk-header',
			Theme::url( 'assets/js/header.js' ),
			array(),
			VEREINSWERK_THEME_VERSION,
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
			wp_enqueue_script( 'vereinswerk-header' );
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
		return $classes;
	}
}
