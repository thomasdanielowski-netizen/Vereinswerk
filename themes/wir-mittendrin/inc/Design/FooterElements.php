<?php
/**
 * Elemente des Fußbereichs (Phase 5b, A16.09–22): einzeln ein- und ausblendbar.
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Design;

use WirMittendrin\Kernel\V1\Kernel;

defined( 'ABSPATH' ) || exit;

/**
 * Die sieben Fußbereich-Varianten enthalten feste Elemente (Name, Beschreibung, Adresse,
 * Kontakt, Navigation, Bankverbindung, rechtliche Links, Copyright). Diese lassen sich über
 * Klassen am `<body>` ausblenden (Werte aus den Vereinsdaten tragen die Klasse
 * `vw-bound-<schlüssel>`, siehe Layout::bound()). Weitere Elemente – Öffnungszeiten, Social
 * Media, Spendeninformationen mit Schaltfläche, Newsletter-Link, Partnerlogos – erscheinen
 * eingeschaltet als Zeile über der Copyright-Zeile.
 */
final class FooterElements {

	/** Feste Elemente der Varianten (standardmäßig sichtbar). */
	public const FIXED = array( 'description', 'address', 'contact', 'nav', 'bank', 'legal', 'copyright' );

	/** Zusätzliche Elemente (standardmäßig aus). */
	public const EXTRA = array( 'hours', 'social', 'donation', 'newsletter', 'partners' );

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'wir_mittendrin_kernel_loaded', array( self::class, 'register_settings' ), 11 );
		add_filter( 'body_class', array( self::class, 'body_class' ) );
		add_filter( 'render_block_core/template-part', array( self::class, 'render_footer' ), 9, 2 );
	}

	/**
	 * Einstellungen (Bereich `layout`) und das Feld „Öffnungszeiten“ in den Vereinsdaten.
	 *
	 * @param Kernel $kernel Kernel.
	 */
	public static function register_settings( Kernel $kernel ): void {
		$registry = $kernel->registry;
		if ( ! $registry->has_section( Layout::SECTION ) ) {
			return;
		}
		$labels = self::labels();
		foreach ( array_merge( self::FIXED, self::EXTRA ) as $key ) {
			$registry->register(
				Layout::SECTION,
				'footer_show_' . $key,
				array(
					'type'     => 'boolean',
					'default'  => in_array( $key, self::FIXED, true ),
					'label'    => $labels[ $key ][0],
					'help'     => $labels[ $key ][1],
					'mode'     => in_array( $key, array( 'hours', 'social', 'donation' ), true ) ? 'beginner' : 'expert',
					'keywords' => array( 'footer', $key ),
				)
			);
		}
		$registry->register(
			Layout::SECTION,
			'footer_show_logo',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Logo in the footer', 'wir-mittendrin' ),
				'help'     => __( 'The logo for dark backgrounds is used if you have chosen one.', 'wir-mittendrin' ),
				'mode'     => 'expert',
				'keywords' => array( 'footer', 'logo' ),
				'schema'   => array( 'enum' => array( '', 'an', 'aus' ) ),
			)
		);
		$registry->register(
			Layout::SECTION,
			'footer_donation_text',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Donation text in the footer', 'wir-mittendrin' ),
				'help'     => __( 'One or two sentences, for example what donations make possible. The button leads to the target of the header button.', 'wir-mittendrin' ),
				'mode'     => 'beginner',
				'keywords' => array( 'footer', 'donation' ),
				'schema'   => array( 'maxLength' => 400 ),
			)
		);
		$registry->register(
			Layout::SECTION,
			'footer_newsletter_url',
			array(
				'type'     => 'string',
				'default'  => '',
				'label'    => __( 'Address of the newsletter sign-up', 'wir-mittendrin' ),
				'help'     => __( 'For example the sign-up page of your newsletter service or /newsletter/.', 'wir-mittendrin' ),
				'mode'     => 'expert',
				'keywords' => array( 'footer', 'newsletter' ),
				'schema'   => array( 'maxLength' => 300 ),
			)
		);
		$registry->register(
			Layout::SECTION,
			'footer_partner_logos',
			array(
				'type'     => 'array',
				'ref'      => 'attachment',
				'default'  => array(),
				'label'    => __( 'Partner logos', 'wir-mittendrin' ),
				'help'     => __( 'Images from the media library. With the module “Partners” (later) the logos can come from the list of partners.', 'wir-mittendrin' ),
				'mode'     => 'expert',
				'keywords' => array( 'footer', 'partners', 'sponsors', 'logos' ),
				'schema'   => array(
					'items'    => array(
						'type'    => 'integer',
						'minimum' => 1,
					),
					'maxItems' => 12,
				),
			)
		);
		if ( $registry->has_section( 'organization' ) && ! array_key_exists( 'opening_hours', $registry->defaults( 'organization' ) ) ) {
			$registry->register(
				'organization',
				'opening_hours',
				array(
					'type'     => 'string',
					'default'  => '',
					'label'    => __( 'Opening hours', 'wir-mittendrin' ),
					'help'     => __( 'For example “Tue and Thu 3 to 6 pm”. One line per entry.', 'wir-mittendrin' ),
					'keywords' => array( 'opening hours', 'times', 'office hours' ),
					'owner'    => 'theme',
					'schema'   => array( 'maxLength' => 500 ),
				)
			);
		}
	}

	/**
	 * Bezeichnungen und Hilfetexte.
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	public static function labels(): array {
		return array(
			'description' => array( __( 'Short description', 'wir-mittendrin' ), __( 'The description from the organisation details.', 'wir-mittendrin' ) ),
			'address'     => array( __( 'Address', 'wir-mittendrin' ), __( 'The address from the organisation details.', 'wir-mittendrin' ) ),
			'contact'     => array( __( 'Phone and e-mail', 'wir-mittendrin' ), __( 'Phone number and e-mail address from the organisation details.', 'wir-mittendrin' ) ),
			'nav'         => array( __( 'Navigation', 'wir-mittendrin' ), __( 'The menu in the footer.', 'wir-mittendrin' ) ),
			'bank'        => array( __( 'Bank details', 'wir-mittendrin' ), __( 'The bank details from the organisation details.', 'wir-mittendrin' ) ),
			'legal'       => array( __( 'Legal links', 'wir-mittendrin' ), __( 'Links to the legal notice and the privacy policy. Hide them only if both are in the footer menu.', 'wir-mittendrin' ) ),
			'copyright'   => array( __( 'Copyright notice', 'wir-mittendrin' ), __( 'A line with © and the name of your organisation.', 'wir-mittendrin' ) ),
			'hours'       => array( __( 'Opening hours', 'wir-mittendrin' ), __( 'Entered under Manage website › Organisation details.', 'wir-mittendrin' ) ),
			'social'      => array( __( 'Social media links', 'wir-mittendrin' ), __( 'Entered under Manage website › Organisation details.', 'wir-mittendrin' ) ),
			'donation'    => array( __( 'Donation information with button', 'wir-mittendrin' ), __( 'Text and button below; the bank details can be shown as well.', 'wir-mittendrin' ) ),
			'newsletter'  => array( __( 'Newsletter link', 'wir-mittendrin' ), __( 'A link to the sign-up page of your newsletter.', 'wir-mittendrin' ) ),
			'partners'    => array( __( 'Partner logos', 'wir-mittendrin' ), __( 'Logos of the partners you have entered.', 'wir-mittendrin' ) ),
		);
	}

	/**
	 * Klassen am `<body>` für ausgeblendete feste Elemente.
	 *
	 * @param string[] $classes Klassen.
	 * @return string[]
	 */
	public static function body_class( array $classes ): array {
		$settings = Layout::settings();
		foreach ( self::FIXED as $key ) {
			if ( isset( $settings[ 'footer_show_' . $key ] ) && ! $settings[ 'footer_show_' . $key ] ) {
				$classes[] = 'vw-fh-' . $key;
			}
		}
		$logo = (string) ( $settings['footer_show_logo'] ?? '' );
		if ( 'aus' === $logo ) {
			$classes[] = 'vw-fh-logo';
		}
		return $classes;
	}

	/**
	 * Logo und zusätzliche Elemente in den Fußbereich setzen.
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function render_footer( string $content, array $block ): string {
		if ( 'footer' !== ( $block['attrs']['slug'] ?? '' ) && 'footer' !== ( $block['attrs']['area'] ?? '' ) && 'footer' !== ( $block['attrs']['tagName'] ?? '' ) ) {
			return $content;
		}
		if ( ! str_contains( $content, 'vw-site-footer' ) || str_contains( $content, 'vw-footer-extras' ) ) {
			return $content;
		}
		$settings = Layout::settings();
		if ( 'an' === ( $settings['footer_show_logo'] ?? '' ) && ! str_contains( $content, 'wp-block-site-logo' ) ) {
			$logo = do_blocks( '<!-- wp:site-logo {"width":120,"className":"vw-footer-logo"} /-->' );
			$pos  = strpos( $content, 'wp-block-site-title' );
			if ( false !== $pos && '' !== $logo ) {
				$start   = (int) strrpos( substr( $content, 0, $pos ), '<' );
				$content = substr_replace( $content, $logo, $start, 0 );
			}
		}
		$extras = self::extras( $settings );
		if ( '' === $extras ) {
			return $content;
		}
		// Vor dem Trenner bzw. der Rechtszeile einfügen (nicht vor der inneren Gruppe der Links).
		foreach ( array( '/<hr class="wp-block-separator/', '/<div class="wp-block-group(?: alignwide)? vw-footer-legal[ "]/' ) as $marker ) {
			if ( preg_match( $marker, $content, $match, PREG_OFFSET_CAPTURE ) ) {
				return substr_replace( $content, $extras, (int) $match[0][1], 0 );
			}
		}
		$end = strrpos( $content, '</footer>' );
		$pos = false === $end ? strrpos( $content, '</div>' ) : strrpos( substr( $content, 0, $end ), '</div>' );
		return false === $pos ? $content . $extras : substr_replace( $content, $extras, $pos, 0 );
	}

	/**
	 * Zeile mit den zusätzlichen Elementen.
	 *
	 * @param array<string,mixed> $settings Werte des Bereichs `layout`.
	 */
	public static function extras( array $settings ): string {
		try {
			$org = Kernel::instance()->store->published( 'organization' );
		} catch ( \Throwable $e ) {
			$org = array();
		}
		$items = array();
		$head  = static fn( string $text ): string => '<h2 class="wp-block-heading vw-footer-heading has-medium-font-size">' . esc_html( $text ) . '</h2>';

		$hours = trim( (string) ( $org['opening_hours'] ?? '' ) );
		if ( ! empty( $settings['footer_show_hours'] ) && '' !== $hours ) {
			$items[] = '<div class="vw-footer-extra vw-footer-hours">' . $head( __( 'Opening hours', 'wir-mittendrin' ) ) . '<p>' . nl2br( esc_html( $hours ) ) . '</p></div>';
		}
		if ( ! empty( $settings['footer_show_social'] ) ) {
			$links = array();
			foreach ( array(
				'social_facebook'  => 'Facebook',
				'social_instagram' => 'Instagram',
				'social_youtube'   => 'YouTube',
				'social_mastodon'  => 'Mastodon',
			) as $key => $label ) {
				$url = esc_url( (string) ( $org[ $key ] ?? '' ) );
				if ( '' !== $url ) {
					$links[] = '<li><a href="' . $url . '" rel="me noopener">' . esc_html( $label ) . '</a></li>';
				}
			}
			if ( array() !== $links ) {
				$items[] = '<div class="vw-footer-extra vw-footer-social">' . $head( __( 'Social media', 'wir-mittendrin' ) ) . '<ul>' . implode( '', $links ) . '</ul></div>';
			}
		}
		if ( ! empty( $settings['footer_show_donation'] ) ) {
			$text   = trim( (string) ( $settings['footer_donation_text'] ?? '' ) );
			$url    = trim( (string) ( $settings['header_button_url'] ?? '' ) );
			$label  = trim( (string) ( $settings['header_button_label'] ?? '' ) );
			$label  = '' !== $label ? $label : __( 'Donate now', 'wir-mittendrin' );
			$inner  = $head( __( 'Donate', 'wir-mittendrin' ) );
			$inner .= '' !== $text ? '<p>' . esc_html( $text ) . '</p>' : '';
			if ( '' !== $url ) {
				$inner .= '<div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></div></div>';
			}
			if ( '' !== $text || '' !== $url ) {
				$items[] = '<div class="vw-footer-extra vw-footer-donation">' . $inner . '</div>';
			}
		}
		$newsletter = trim( (string) ( $settings['footer_newsletter_url'] ?? '' ) );
		if ( ! empty( $settings['footer_show_newsletter'] ) && '' !== $newsletter ) {
			$items[] = '<div class="vw-footer-extra vw-footer-newsletter">' . $head( __( 'Newsletter', 'wir-mittendrin' ) ) . '<p><a href="' . esc_url( $newsletter ) . '">' . esc_html__( 'Subscribe to the newsletter', 'wir-mittendrin' ) . '</a></p></div>';
		}
		$row = array() === $items ? '' : '<div class="wp-block-group alignwide vw-footer-extras">' . implode( '', $items ) . '</div>';

		$logos = array_filter( array_map( 'intval', (array) ( $settings['footer_partner_logos'] ?? array() ) ) );
		if ( ! empty( $settings['footer_show_partners'] ) && array() !== $logos ) {
			$images = '';
			foreach ( $logos as $id ) {
				$images .= wp_get_attachment_image( $id, 'medium', false, array( 'class' => 'vw-footer-partner' ) );
			}
			if ( '' !== $images ) {
				$row .= '<div class="wp-block-group alignwide vw-footer-extras vw-footer-partners" role="group" aria-label="' . esc_attr__( 'Our partners', 'wir-mittendrin' ) . '">' . $images . '</div>';
			}
		}
		return $row;
	}
}
