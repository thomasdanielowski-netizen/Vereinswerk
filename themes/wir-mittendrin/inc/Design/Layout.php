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
		add_filter( 'render_block_core/group', array( self::class, 'header_extras' ), 20, 2 );
		add_filter( 'render_block_core/navigation', array( self::class, 'header_search_after_menu' ), 20, 2 );
		add_filter( 'render_block_core/template-part', array( self::class, 'header_bars' ), 20, 2 );
		add_action( 'wp_enqueue_scripts', array( self::class, 'footer_order_css' ), 20 );
		add_filter( 'wp_theme_json_data_theme', array( self::class, 'fixed_type_sizes' ), 30 );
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
	 * Weitere Logos aus den Vereinsdaten: kompaktes Logo (Bildzeichen) für Smartphones und den
	 * verkleinerten Kopfbereich beim Scrollen, Logo für dunkle Hintergründe (Fußbereich,
	 * transparenter Kopfbereich über dem Banner). Ohne Angabe bleibt das Hauptlogo.
	 *
	 * @param string              $content Ausgabe.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function compact_logo( string $content, array $block ): string {
		unset( $block );
		if ( '' === $content || str_contains( $content, 'vw-logo-compact' ) || str_contains( $content, 'vw-logo-dark' ) ) {
			return $content;
		}
		try {
			$store   = Kernel::instance()->store;
			$compact = (int) $store->get( 'organization', 'logo_compact' );
			$dark    = (int) $store->get( 'organization', 'logo_dark' );
		} catch ( \Throwable $e ) {
			return $content;
		}
		// Das jeweils sichtbare Logo trägt den Namen des Links (sonst Link ohne Namen, wenn das
		// Hauptlogo per CSS ausgeblendet ist – etwa das dunkle Logo im Fußbereich).
		$alt  = '';
		$main = new \WP_HTML_Tag_Processor( $content );
		if ( $main->next_tag( array( 'tag_name' => 'img' ) ) ) {
			$alt = trim( (string) $main->get_attribute( 'alt' ) );
		}
		if ( '' === $alt ) {
			$alt = (string) get_bloginfo( 'name' );
		}
		$extra = '';
		if ( $compact > 0 ) {
			$extra .= wp_get_attachment_image(
				$compact,
				'thumbnail',
				false,
				array(
					'class'   => 'vw-logo-compact',
					'alt'     => $alt,
					'loading' => 'eager',
				)
			);
		}
		// Logo für dunkle Hintergründe (A15.10): gleiche Breite wie das Hauptlogo.
		if ( $dark > 0 ) {
			$width = 0;
			$tags  = new \WP_HTML_Tag_Processor( $content );
			if ( $tags->next_tag( array( 'tag_name' => 'img' ) ) ) {
				$width = (int) $tags->get_attribute( 'width' );
			}
			$attrs = array(
				'class'   => 'vw-logo-dark',
				'alt'     => $alt,
				'loading' => 'eager',
			);
			if ( $width > 0 ) {
				$attrs['style'] = 'width:' . $width . 'px';
			}
			$extra .= wp_get_attachment_image( $dark, 'medium', false, $attrs );
		}
		if ( '' === $extra ) {
			return $content;
		}
		$pos = strrpos( $content, '</a>' );
		return false === $pos ? $content : substr_replace( $content, $extra, $pos, 0 );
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
		if ( $registry->has_section( 'organization' ) && ! array_key_exists( 'logo_dark', $registry->defaults( 'organization' ) ) ) {
			$registry->register(
				'organization',
				'logo_dark',
				array(
					'type'     => 'integer',
					'ref'      => 'attachment',
					'default'  => 0,
					'label'    => __( 'Logo for dark backgrounds', 'wir-mittendrin' ),
					'help'     => __( 'Optional: a light version of your logo. It is shown in the footer and in a transparent header over a banner.', 'wir-mittendrin' ),
					'keywords' => array( 'logo', 'dark', 'light', 'white', 'footer' ),
					'owner'    => 'theme',
					'mode'     => 'expert',
					'schema'   => array( 'minimum' => 0 ),
				)
			);
		}
		if ( $registry->has_section( 'organization' ) && ! array_key_exists( 'logo_compact', $registry->defaults( 'organization' ) ) ) {
			$registry->register(
				'organization',
				'logo_compact',
				array(
					'type'     => 'integer',
					'ref'      => 'attachment',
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
		self::register_phase5a( $registry );
	}

	/**
	 * Einstellungen aus Phase 5a: Kopfbereich-Extras (A15), Reihenfolge im Fußbereich (A16.23),
	 * Typografie und Layout (A17), Button- und Bildstil, Lesbarkeit (Freigabe 8: aus 4b-1 verschoben).
	 *
	 * @param \WirMittendrin\Kernel\V1\Settings\Registry $registry Registry.
	 */
	private static function register_phase5a( $registry ): void {
		$bool = static fn( string $label, string $help, bool $fallback = false, string $mode = 'beginner', array $keywords = array() ): array => array(
			'type'     => 'boolean',
			'default'  => $fallback,
			'label'    => $label,
			'help'     => $help,
			'mode'     => $mode,
			'keywords' => $keywords,
		);
		$enum = static fn( string $label, string $help, array $values, string $mode = 'expert', array $keywords = array() ): array => array(
			'type'     => 'string',
			'default'  => '',
			'label'    => $label,
			'help'     => $help,
			'mode'     => $mode,
			'keywords' => $keywords,
			'schema'   => array( 'enum' => array_merge( array( '' ), $values ) ),
		);
		$defs = array(
			'header_site_title' => $bool( __( 'Show the name of the organisation next to the logo', 'wir-mittendrin' ), __( 'Useful if the logo does not contain the name.', 'wir-mittendrin' ), false, 'beginner', array( 'site title', 'name', 'logo' ) ),
			'header_tagline'    => $bool( __( 'Show the subtitle below the name', 'wir-mittendrin' ), __( 'The subtitle is set under Settings › General (“Tagline”).', 'wir-mittendrin' ), false, 'expert', array( 'tagline', 'subtitle' ) ),
			'topbar'            => $bool( __( 'Information bar above the header', 'wir-mittendrin' ), __( 'A narrow bar with phone, e-mail and social media from the organisation details.', 'wir-mittendrin' ), false, 'beginner', array( 'top bar', 'phone', 'e-mail', 'social media' ) ),
			'topbar_phone'      => $bool( __( 'Phone number in the information bar', 'wir-mittendrin' ), __( 'The phone number from the organisation details.', 'wir-mittendrin' ), true, 'expert' ),
			'topbar_email'      => $bool( __( 'E-mail address in the information bar', 'wir-mittendrin' ), __( 'The e-mail address from the organisation details.', 'wir-mittendrin' ), true, 'expert' ),
			'topbar_social'     => $bool( __( 'Social media links in the information bar', 'wir-mittendrin' ), __( 'The addresses are entered under Organisation details › Social media.', 'wir-mittendrin' ), true, 'expert' ),
			'header_search'     => $bool( __( 'Search in the header', 'wir-mittendrin' ), __( 'A search field next to the menu.', 'wir-mittendrin' ), false, 'beginner', array( 'search' ) ),
			'breadcrumbs'       => $bool( __( 'Breadcrumb navigation below the header', 'wir-mittendrin' ), __( 'Shows where a page is located, e.g. “Home › Projects › School garden”. Not on the home page.', 'wir-mittendrin' ), false, 'expert', array( 'breadcrumbs', 'path' ) ),
			// Kopfbereich beim Scrollen (Änderung K-1): leer = Wert des Designs (Token custom.header.sticky-*).
			'sticky_logo'       => $enum( __( 'Logo size in the sticky header', 'wir-mittendrin' ), __( 'Height of the logo while the header stays at the top when scrolling. Leave empty to use the size recommended by the design. The logo never becomes larger than at the top of the page.', 'wir-mittendrin' ), array( 'klein', 'mittel', 'gross' ), 'expert', array( 'sticky', 'scroll', 'logo', 'header' ) ),
			'sticky_padding'    => $enum( __( 'Space above and below in the sticky header', 'wir-mittendrin' ), __( 'Leave empty to use the spacing of the design.', 'wir-mittendrin' ), array( 'eng', 'normal', 'weit' ), 'expert', array( 'sticky', 'scroll', 'spacing', 'padding', 'header' ) ),
			'sticky_shadow'     => $enum( __( 'Shadow below the sticky header', 'wir-mittendrin' ), __( 'A very soft shadow separates the header from the content while scrolling. Leave empty to use the design.', 'wir-mittendrin' ), array( 'on', 'off' ), 'expert', array( 'sticky', 'scroll', 'shadow', 'header' ) ),
			'sticky_border'     => $enum( __( 'Line below the sticky header', 'wir-mittendrin' ), __( 'A thin line in the border colour of the design below the header while scrolling. Leave empty to use the design.', 'wir-mittendrin' ), array( 'on', 'off' ), 'expert', array( 'sticky', 'scroll', 'line', 'border', 'header' ) ),
			'footer_order'      => array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Order of the footer columns', 'wir-mittendrin' ),
				'help'     => __( 'Change the order of the columns; on smartphones they appear one below the other in this order.', 'wir-mittendrin' ),
				'mode'     => 'expert',
				'keywords' => array( 'footer', 'order', 'columns' ),
				'schema'   => array( 'pattern' => '^([1-4](,[1-4]){0,3})?$' ),
			),
			'type_scale'        => $enum( __( 'Font size overall', 'wir-mittendrin' ), __( 'Makes all texts a little smaller or larger – helpful for older visitors.', 'wir-mittendrin' ), array( 'kompakt', 'gross', 'sehr-gross' ), 'beginner', array( 'font size', 'text size', 'readability' ) ),
			'heading_weight'    => $enum( __( 'Weight of the headings', 'wir-mittendrin' ), __( 'How bold headings appear. If nothing is chosen, the design decides.', 'wir-mittendrin' ), array( '400', '600', '700', '800' ), 'expert', array( 'font weight', 'bold', 'headings' ) ),
			'line_height'       => $enum( __( 'Line height of texts', 'wir-mittendrin' ), __( 'More space between lines makes long texts easier to read.', 'wir-mittendrin' ), array( 'eng', 'normal', 'weit' ), 'expert', array( 'line height', 'readability' ) ),
			'heading_tracking'  => $enum( __( 'Letter spacing of headings', 'wir-mittendrin' ), __( 'Space between the letters of headings. If nothing is chosen, the design decides.', 'wir-mittendrin' ), array( 'eng', 'normal', 'weit' ), 'expert', array( 'letter spacing', 'tracking' ) ),
			'fluid_type'        => $bool( __( 'Responsive font sizes', 'wir-mittendrin' ), __( 'Headings grow and shrink smoothly with the screen width. Switched off, fixed sizes apply.', 'wir-mittendrin' ), true, 'expert', array( 'responsive', 'fluid', 'font size' ) ),
			'content_width'     => $enum( __( 'Width of text areas', 'wir-mittendrin' ), __( 'Narrow text areas are easier to read; wide ones show more side by side.', 'wir-mittendrin' ), array( 'schmal', 'normal', 'breit' ), 'expert', array( 'content width', 'layout' ) ),
			'max_width'         => $enum( __( 'Maximum page width', 'wir-mittendrin' ), __( 'Width of wide sections such as card grids.', 'wir-mittendrin' ), array( 'normal', 'breit', 'sehr-breit' ), 'expert', array( 'page width', 'wide', 'layout' ) ),
			'section_spacing'   => $enum( __( 'Space between sections', 'wir-mittendrin' ), __( 'Space above and below each section. If nothing is chosen, the design decides.', 'wir-mittendrin' ), array( 'kompakt', 'normal', 'grosszuegig' ), 'expert', array( 'spacing', 'sections', 'padding' ) ),
			'button_style'      => $enum( __( 'Button style', 'wir-mittendrin' ), __( 'Shape of all buttons. If nothing is chosen, the design decides.', 'wir-mittendrin' ), array( 'rund', 'eckig', 'kontur' ), 'expert', array( 'buttons', 'shape' ) ),
			'image_style'       => $enum( __( 'Image style', 'wir-mittendrin' ), __( 'Applies to images in the content; header images and logos stay unchanged.', 'wir-mittendrin' ), array( 'abgerundet', 'eckig', 'schatten' ), 'expert', array( 'images', 'corners', 'shadow' ) ),
			'links_underlined'  => $bool( __( 'Always underline links in texts', 'wir-mittendrin' ), __( 'Recommended: links can then be recognised without colour.', 'wir-mittendrin' ), true, 'beginner', array( 'links', 'accessibility', 'underline' ) ),
		);
		foreach ( $defs as $key => $args ) {
			$registry->register( self::SECTION, $key, $args );
		}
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
			'header_site_title'   => false,
			'header_tagline'      => false,
			'topbar'              => false,
			'topbar_phone'        => true,
			'topbar_email'        => true,
			'topbar_social'       => true,
			'header_search'       => false,
			'breadcrumbs'         => false,
			'sticky_logo'         => '',
			'sticky_padding'      => '',
			'sticky_shadow'       => '',
			'sticky_border'       => '',
			'footer_order'        => '',
			'type_scale'          => '',
			'heading_weight'      => '',
			'line_height'         => '',
			'heading_tracking'    => '',
			'fluid_type'          => true,
			'content_width'       => '',
			'max_width'           => '',
			'section_spacing'     => '',
			'button_style'        => '',
			'image_style'         => '',
			'links_underlined'    => true,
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
		// Kennzeichen des Werts (z. B. zum Ausblenden einzelner Elemente im Fußbereich, A16).
		$attrs['className'] = trim( ( $attrs['className'] ?? '' ) . ' vw-bound-' . sanitize_html_class( $key ) );
		$classes            = array();
		if ( isset( $attrs['fontSize'] ) ) {
			$classes[] = 'has-' . $attrs['fontSize'] . '-font-size';
		}
		$classes[] = $attrs['className'];
		$class     = ' class="' . esc_attr( implode( ' ', $classes ) ) . '"';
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
		if ( is_admin() || ! str_contains( $class, 'vw-site-header' ) ) {
			return $content;
		}
		// Fixierte Variante (auch bei „aus“: misst die Höhe für den Kopf über dem Banner), die
		// Einstellung „Beim Scrollen oben bleiben: an“ oder die Vorschau „Beim Scrollen“ (Änderung
		// K-1). Ob der Kopf beim Scrollen kompakt wird, entscheidet das Skript (nur wenn fixiert).
		if ( str_contains( $class, 'vw-is-sticky' ) || 'on' === (string) self::settings()['header_sticky'] || self::sticky_preview() ) {
			wp_enqueue_script( 'wir-mittendrin-header' );
		}
		return $content;
	}

	/**
	 * Vorschau des Kopfbereichs „beim Scrollen“ (Parameter `vw_sticky_preview`, nur in der
	 * geprüften Vorschau einer angemeldeten Person mit dem Recht „Gestalten“).
	 */
	public static function sticky_preview(): bool {
		return ! empty( $_GET['vw_sticky_preview'] ) && null !== DesignManager::requested_preview(); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce in requested_preview() geprüft.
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
			'logo_size'        => 'vw-logo-',
			'header_sticky'    => 'vw-sticky-',
			'sticky_logo'      => 'vw-sticky-logo-',
			'sticky_padding'   => 'vw-sticky-pad-',
			'sticky_shadow'    => 'vw-sticky-shadow-',
			'sticky_border'    => 'vw-sticky-border-',
			'card_look'        => 'vw-cards-',
			'card_radius'      => 'vw-card-radius-',
			'card_spacing'     => 'vw-card-space-',
			'type_scale'       => 'vw-type-',
			'heading_weight'   => 'vw-heading-weight-',
			'line_height'      => 'vw-leading-',
			'heading_tracking' => 'vw-tracking-',
			'content_width'    => 'vw-content-',
			'max_width'        => 'vw-wide-',
			'section_spacing'  => 'vw-section-space-',
			'button_style'     => 'vw-buttons-',
			'image_style'      => 'vw-images-',
		) as $key => $prefix ) {
			$value = (string) ( $settings[ $key ] ?? '' );
			if ( '' !== $value ) {
				$classes[] = $prefix . sanitize_html_class( $value );
			}
		}
		if ( ! empty( $settings['links_underlined'] ) ) {
			$classes[] = 'vw-links-underlined';
		}
		if ( self::sticky_preview() ) {
			$classes[] = 'vw-sticky-preview';
		}
		return $classes;
	}

	/**
	 * Name und Untertitel neben dem Logo (A15.12/13), Suche neben dem Menü (A15.19).
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function header_extras( string $content, array $block ): string {
		$class   = (string) ( $block['attrs']['className'] ?? '' );
		$brand   = str_contains( $class, 'vw-brand' );
		$actions = str_contains( $class, 'vw-header-actions' ) || str_contains( $class, 'vw-header-end' );
		if ( ! $brand && ! $actions ) {
			return $content;
		}
		$settings = self::settings();
		$extra    = '';
		if ( $brand ) {
			// Steht der Name schon im Kopfbereich (Variante „zentriert“), nicht doppelt zeigen.
			$title   = ! empty( $settings['header_site_title'] ) && ! str_contains( $content, 'wp-block-site-title' );
			$tagline = (string) get_bloginfo( 'description' );
			$tagline = ! empty( $settings['header_tagline'] ) && '' !== $tagline ? $tagline : '';
			if ( $title || '' !== $tagline ) {
				$extra .= '<div class="vw-brand__text">';
				if ( $title ) {
					$extra .= '<p class="vw-brand__title"><a href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . esc_html( get_bloginfo( 'name' ) ) . '</a></p>';
				}
				if ( '' !== $tagline ) {
					$extra .= '<p class="vw-brand__tagline">' . esc_html( $tagline ) . '</p>';
				}
				$extra .= '</div>';
			}
		} elseif ( ! empty( $settings['header_search'] ) ) {
			$extra = self::header_search();
		}
		if ( '' === $extra ) {
			return $content;
		}
		$pos = strrpos( $content, '</div>' );
		return false === $pos ? $content : substr_replace( $content, $extra, $pos, 0 );
	}

	/**
	 * Suchfeld des Kopfbereichs (A15.19).
	 */
	public static function header_search(): string {
		$search = array(
			'label'          => __( 'Search', 'wir-mittendrin' ),
			'showLabel'      => false,
			'buttonText'     => __( 'Search', 'wir-mittendrin' ),
			'buttonUseIcon'  => true,
			'buttonPosition' => 'button-inside',
			'placeholder'    => __( 'Search …', 'wir-mittendrin' ),
			'className'      => 'vw-header-search',
		);
		return do_blocks( '<!-- wp:search ' . wp_json_encode( $search ) . ' /-->' );
	}

	/**
	 * Varianten ohne Bereich für Aktionen (zentriert): Suche direkt nach dem Hauptmenü.
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function header_search_after_menu( string $content, array $block ): string {
		if ( ! str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'vw-main-nav' ) || 'zentriert' !== self::header_variant() ) {
			return $content;
		}
		return empty( self::settings()['header_search'] ) ? $content : $content . self::header_search();
	}

	/**
	 * Infoleiste über dem Kopfbereich (A15.15–18) und Brotkrumen darunter (A15.22).
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function header_bars( string $content, array $block ): string {
		$is_header = 'header' === ( $block['attrs']['slug'] ?? '' ) || 'header' === ( $block['attrs']['tagName'] ?? '' ) || 'header' === ( $block['attrs']['area'] ?? '' );
		if ( ! $is_header ) {
			return $content;
		}
		$settings = self::settings();
		$before   = ! empty( $settings['topbar'] ) ? self::topbar( $settings ) : '';
		$after    = '';
		if ( ! empty( $settings['header_search'] ) ) {
			// Auf kleinen Bildschirmen eine eigene Zeile über die ganze Breite (CSS blendet um).
			$after .= '<div class="vw-mobile-search">' . self::header_search() . '</div>';
		}
		if ( ! empty( $settings['breadcrumbs'] ) && ! is_front_page() ) {
			$after .= '<div class="vw-breadcrumbs">' . do_blocks( '<!-- wp:breadcrumbs {"align":"wide"} /-->' ) . '</div>';
		}
		return $before . $content . $after;
	}

	/**
	 * Inhalt der Infoleiste aus den Vereinsdaten.
	 *
	 * @param array<string,mixed> $settings Einstellungen.
	 */
	private static function topbar( array $settings ): string {
		try {
			$org = (array) Kernel::instance()->store->published( 'organization' );
		} catch ( \LogicException $e ) {
			$org = array();
		}
		$items = array();
		// Die Variante „zweizeilig“ zeigt Telefon und E-Mail schon selbst: nicht doppelt.
		$own   = 'zweizeilig' === self::header_variant();
		$phone = $own ? '' : trim( (string) ( $org['phone'] ?? '' ) );
		if ( ! empty( $settings['topbar_phone'] ) && '' !== $phone ) {
			$items[] = '<a href="tel:' . esc_attr( (string) preg_replace( '/[^0-9+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a>';
		}
		$email = $own ? '' : sanitize_email( (string) ( $org['email'] ?? '' ) );
		if ( ! empty( $settings['topbar_email'] ) && '' !== $email ) {
			$items[] = '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
		}
		$social = array();
		if ( ! empty( $settings['topbar_social'] ) ) {
			foreach ( array(
				'social_facebook'  => 'Facebook',
				'social_instagram' => 'Instagram',
				'social_youtube'   => 'YouTube',
				'social_mastodon'  => 'Mastodon',
			) as $key => $label ) {
				$url = esc_url( (string) ( $org[ $key ] ?? '' ) );
				if ( '' !== $url ) {
					$social[] = '<li><a href="' . $url . '" rel="me noopener">' . esc_html( $label ) . '</a></li>';
				}
			}
		}
		if ( array() === $items && array() === $social ) {
			return '';
		}
		$html  = '<div class="vw-topbar"><div class="vw-topbar__inner">';
		$html .= '<p class="vw-topbar__contact">' . implode( '<span aria-hidden="true"> · </span>', $items ) . '</p>';
		if ( array() !== $social ) {
			$html .= '<ul class="vw-topbar__social" aria-label="' . esc_attr__( 'Social media', 'wir-mittendrin' ) . '">' . implode( '', $social ) . '</ul>';
		}
		return $html . '</div></div>';
	}

	/**
	 * Reihenfolge der Spalten im Fußbereich (A16.23), z. B. „3,1,2“.
	 */
	public static function footer_order_css(): void {
		$order = (string) self::settings()['footer_order'];
		if ( ! preg_match( '/^[1-4](,[1-4]){0,3}$/', $order ) ) {
			return;
		}
		$css = '';
		foreach ( explode( ',', $order ) as $position => $column ) {
			$css .= '.vw-site-footer>.wp-block-columns>.wp-block-column:nth-child(' . (int) $column . '){order:' . ( $position + 1 ) . '}';
		}
		wp_add_inline_style( 'wir-mittendrin-base', $css );
	}

	/**
	 * Feste statt fließender Schriftgrößen (A17.24), wenn so eingestellt.
	 *
	 * @param \WP_Theme_JSON_Data $data Daten.
	 */
	public static function fixed_type_sizes( \WP_Theme_JSON_Data $data ): \WP_Theme_JSON_Data {
		if ( ! empty( self::settings()['fluid_type'] ) ) {
			return $data;
		}
		return $data->update_with(
			array(
				'version'  => 3,
				'settings' => array( 'typography' => array( 'fluid' => false ) ),
			)
		);
	}
}
