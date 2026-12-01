<?php
/**
 * Barrierefreiheits-Werkzeugleiste für Besucher (Ergänzung W, ADR-035, Konzept
 * docs/konzepte/werkzeugleiste.md).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Accessibility;

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Design\DesignManager;
use WirMittendrin\Theme\Design\Layout;
use WirMittendrin\Theme\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Die Leiste ändert nur die Darstellung, und nur auf Wunsch des Besuchers. Sie ist kein
 * Overlay (A29.29): Die Webseite bleibt ohne sie barrierefrei.
 *
 * - Einstellungen: Abschnitt `toolbar` der Kernel-Registry (Konzept §3).
 * - Zustand des Besuchers: nur im Browser (Attribute an `<html>`, Sitzungs- bzw. lokaler
 *   Speicher nach eigener Wahl; Konzept §4/§5). Der Server erfährt nichts davon.
 * - Ausgabe: Markup mit `hidden`, erst das Skript zeigt es (ohne JavaScript keine Schaltfläche,
 *   die nichts tut; §5a). Ist die Leiste aus, wird nichts ausgegeben und nichts geladen (§14).
 */
final class Toolbar {

	public const SECTION = 'toolbar';

	/** Schlüssel im Browser des Besuchers (Konzept §5). */
	public const STORAGE_KEY = 'wir-mittendrin-bedienungshilfen';

	public const VARIANTS        = array( 'leiste', 'navigation', 'seitlich', 'symbol' );
	public const MOBILE_VARIANTS = array( 'menue', 'symbol' );
	public const FEATURES        = array( 'text', 'contrast', 'spacing', 'links', 'motion', 'guide', 'speech', 'language' );

	/** Farbwert: Slug der Palette oder Hex-Wert (leer = Farbe des Designs). */
	public const COLOR_PATTERN = '^(#[0-9a-fA-F]{6}|[a-z0-9-]{1,40})?$';

	/**
	 * Wurde die Leiste in dieser Anfrage schon ausgegeben?
	 *
	 * @var bool
	 */
	private static bool $printed = false;

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'wir_mittendrin_kernel_loaded', array( self::class, 'register_settings' ) );
		add_action( 'init', array( self::class, 'register_assets' ) );
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue' ) );
		add_action( 'wp_head', array( self::class, 'head_script' ), 2 );
		add_filter( 'render_block_core/template-part', array( self::class, 'header_markup' ), 30, 2 );
		add_action( 'wp_footer', array( self::class, 'footer_markup' ), 5 );
		add_filter( 'script_module_data_wir-mittendrin/toolbar', array( self::class, 'module_data' ) );
		add_action( 'admin_init', array( self::class, 'privacy_policy' ) );
	}

	/**
	 * Abschnitt „Barrierefreiheits-Werkzeugleiste“ (W09, W11.04). Standard: aus
	 * (Teil-Freigabe 15); Smartphone-Standard: Eintrag im Menü (Freigabe 16).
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
				'label'       => __( 'Accessibility toolbar', 'wir-mittendrin' ),
				'description' => __( 'Helps visitors adapt the website to their needs: larger text, more contrast, more spacing, reading aloud and versions in plain or easy-to-read language. The aids do not replace accessible design and are no proof of WCAG conformance.', 'wir-mittendrin' ),
				'capability'  => 'edit_theme_options',
				'owner'       => 'theme',
				'area'        => 'design',
			)
		);
		$bool   = static fn( string $label, string $help, bool $initial, string $mode, array $keywords ): array => array(
			'type'     => 'boolean',
			'default'  => $initial,
			'label'    => $label,
			'help'     => $help,
			'mode'     => $mode,
			'keywords' => $keywords,
		);
		$enum   = static fn( string $label, string $help, array $values, string $initial, string $mode, array $keywords ): array => array(
			'type'     => 'string',
			'default'  => $initial,
			'label'    => $label,
			'help'     => $help,
			'mode'     => $mode,
			'keywords' => $keywords,
			'schema'   => array( 'enum' => $values ),
		);
		$color  = static fn( string $label, string $help ): array => array(
			'type'     => 'string',
			'default'  => '',
			'label'    => $label,
			'help'     => $help,
			'mode'     => 'expert',
			'keywords' => array( 'colour', 'color', 'contrast', 'toolbar' ),
			'schema'   => array( 'pattern' => self::COLOR_PATTERN ),
		);
		$page   = static fn( string $label, string $help, array $keywords ): array => array(
			'type'     => 'integer',
			'default'  => 0,
			'ref'      => 'page',
			'label'    => $label,
			'help'     => $help,
			'keywords' => $keywords,
			'schema'   => array( 'minimum' => 0 ),
		);
		$fields = array(
			'enabled'         => $bool( __( 'Show the toolbar on the website', 'wir-mittendrin' ), __( 'Visitors can then change text size, contrast and spacing, have the page read aloud and find versions in plain or easy-to-read language. Off by default.', 'wir-mittendrin' ), false, 'beginner', array( 'accessibility', 'toolbar', 'aids', 'visitors' ) ),
			'variant'         => $enum( __( 'Display on computers and tablets', 'wir-mittendrin' ), __( 'Recommended: a slim bar above the navigation. Alternatively an entry in the navigation, a tab at the side or a round button.', 'wir-mittendrin' ), self::VARIANTS, 'leiste', 'beginner', array( 'toolbar', 'position', 'display' ) ),
			'mobile_variant'  => $enum( __( 'Display on smartphones', 'wir-mittendrin' ), __( 'Recommended: an entry in the mobile menu – it never covers content. Alternatively a button at the edge of the screen.', 'wir-mittendrin' ), self::MOBILE_VARIANTS, 'menue', 'beginner', array( 'smartphone', 'mobile', 'toolbar' ) ),
			'position'        => $enum( __( 'Side for tab and button', 'wir-mittendrin' ), __( 'Applies to the tab at the side and the round button on computers.', 'wir-mittendrin' ), array( 'rechts', 'links' ), 'rechts', 'expert', array( 'position', 'left', 'right' ) ),
			'mobile_position' => $enum( __( 'Position of the button on smartphones', 'wir-mittendrin' ), __( 'Only when the button at the edge is chosen for smartphones.', 'wir-mittendrin' ), array( 'unten-rechts', 'unten-links' ), 'unten-rechts', 'expert', array( 'position', 'smartphone' ) ),
			'f_text'          => $bool( __( 'Text size', 'wir-mittendrin' ), __( 'Visitors can enlarge all text in steps up to 200 %.', 'wir-mittendrin' ), true, 'beginner', array( 'text size', 'font size', 'zoom' ) ),
			'f_contrast'      => $bool( _x( 'High contrast', 'accessibility toolbar', 'wir-mittendrin' ), __( 'Light, dark and yellow-on-black modes with tested contrast. Photos and logos stay unchanged.', 'wir-mittendrin' ), true, 'beginner', array( 'contrast', 'dark mode', 'colours' ) ),
			'f_spacing'       => $bool( __( 'More spacing', 'wir-mittendrin' ), __( 'More space between lines, letters and words – helps with dyslexia and low vision.', 'wir-mittendrin' ), true, 'beginner', array( 'spacing', 'line height', 'dyslexia' ) ),
			'f_links'         => $bool( __( 'Highlight links', 'wir-mittendrin' ), __( 'Links can be highlighted or underlined.', 'wir-mittendrin' ), true, 'beginner', array( 'links', 'underline' ) ),
			'f_motion'        => $bool( __( 'Stop motion', 'wir-mittendrin' ), __( 'Turns off animations and automatic slideshows.', 'wir-mittendrin' ), true, 'beginner', array( 'animation', 'motion', 'slideshow' ) ),
			'f_guide'         => $bool( __( 'Reading guide', 'wir-mittendrin' ), __( 'A horizontal band follows the mouse and the keyboard focus and makes it easier to keep the line.', 'wir-mittendrin' ), true, 'beginner', array( 'reading guide', 'reading ruler' ) ),
			'f_speech'        => $bool( __( 'Read aloud', 'wir-mittendrin' ), __( 'Reads the main content with the voices of the visitor’s browser. Only voices that work on the device are used.', 'wir-mittendrin' ), true, 'beginner', array( 'read aloud', 'speech', 'text to speech', 'voice' ) ),
			'f_language'      => $bool( __( 'Plain and easy-to-read language', 'wir-mittendrin' ), __( 'Shows links to versions of a page in plain or easy-to-read language, if there are any.', 'wir-mittendrin' ), true, 'beginner', array( 'easy-to-read', 'plain language', 'Leichte Sprache', 'Einfache Sprache' ) ),
			'contrast_yellow' => $bool( __( 'Offer “yellow on black”', 'wir-mittendrin' ), __( 'An additional contrast mode many people with low vision prefer.', 'wir-mittendrin' ), true, 'expert', array( 'contrast', 'yellow' ) ),
			'labels'          => $enum( __( 'Labels', 'wir-mittendrin' ), __( 'Symbol with text, or text only. Symbols are never shown without text.', 'wir-mittendrin' ), array( 'symbol-text', 'text' ), 'symbol-text', 'expert', array( 'labels', 'icons' ) ),
			'color_bg'        => $color( __( 'Background colour of the bar', 'wir-mittendrin' ), __( 'Empty: colour of the design.', 'wir-mittendrin' ) ),
			'color_text'      => $color( __( 'Text colour of the bar', 'wir-mittendrin' ), __( 'Needs a contrast of at least 4.5 : 1 to the background.', 'wir-mittendrin' ) ),
			'color_icon'      => $color( __( 'Symbol colour', 'wir-mittendrin' ), __( 'Needs a contrast of at least 3 : 1 to the background.', 'wir-mittendrin' ) ),
			'size'            => $enum( __( 'Size of the controls', 'wir-mittendrin' ), __( 'Controls never get smaller than 24 × 24 pixels.', 'wir-mittendrin' ), array( 'klein', 'mittel', 'gross' ), 'mittel', 'expert', array( 'size', 'target size' ) ),
			'spacing'         => $enum( __( 'Spacing in the bar', 'wir-mittendrin' ), __( 'Space between the buttons in the bar.', 'wir-mittendrin' ), array( 'kompakt', 'normal', 'weit' ), 'normal', 'expert', array( 'spacing' ) ),
			'scroll'          => $enum( __( 'When scrolling', 'wir-mittendrin' ), __( 'Only for the bar above the navigation: scrolls away with the page or stays at the top.', 'wir-mittendrin' ), array( 'mit-seite', 'mitlaufend' ), 'mit-seite', 'expert', array( 'sticky', 'scroll' ) ),
			'remember'        => $bool( __( 'Let visitors remember their choice', 'wir-mittendrin' ), __( 'Visitors can tick “Remember settings on this device”. The choice is then stored in their browser only – never on the server, without cookies.', 'wir-mittendrin' ), true, 'beginner', array( 'remember', 'storage', 'privacy' ) ),
			'speech_online'   => $bool( __( 'Allow online voices after asking', 'wir-mittendrin' ), __( 'Some browsers only offer voices that send the text to a provider. If you allow this, visitors are asked explicitly first. Off by default; the privacy checklist then lists it.', 'wir-mittendrin' ), false, 'expert', array( 'online voices', 'privacy', 'read aloud' ) ),
			'simple_page'     => $page( __( 'General information in plain language', 'wir-mittendrin' ), __( 'Shown as “Information in plain language” on pages without their own version.', 'wir-mittendrin' ), array( 'plain language', 'Einfache Sprache' ) ),
			'easy_page'       => $page( __( 'General information in easy-to-read language', 'wir-mittendrin' ), __( 'Shown as “Information in easy-to-read language” on pages without their own version.', 'wir-mittendrin' ), array( 'easy-to-read', 'Leichte Sprache' ) ),
		);
		foreach ( $fields as $key => $args ) {
			$registry->register( self::SECTION, $key, $args );
		}
	}

	/**
	 * Standardwerte (gleich den Registry-Standards; für den Fall ohne Kern).
	 *
	 * @return array<string,mixed>
	 */
	public static function defaults(): array {
		$defaults = array(
			'enabled'         => false,
			'variant'         => 'leiste',
			'mobile_variant'  => 'menue',
			'position'        => 'rechts',
			'mobile_position' => 'unten-rechts',
			'contrast_yellow' => true,
			'labels'          => 'symbol-text',
			'color_bg'        => '',
			'color_text'      => '',
			'color_icon'      => '',
			'size'            => 'mittel',
			'spacing'         => 'normal',
			'scroll'          => 'mit-seite',
			'remember'        => true,
			'speech_online'   => false,
			'simple_page'     => 0,
			'easy_page'       => 0,
		);
		foreach ( self::FEATURES as $feature ) {
			$defaults[ 'f_' . $feature ] = true;
		}
		return $defaults;
	}

	/**
	 * Wirksame Werte (veröffentlicht; in der geprüften Vorschau auch der Entwurf).
	 *
	 * @return array<string,mixed>
	 */
	public static function settings(): array {
		$defaults = self::defaults();
		$preview  = DesignManager::requested_preview();
		$draft    = null !== $preview && ! empty( $_GET[ DesignManager::PREVIEW_DRAFT ] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce in requested_preview() geprüft.
		try {
			$values = $draft
				? Kernel::instance()->store->effective( self::SECTION, true )
				: Kernel::instance()->store->published( self::SECTION );
		} catch ( \Throwable $e ) {
			$values = array();
		}
		$values = array_merge( $defaults, array_intersect_key( (array) $values, $defaults ) );
		// Vorschau im Einstellungsbereich: Leiste zeigen, auch solange sie noch aus ist (W09.19).
		if ( $draft && ! empty( $_GET['vwt_preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce in requested_preview() geprüft.
			$values['enabled'] = true;
		}
		if ( ! in_array( $values['variant'], self::VARIANTS, true ) ) {
			$values['variant'] = 'leiste';
		}
		if ( ! in_array( $values['mobile_variant'], self::MOBILE_VARIANTS, true ) ) {
			$values['mobile_variant'] = 'menue';
		}
		return $values;
	}

	/**
	 * Ist die Leiste eingeschaltet?
	 */
	public static function enabled(): bool {
		return ! empty( self::settings()['enabled'] );
	}

	/**
	 * Aktive Funktionen.
	 *
	 * @param array<string,mixed>|null $settings Einstellungen.
	 * @return string[]
	 */
	public static function features( ?array $settings = null ): array {
		$settings = $settings ?? self::settings();
		return array_values( array_filter( self::FEATURES, static fn( string $f ): bool => ! empty( $settings[ 'f_' . $f ] ) ) );
	}

	/**
	 * Nur im Frontend (keine Editor-Vorschau, keine REST-Ausgabe, kein Feed).
	 */
	private static function frontend(): bool {
		if ( is_admin() || is_feed() || is_embed() || ( function_exists( 'wp_is_serving_rest_request' ) && wp_is_serving_rest_request() ) ) {
			return false;
		}
		return ! ( defined( 'REST_REQUEST' ) && REST_REQUEST );
	}

	/**
	 * Skriptmodule und Stylesheets registrieren (geladen wird erst in `enqueue`).
	 */
	public static function register_assets(): void {
		wp_register_script_module( 'wir-mittendrin/toolbar', Theme::url( 'assets/js/toolbar/toolbar.js' ), array(), WIR_MITTENDRIN_THEME_VERSION );
	}

	/**
	 * Grund-CSS und Skript, nur wenn die Leiste an ist (W01.15, §14).
	 */
	public static function enqueue(): void {
		if ( ! self::frontend() || ! self::enabled() ) {
			return;
		}
		wp_enqueue_style( 'wir-mittendrin-toolbar', Theme::url( 'assets/css/toolbar.css' ), array( 'wir-mittendrin-base' ), WIR_MITTENDRIN_THEME_VERSION );
		$css = self::color_css( self::settings() );
		if ( '' !== $css ) {
			wp_add_inline_style( 'wir-mittendrin-toolbar', $css );
		}
		wp_enqueue_script_module( 'wir-mittendrin/toolbar' );
	}

	/**
	 * CSS-Wert einer Farbe aus den Einstellungen (Slug oder Hex), sonst leer.
	 *
	 * @param string $value Wert.
	 */
	public static function color_value( string $value ): string {
		if ( preg_match( '/^#[0-9a-fA-F]{6}$/', $value ) ) {
			return strtolower( $value );
		}
		if ( preg_match( '/^[a-z0-9-]{1,40}$/', $value ) ) {
			return 'var(--wp--preset--color--' . $value . ')';
		}
		return '';
	}

	/**
	 * Eigene Farben des Administrators als Tokens der Leiste (W02.07).
	 *
	 * @param array<string,mixed> $settings Einstellungen.
	 */
	public static function color_css( array $settings ): string {
		$map  = array(
			'color_bg'   => '--vwt-bg',
			'color_text' => '--vwt-text',
			'color_icon' => '--vwt-icon',
		);
		$vars = '';
		foreach ( $map as $key => $var ) {
			$value = self::color_value( (string) ( $settings[ $key ] ?? '' ) );
			if ( '' !== $value ) {
				$vars .= $var . ':' . $value . ';';
			}
		}
		return '' === $vars ? '' : 'html:not([data-vw-contrast]) .vwt{' . $vars . '}';
	}

	/**
	 * Inline-Skript im `<head>`: stellt die Wahl des Besuchers vor dem ersten Zeichnen her
	 * (kein Aufblitzen, W08.03). Nur Attribute; ohne Speicher passiert nichts.
	 */
	public static function head_script(): void {
		if ( ! self::frontend() || ! self::enabled() ) {
			return;
		}
		$config = array(
			'k' => self::STORAGE_KEY,
			'c' => Theme::url( 'assets/css/toolbar-contrast.css' ) . '?ver=' . WIR_MITTENDRIN_THEME_VERSION,
		);
		wp_print_inline_script_tag( 'var vwtHead=' . wp_json_encode( $config ) . ';' . self::head_js() );
	}

	/**
	 * Quelltext des Kopf-Skripts (Datei `assets/js/toolbar/head.js`, ohne Kommentare).
	 */
	public static function head_js(): string {
		$file = Theme::path( 'assets/js/toolbar/head.js' );
		$code = is_readable( $file ) ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei des Themes.
		$code = (string) preg_replace( '#/\*.*?\*/#s', '', $code );
		return trim( (string) preg_replace( '/\s*\n\s*/', '', $code ) );
	}

	/**
	 * Daten für das Skriptmodul: Funktionen, Texte für Ansagen und Vorlesen, Adressen der
	 * nachgeladenen Teile.
	 *
	 * @param array<string,mixed> $data Bisherige Daten.
	 * @return array<string,mixed>
	 */
	public static function module_data( array $data ): array {
		if ( ! self::frontend() || ! self::enabled() ) {
			return $data;
		}
		$settings = self::settings();
		$version  = '?ver=' . WIR_MITTENDRIN_THEME_VERSION;
		return array_merge(
			$data,
			array(
				'key'          => self::STORAGE_KEY,
				'features'     => self::features( $settings ),
				'variant'      => $settings['variant'],
				'mobile'       => $settings['mobile_variant'],
				'remember'     => ! empty( $settings['remember'] ),
				'speechOnline' => ! empty( $settings['speech_online'] ),
				'urls'         => array(
					'contrast' => Theme::url( 'assets/css/toolbar-contrast.css' ) . $version,
					'speech'   => Theme::url( 'assets/js/toolbar/speech.js' ) . $version,
					'guide'    => Theme::url( 'assets/js/toolbar/guide.js' ) . $version,
				),
				't'            => self::strings(),
			)
		);
	}

	/**
	 * Texte für das Skript (Ansagen, Vorlesen). `%s` wird ersetzt.
	 *
	 * @return array<string,string>
	 */
	public static function strings(): array {
		return array(
			'on'           => __( 'on', 'wir-mittendrin' ),
			'off'          => __( 'off', 'wir-mittendrin' ),
			/* translators: 1: Name der Hilfe, 2: Zustand „an“ oder „aus“. */
			'toggled'      => __( '%1$s: %2$s', 'wir-mittendrin' ),
			/* translators: %s: Schriftgröße in Prozent. */
			'textNow'      => __( 'Text %s %%', 'wir-mittendrin' ),
			'textMax'      => __( 'The text is already at its largest.', 'wir-mittendrin' ),
			'textMin'      => __( 'The text is already at normal size.', 'wir-mittendrin' ),
			/* translators: %s: Name des Kontrastmodus. */
			'contrastNow'  => __( 'Contrast: %s', 'wir-mittendrin' ),
			'remembered'   => __( 'Your settings are remembered on this device.', 'wir-mittendrin' ),
			'session'      => __( 'Your settings apply until you close the window.', 'wir-mittendrin' ),
			'reset'        => __( 'All settings reset.', 'wir-mittendrin' ),
			'start'        => _x( 'Start', 'read aloud', 'wir-mittendrin' ),
			'pause'        => __( 'Pause', 'wir-mittendrin' ),
			'resume'       => __( 'Resume', 'wir-mittendrin' ),
			'stop'         => __( 'Stop', 'wir-mittendrin' ),
			'prev'         => __( 'Previous paragraph', 'wir-mittendrin' ),
			'next'         => __( 'Next paragraph', 'wir-mittendrin' ),
			'rate'         => __( 'Speed', 'wir-mittendrin' ),
			/* translators: %s: Faktor, z. B. „1,25“. */
			'rateValue'    => __( '%s×', 'wir-mittendrin' ),
			'voice'        => __( 'Voice', 'wir-mittendrin' ),
			/* translators: %s: Name der Stimme. */
			'voiceOnline'  => __( '%s (online)', 'wir-mittendrin' ),
			/* translators: %s: Alternativtext eines Bildes. */
			'image'        => __( 'Image: %s', 'wir-mittendrin' ),
			'reading'      => __( 'Reading aloud …', 'wir-mittendrin' ),
			'paused'       => __( 'Paused.', 'wir-mittendrin' ),
			'ended'        => __( 'Reading aloud stopped.', 'wir-mittendrin' ),
			'done'         => __( 'Finished reading aloud.', 'wir-mittendrin' ),
			'askHint'      => __( 'There is no voice on this device. Under “All aids” you can allow an online voice.', 'wir-mittendrin' ),
			'aborted'      => __( 'The browser stopped reading aloud.', 'wir-mittendrin' ),
			'nothing'      => __( 'There is nothing to read aloud on this page.', 'wir-mittendrin' ),
			'searching'    => __( 'Looking for voices …', 'wir-mittendrin' ),
			'noApi'        => __( 'Your browser cannot read texts aloud.', 'wir-mittendrin' ),
			'noVoice'      => __( 'Your browser offers no voice that reads on your device. That is why this page cannot be read aloud here. Tip: many devices have a built-in read-aloud function in their accessibility settings.', 'wir-mittendrin' ),
			/* translators: %s: Name der Online-Stimme. */
			'askOnline'    => __( 'There is no voice for this language on your device. Your browser offers an online voice (“%s”). Your browser then sends the text of the page to the provider of this voice. Do you want that?', 'wir-mittendrin' ),
			'askYes'       => __( 'Yes, use the online voice', 'wir-mittendrin' ),
			'askNo'        => __( 'No', 'wir-mittendrin' ),
			'declined'     => __( 'Without an online voice this page cannot be read aloud. Tip: many devices have a built-in read-aloud function in their accessibility settings.', 'wir-mittendrin' ),
			'systemMotion' => __( 'On – this is how your device is set up.', 'wir-mittendrin' ),
		);
	}

	/**
	 * Leiste über bzw. unter dem Kopfbereich (Varianten „leiste“ und „navigation“).
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function header_markup( string $content, array $block ): string {
		$is_header = 'header' === ( $block['attrs']['slug'] ?? '' ) || 'header' === ( $block['attrs']['tagName'] ?? '' ) || 'header' === ( $block['attrs']['area'] ?? '' );
		if ( ! $is_header || self::$printed || ! self::frontend() || ! self::enabled() ) {
			return $content;
		}
		$settings = self::settings();
		$variant  = (string) $settings['variant'];
		if ( 'leiste' === $variant ) {
			self::$printed = true;
			return self::markup( $settings, 'leiste' ) . $content;
		}
		if ( 'navigation' === $variant ) {
			$with_button = self::insert_nav_opener( $content, $settings );
			if ( null !== $with_button ) {
				self::$printed = true;
				return $with_button . self::markup( $settings, 'navigation' );
			}
		}
		return $content;
	}

	/**
	 * Varianten „seitlich“ und „symbol“, sonst Ersatz, wenn kein Kopfbereich ausgegeben wurde.
	 */
	public static function footer_markup(): void {
		if ( self::$printed || ! self::frontend() || ! self::enabled() ) {
			return;
		}
		self::$printed = true;
		$settings      = self::settings();
		$variant       = in_array( $settings['variant'], array( 'seitlich', 'symbol' ), true ) ? (string) $settings['variant'] : 'symbol';
		echo self::markup( $settings, $variant ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- in markup() maskiert.
	}

	/**
	 * Schaltfläche „Bedienungshilfen“ in den Kopfbereich setzen: vor den Kopf-Button bzw. nach
	 * dem Hauptmenü. Ohne passende Stelle: null.
	 *
	 * @param string              $content  HTML des Kopfbereichs.
	 * @param array<string,mixed> $settings Einstellungen.
	 */
	public static function insert_nav_opener( string $content, array $settings ): ?string {
		$button = '<div class="vwt-nav-item">' . self::opener( $settings, __( 'Accessibility aids', 'wir-mittendrin' ), 'vwt-opener--nav', true ) . '</div>';
		$pos    = strpos( $content, 'wp-block-buttons vw-header-button' );
		if ( false !== $pos ) {
			$start = strrpos( substr( $content, 0, $pos ), '<' );
			if ( false !== $start ) {
				return substr_replace( $content, $button, $start, 0 );
			}
		}
		$nav = strpos( $content, 'vw-main-nav' );
		if ( false !== $nav ) {
			$end = strpos( $content, '</nav>', $nav );
			if ( false !== $end ) {
				return substr_replace( $content, $button, $end + 6, 0 );
			}
		}
		return null;
	}

	/**
	 * SVG-Symbol (dekorativ).
	 *
	 * @param string $name Name.
	 */
	public static function icon( string $name ): string {
		$paths = array(
			'person'   => '<circle cx="12" cy="4" r="2"/><path d="M4 8h16M12 8v6m0 0-3 7m3-7 3 7"/>',
			'plus'     => '<path d="M12 5v14M5 12h14"/>',
			'minus'    => '<path d="M5 12h14"/>',
			'contrast' => '<circle cx="12" cy="12" r="8"/><path d="M12 4a8 8 0 0 1 0 16z" fill="currentColor"/>',
			'speak'    => '<path d="M4 9v6h4l5 4V5L8 9z"/><path d="M16 9a4 4 0 0 1 0 6M18.5 6.5a8 8 0 0 1 0 11"/>',
			'pause'    => '<path d="M8 5v14M16 5v14"/>',
			'play'     => '<path d="M7 5v14l12-7z"/>',
			'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
			'reset'    => '<path d="M4 12a8 8 0 1 0 2.3-5.6M4 4v4h4"/>',
		);
		return '<span class="vwt-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="24" height="24" focusable="false">' . ( $paths[ $name ] ?? '' ) . '</svg></span>';
	}

	/**
	 * Schnellschaltfläche „Vorlesen“ der Leiste (Änderung W-1): ein Klick startet, hält an oder
	 * setzt fort, ohne das Bedienfeld zu öffnen. Alle drei Beschriftungen liegen übereinander im
	 * selben Rasterfeld; sichtbar ist nur die zum Zustand (`data-state`). So bleibt die Breite
	 * konstant, und der zugängliche Name ist immer nur der sichtbare Text (die anderen sind per
	 * `visibility: hidden` aus dem Namen ausgenommen).
	 */
	private static function speech_quick(): string {
		$states = array(
			'idle'    => array( 'speak', __( 'Read aloud', 'wir-mittendrin' ) ),
			'playing' => array( 'pause', __( 'Pause', 'wir-mittendrin' ) ),
			'paused'  => array( 'play', __( 'Resume', 'wir-mittendrin' ) ),
		);
		$inner  = '';
		foreach ( $states as $state => $item ) {
			$inner .= '<span data-for="' . esc_attr( $state ) . '"' . ( 'idle' === $state ? ' data-on' : '' ) . '>' . self::icon( $item[0] ) . '<span>' . esc_html( $item[1] ) . '</span></span>';
		}
		return '<button type="button" class="vwt-button vwt-quick" data-vwt-speech-quick data-state="idle">' . $inner . '</button>';
	}

	/**
	 * Schaltfläche, die das Bedienfeld öffnet.
	 *
	 * @param array<string,mixed> $settings Einstellungen.
	 * @param string              $label    Text.
	 * @param string              $css_class Zusätzliche Klasse.
	 * @param bool                $hidden    Bis zum Skript verborgen (außerhalb des Wurzelelements).
	 */
	private static function opener( array $settings, string $label, string $css_class, bool $hidden = false ): string {
		$icon = 'text' === ( $settings['labels'] ?? '' ) ? '' : self::icon( 'person' );
		return sprintf(
			'<button type="button" class="vwt-opener %1$s" aria-expanded="false" aria-controls="vwt-panel" data-vwt-open%2$s>%3$s<span class="vwt-opener__label">%4$s</span></button>',
			esc_attr( $css_class ),
			$hidden ? ' hidden' : '',
			$icon,
			esc_html( $label )
		);
	}

	/**
	 * Schalter (Text sichtbar, Zustand zusätzlich als Form).
	 *
	 * @param string $label   Text.
	 * @param string $data    Wert für `data-vwt-toggle`.
	 * @param string $extra   Weitere Attribute (schon maskiert).
	 */
	private static function switch_button( string $label, string $data, string $extra = '' ): string {
		return sprintf(
			'<button type="button" class="vwt-switch" aria-pressed="false" data-vwt-toggle="%1$s"%2$s><span class="vwt-switch__track" aria-hidden="true"></span><span class="vwt-switch__label">%3$s</span></button>',
			esc_attr( $data ),
			$extra,
			esc_html( $label )
		);
	}

	/**
	 * Schriftgröße: kleiner, Anzeige, größer.
	 *
	 * @param bool $compact Nur Symbole sichtbar (schmale Leiste).
	 */
	private static function font_controls( bool $compact ): string {
		$sr = $compact ? ' class="vwt-sr"' : '';
		return '<div class="vwt-font" role="group" aria-label="' . esc_attr__( 'Text size', 'wir-mittendrin' ) . '">'
			. '<button type="button" class="vwt-button" data-vwt-text="-1">' . self::icon( 'minus' ) . '<span' . $sr . '>' . esc_html__( 'Smaller text', 'wir-mittendrin' ) . '</span></button>'
			. '<output class="vwt-font__value" data-vwt-text-value>100 %</output>'
			. '<button type="button" class="vwt-button" data-vwt-text="1">' . self::icon( 'plus' ) . '<span' . $sr . '>' . esc_html__( 'Larger text', 'wir-mittendrin' ) . '</span></button>'
			. '</div>';
	}

	/**
	 * Gruppe mit Überschrift.
	 *
	 * @param string $title Titel.
	 * @param string $body  Inhalt (schon maskiert).
	 * @param string $css_class Klasse.
	 */
	private static function group( string $title, string $body, string $css_class = '' ): string {
		return '<fieldset class="vwt-group' . ( '' !== $css_class ? ' ' . esc_attr( $css_class ) : '' ) . '"><legend class="vwt-group__title">' . esc_html( $title ) . '</legend>' . $body . '</fieldset>';
	}

	/**
	 * Links zu Fassungen in Einfacher und Leichter Sprache für die aktuelle Seite (§11):
	 * Fassungen der Seite kommen vom Plugin (Filter), die allgemeinen Informationsseiten aus
	 * den Einstellungen der Leiste. Nichts vortäuschen (W07.06).
	 *
	 * @param array<string,mixed> $settings Einstellungen.
	 * @return list<array{url:string,label:string,short:string,type:string}>
	 */
	public static function language_links( array $settings ): array {
		if ( empty( $settings['f_language'] ) ) {
			return array();
		}
		$current = is_singular() ? (int) get_queried_object_id() : 0;
		/**
		 * Sprachfassungen der aktuellen Seite (liefert das Plugin, Modul Sprachfassungen).
		 *
		 * @param array{simple:?array,easy:?array,original:?array} $versions Je Fassung Adresse und Titel oder null.
		 * @param int                                               $current  ID der aufgerufenen Seite, sonst 0.
		 */
		$versions = (array) apply_filters(
			'wir_mittendrin_language_versions',
			array(
				'simple'   => null,
				'easy'     => null,
				'original' => null,
			),
			$current
		);
		$site     = static function ( int $id ) use ( $current ): ?string {
			if ( $id <= 0 || $id === $current || 'publish' !== get_post_status( $id ) ) {
				return null;
			}
			$url = get_permalink( $id );
			return is_string( $url ) ? $url : null;
		};
		$links    = array();
		$easy     = is_string( $versions['easy'] ?? null ) ? $versions['easy'] : null;
		$simple   = is_string( $versions['simple'] ?? null ) ? $versions['simple'] : null;
		if ( null !== $easy ) {
			$links[] = array(
				'url'   => $easy,
				'label' => __( 'This page in easy-to-read language', 'wir-mittendrin' ),
				'short' => __( 'Easy-to-read', 'wir-mittendrin' ),
				'type'  => 'easy',
			);
		} else {
			$url = $site( (int) $settings['easy_page'] );
			if ( null !== $url ) {
				$links[] = array(
					'url'   => $url,
					'label' => __( 'Information in easy-to-read language', 'wir-mittendrin' ),
					'short' => __( 'Easy-to-read', 'wir-mittendrin' ),
					'type'  => 'site-easy',
				);
			}
		}
		if ( null !== $simple ) {
			$links[] = array(
				'url'   => $simple,
				'label' => __( 'This page in plain language', 'wir-mittendrin' ),
				'short' => __( 'Plain language', 'wir-mittendrin' ),
				'type'  => 'simple',
			);
		} else {
			$url = $site( (int) $settings['simple_page'] );
			if ( null !== $url ) {
				$links[] = array(
					'url'   => $url,
					'label' => __( 'Information in plain language', 'wir-mittendrin' ),
					'short' => __( 'Plain language', 'wir-mittendrin' ),
					'type'  => 'site-simple',
				);
			}
		}
		if ( is_string( $versions['original'] ?? null ) ) {
			// Auf der Fassung selbst steht der Weg zurück an erster Stelle.
			array_unshift(
				$links,
				array(
					'url'   => $versions['original'],
					'label' => __( 'To the full version', 'wir-mittendrin' ),
					'short' => __( 'Full version', 'wir-mittendrin' ),
					'type'  => 'original',
				)
			);
		}
		return $links;
	}

	/**
	 * Gesamtes Markup der Leiste für eine Variante (verborgen bis zum Skript).
	 *
	 * @param array<string,mixed> $settings Einstellungen.
	 * @param string              $variant  Variante auf Computer und Tablet.
	 */
	public static function markup( array $settings, string $variant ): string {
		$features = self::features( $settings );
		$has      = static fn( string $f ): bool => in_array( $f, $features, true );
		$links    = self::language_links( $settings );
		$classes  = array(
			'vwt',
			'vwt--' . $variant,
			'vwt--' . ( 'links' === $settings['position'] ? 'links' : 'rechts' ),
			'vwt--size-' . sanitize_html_class( (string) $settings['size'] ),
			'vwt--spacing-' . sanitize_html_class( (string) $settings['spacing'] ),
			'vwt--mobile-' . ( 'unten-links' === $settings['mobile_position'] ? 'links' : 'rechts' ),
		);
		if ( 'leiste' === $variant && 'mitlaufend' === $settings['scroll'] ) {
			$classes[] = 'vwt--sticky';
		}
		$html  = sprintf(
			'<div id="vwt" class="%1$s" data-variant="%2$s" data-mobile="%3$s" hidden>',
			esc_attr( implode( ' ', $classes ) ),
			esc_attr( $variant ),
			esc_attr( (string) $settings['mobile_variant'] )
		);
		$label = __( 'Accessibility aids', 'wir-mittendrin' );
		if ( 'leiste' === $variant ) {
			$quick = '';
			if ( $has( 'text' ) ) {
				$quick .= self::font_controls( true );
			}
			if ( $has( 'contrast' ) ) {
				$quick .= self::switch_button( _x( 'High contrast', 'accessibility toolbar', 'wir-mittendrin' ), 'contrast-quick' );
			}
			if ( $has( 'speech' ) ) {
				$quick .= self::speech_quick();
			}
			// Sprachlinks als Schnelllinks: auf der Originalseite alle (Leichte und Einfache Sprache),
			// auf einer Fassung nur der Weg zurück zur ausführlichen Fassung. language_links() gibt
			// nur veröffentlichte Seiten aus; „Alle Hilfen“ zeigt weiter die vollständige Liste.
			$quick_links = ( array() !== $links && 'original' === $links[0]['type'] ) ? array( $links[0] ) : $links;
			foreach ( $quick_links as $link ) {
				$quick .= '<a class="vwt-link vwt-link--quick" href="' . esc_url( $link['url'] ) . '">' . esc_html( $link['short'] ) . '</a>';
			}
			$html .= '<div class="vwt-bar" role="region" aria-label="' . esc_attr( $label ) . '"><div class="vwt-bar__inner">'
				. '<span class="vwt-bar__title" aria-hidden="true">' . ( 'text' === $settings['labels'] ? '' : self::icon( 'person' ) ) . esc_html( $label ) . '</span>'
				. $quick
				. self::opener( $settings, __( 'All aids', 'wir-mittendrin' ), 'vwt-opener--more' )
				. ( $has( 'speech' ) ? '<p class="vwt-note vwt-bar__hint" data-vwt-speech-hint hidden></p>' : '' )
				. '</div></div>';
		} elseif ( in_array( $variant, array( 'seitlich', 'symbol' ), true ) ) {
			$html .= self::opener( $settings, $label, 'vwt-opener--float vwt-opener--desktop' );
		}//end if
		// Smartphone: Schaltfläche am Rand bzw. Eintrag im Menü (das Skript setzt ihn dorthin).
		$html .= self::opener( $settings, __( 'Aids', 'wir-mittendrin' ), 'vwt-opener--float vwt-opener--mobile' );
		$html .= '<div class="vwt-menu-entry">' . self::opener( $settings, $label, 'vwt-opener--menu' ) . '</div>';
		$html .= self::panel( $settings, $features, $links );
		$html .= '<div class="vwt-sr" role="status" aria-live="polite" data-vwt-live></div>';
		$html .= '</div>';
		if ( array() !== $links ) {
			$html .= '<noscript><p class="vwt-noscript">' . implode(
				' · ',
				array_map( static fn( array $l ): string => '<a href="' . esc_url( $l['url'] ) . '">' . esc_html( $l['label'] ) . '</a>', $links )
			) . '</p></noscript>';
		}
		return $html;
	}

	/**
	 * Bedienfeld mit allen Gruppen (gleich für alle Varianten, §6.1).
	 *
	 * @param array<string,mixed>                                           $settings Einstellungen.
	 * @param string[]                                                      $features Funktionen.
	 * @param list<array{url:string,label:string,short:string,type:string}> $links    Sprachfassungen.
	 */
	private static function panel( array $settings, array $features, array $links ): string {
		$has  = static fn( string $f ): bool => in_array( $f, $features, true );
		$body = '';
		if ( $has( 'text' ) ) {
			$body .= self::group( _x( 'Text', 'accessibility toolbar group', 'wir-mittendrin' ), self::font_controls( false ) );
		}
		if ( $has( 'contrast' ) ) {
			$modes = array(
				''       => __( 'Standard (design)', 'wir-mittendrin' ),
				'hell'   => __( 'High contrast light', 'wir-mittendrin' ),
				'dunkel' => __( 'High contrast dark', 'wir-mittendrin' ),
			);
			if ( ! empty( $settings['contrast_yellow'] ) ) {
				$modes['gelb'] = __( 'Yellow on black', 'wir-mittendrin' );
			}
			$radios = '';
			foreach ( $modes as $value => $text ) {
				$radios .= '<label class="vwt-radio"><input type="radio" class="vwt-radio__input" name="vwt-contrast" value="' . esc_attr( $value ) . '"' . ( '' === $value ? ' checked' : '' ) . '><span>' . esc_html( $text ) . '</span></label>';
			}
			$body .= self::group(
				__( 'Contrast', 'wir-mittendrin' ),
				'<div class="vwt-radios" data-vwt-contrast>' . $radios . '</div>'
				. '<p class="vwt-note" data-vwt-forced hidden>' . esc_html__( 'Your device is currently setting the colours (contrast theme). The contrast modes are therefore hidden.', 'wir-mittendrin' ) . '</p>'
			);
		}
		$reading = '';
		if ( $has( 'spacing' ) ) {
			$reading .= self::switch_button( __( 'More line spacing', 'wir-mittendrin' ), 'read:zeilen' )
				. self::switch_button( __( 'More letter spacing', 'wir-mittendrin' ), 'read:buchstaben' )
				. self::switch_button( __( 'More word spacing', 'wir-mittendrin' ), 'read:woerter' );
		}
		if ( $has( 'links' ) ) {
			$reading   .= self::switch_button( __( 'Highlight links', 'wir-mittendrin' ), 'links:hervorheben' );
			$underlined = ! empty( Layout::settings()['links_underlined'] );
			$reading   .= $underlined
				? '<div class="vwt-fixed">' . self::switch_button( __( 'Underline links', 'wir-mittendrin' ), 'links:unterstreichen', ' data-vwt-fixed aria-disabled="true"' ) . '<p class="vwt-note">' . esc_html__( 'On – the website always underlines links.', 'wir-mittendrin' ) . '</p></div>'
				: self::switch_button( __( 'Underline links', 'wir-mittendrin' ), 'links:unterstreichen' );
		}
		if ( $has( 'guide' ) ) {
			$reading .= self::switch_button( __( 'Reading guide', 'wir-mittendrin' ), 'guide' );
		}
		if ( '' !== $reading ) {
			$body .= self::group( __( 'Reading', 'wir-mittendrin' ), '<div class="vwt-switches">' . $reading . '</div>' );
		}
		if ( $has( 'motion' ) ) {
			$body .= self::group(
				__( 'Motion', 'wir-mittendrin' ),
				self::switch_button( __( 'Turn off animations and automatic slideshows', 'wir-mittendrin' ), 'motion' )
				. '<p class="vwt-note" data-vwt-system-motion hidden>' . esc_html__( 'On – this is how your device is set up.', 'wir-mittendrin' ) . '</p>'
			);
		}
		if ( $has( 'speech' ) ) {
			$body .= self::group(
				__( 'Read aloud', 'wir-mittendrin' ),
				'<div class="vwt-speech"><div class="vwt-speech__slot" data-vwt-speech-slot>'
				. '<button type="button" class="vwt-button vwt-button--primary" data-vwt-speech-start>' . self::icon( 'speak' ) . '<span>' . esc_html__( 'Read page aloud', 'wir-mittendrin' ) . '</span></button>'
				. '</div><p class="vwt-note" role="status" data-vwt-speech-status></p>'
				. '<p class="vwt-note">' . esc_html__( 'Uses the voices of your browser. Reading aloud does not replace a screen reader.', 'wir-mittendrin' ) . '</p></div>'
			);
		}
		if ( array() !== $links ) {
			$items = '';
			foreach ( $links as $link ) {
				$items .= '<a class="vwt-link" href="' . esc_url( $link['url'] ) . '">' . esc_html( $link['label'] ) . '</a>';
			}
			$body .= self::group( __( 'Language', 'wir-mittendrin' ), '<div class="vwt-links">' . $items . '</div>' );
		}
		$footer = '';
		if ( ! empty( $settings['remember'] ) ) {
			$footer .= '<label class="vwt-check"><input type="checkbox" data-vwt-remember><span>' . esc_html__( 'Remember settings on this device', 'wir-mittendrin' )
				. '<small>' . esc_html__( 'Stored only in your browser, not sent to us.', 'wir-mittendrin' ) . '</small></span></label>';
		}
		$footer .= '<button type="button" class="vwt-button vwt-button--reset" data-vwt-reset>' . self::icon( 'reset' ) . '<span>' . esc_html__( 'Reset all settings', 'wir-mittendrin' ) . '</span></button>';
		$footer .= '<p class="vwt-hint">' . esc_html__( 'These aids only change how the website looks. They do not replace a screen reader.', 'wir-mittendrin' ) . '</p>';
		return '<div class="vwt-panel" id="vwt-panel" role="region" aria-labelledby="vwt-panel-title" hidden>'
			. '<div class="vwt-panel__head"><h2 class="vwt-panel__title" id="vwt-panel-title">' . esc_html__( 'Accessibility aids', 'wir-mittendrin' ) . '</h2>'
			. '<button type="button" class="vwt-close" data-vwt-close>' . self::icon( 'close' ) . '<span class="vwt-sr">' . esc_html__( 'Close accessibility aids', 'wir-mittendrin' ) . '</span></button></div>'
			. '<div class="vwt-panel__body">' . $body . '</div>'
			. '<div class="vwt-footer">' . $footer . '</div>'
			. '</div>';
	}

	/**
	 * Textbaustein für die Datenschutzerklärung (Leitfaden von WordPress; §5).
	 */
	public static function privacy_policy(): void {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}
		$text  = '<p>' . esc_html__( 'Our website offers accessibility aids for visitors (for example larger text, high contrast, reading aloud). If you switch on an aid, your choice is stored in your browser for this session (sessionStorage) so that it also applies on the next page. Only if you tick “Remember settings on this device” is it stored permanently in your browser (localStorage, key “wir-mittendrin-bedienungshilfen”). The choice is not transmitted to us, no cookie is set and no profile is created. You can delete it at any time with “Reset all settings” or in your browser settings.', 'wir-mittendrin' ) . '</p>';
		$text .= '<p>' . esc_html__( 'Reading aloud uses the voices of your browser. We only offer voices that, according to your browser, work on your device. If we allow online voices, we ask you before such a voice is used: the browser then sends the text of the page to the provider of the voice.', 'wir-mittendrin' ) . '</p>';
		$text .= '<p><em>' . esc_html__( 'Suggested text, not legal advice. Please check and adapt it.', 'wir-mittendrin' ) . '</em></p>';
		wp_add_privacy_policy_content( __( 'Wir-mittendrin accessibility aids', 'wir-mittendrin' ), wp_kses_post( $text ) );
	}
}
